<?php

namespace App\Http\Controllers\dashboard;

use App\Http\Controllers\Controller;
use App\Mail\UserForgotPassword;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Crypt,DB,Hash,Mail,Validator};
use Carbon\Carbon;

class AdminLoginController extends Controller
{
    public function index()
    {
        return view('admin.auth.login');
    }

    public function authenticate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' =>  'required|email',
            'password' => 'required|string|min:3'
        ]);

        if ($validator->fails()) {
        return redirect()->route('admin.login')
                         ->withErrors($validator)
                         ->withInput();
        }

        $credentials = $request->only('email', 'password');
        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return redirect()->route('admin.login')
                             ->with('error', 'Invalid email or password.');
        }
        if ($user->role !== 'admin') {
            return redirect()->route('admin.login')
                             ->with('error', 'Access denied. Admins only.');
        }

        if (auth()->attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('admin.login')
                     ->with('error', 'Invalid email or password.');
    }

    // ===== forget-password =======================
    public function userForgotPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return redirect()->route('admin.login')
                             ->with('error', 'Email not found!');
        }

        if ($user->role !== 'admin') {
            return redirect()->route('admin.login')
                             ->with('error', 'Access denied. Admins only.');
        }

        // ✅ Delete old token
        DB::table('password_reset_tokens')
          ->where('email', $request->email)
          ->delete();

        // ✅ Store new token with timestamp for expiry check
        DB::table('password_reset_tokens')->insert([
            'email'      => $request->email,
            'token'      => Hash::make(now()),
            'created_at' => Carbon::now(),
        ]);

        // ✅ Encrypt email for URL
        $encryptedEmail = Crypt::encryptString($request->email);
        $link = url('user-forgot-password/' . $encryptedEmail);

        Mail::to($request->email)->send(new UserForgotPassword($link));

        return redirect()->route('admin.login')
                         ->with('success', 'A verification link has been sent to your email!');
    }

    public function userSetPassword(Request $request)
    {
        $request->validate([
            'password' => 'required|min:3|confirmed',
        ]);

        // ✅ Decrypt email from hidden field
        try {
            $orgEmail = Crypt::decryptString($request->email);
        } catch (\Exception $e) {
            return redirect()->route('admin.forgotView')
                             ->with('error', 'Invalid reset link. Please request a new one.');
        }

        // ✅ Check link expiry using created_at stored in encrypted link
        $record = DB::table('password_reset_tokens')
                    ->where('email', $orgEmail)
                    ->first();

        if (!$record) {
            return redirect()->route('admin.forgotView')
                             ->with('error', 'Reset link has expired. Please request a new one.');
        }

        // ✅ Check 5 minutes expiry
        $tokenAge = Carbon::parse($record->created_at)->diffInMinutes(Carbon::now());

        if ($tokenAge > 5) {
            DB::table('password_reset_tokens')
              ->where('email', $orgEmail)
              ->delete();

            return redirect()->route('admin.forgotView')
                             ->with('error', 'Reset link has expired. Please request a new one.');
        }

        $user = User::where('email', $orgEmail)->first();

        if (!$user) {
            return redirect()->back()
                             ->with('error', 'User not found.');
        }

        // ✅ Check same password
        if (Hash::check($request->password, $user->password)) {
            return redirect()->back()
                             ->withErrors(['password' => 'New password cannot be same as old password.'])
                             ->withInput();
        }

        // ✅ Save new password
        $user->password = Hash::make($request->password);
        $user->save();

        // ✅ Delete token after use
        DB::table('password_reset_tokens')
          ->where('email', $orgEmail)
          ->delete();

        return redirect()->route('admin.login')
                         ->with('success', 'Password reset successfully! Please login.');
    }

    public function userResetPassword($email)
{
    try {
        $orgEmail = Crypt::decryptString($email);
    } catch (\Exception $e) {
        return redirect()->route('admin.forgotView')
                         ->with('error', 'Invalid reset link. Please request a new one.');
    }

    // ✅ Check expiry
    $record = DB::table('password_reset_tokens')
                ->where('email', $orgEmail)
                ->first();

    if (!$record) {
        return redirect()->route('admin.forgotView')
                         ->with('error', 'Reset link has expired. Please request a new one.');
    }

    $tokenAge = Carbon::parse($record->created_at)->diffInMinutes(Carbon::now());

    if ($tokenAge > 5) {
        DB::table('password_reset_tokens')
          ->where('email', $orgEmail)
          ->delete();

        return redirect()->route('admin.forgotView')
                         ->with('error', 'Reset link has expired. Please request a new one.');
    }

    return view('admin.auth.set-forgot-password', [
        'orgEmail'       => $orgEmail,  // for display if needed
        'encryptedEmail' => $email,     // ✅ pass encrypted for hidden field
    ]);
}
}
