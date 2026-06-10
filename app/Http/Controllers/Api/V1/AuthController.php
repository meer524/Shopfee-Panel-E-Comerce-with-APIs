<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\Auth\{RegisterRequest,LoginRequest,ForgotPasswordRequest,ResetPasswordRequest};
use Carbon\Carbon;
use App\Models\User;
use App\Traits\ApiResponse;
use Illuminate\Support\Facades\{DB,Hash,Mail};
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    use ApiResponse; #Trait 

    // ✅ Register *********************************************
    public function register(RegisterRequest $request)
    {
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'phone'    => $request->phone,
            'role'     => 'customer',
        ]);
        return $this->success('Account Created Successfully', ['userId' => $user->id,'email' => $user->email,], 201);
    }

    // ✅ Login *********************************************
    public function login(LoginRequest $request)
    {
        $credentials = $request->only('email', 'password');
        if (!$accessToken = auth('api')->attempt($credentials)) {

            return $this->error('INVALID_CREDENTIALS', 'Invalid email or password', 401);
        }

        $user = auth('api')->user();

        // Generate refresh token
        $refreshToken = JWTAuth::customClaims(['type' => 'refresh'])->fromUser($user);

        $user->update(['refresh_token' => $refreshToken]);

        return response()->json([
            'success' => true,
            'accessToken' => $accessToken,
            'refreshToken' => $refreshToken,
            'expiresIn' => config('jwt.ttl') * 60,  # 60 sec timer
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'role' => $user->role
            ]
        ], 200);
    }

    // ✅ Refresh Token *********************************************
    public function refreshToken(Request $request)
    {
        $request->validate(['refresh_token' => 'required|string']);

        $user = User::where('refresh_token', $request->refresh_token)->first();

        if (!$user) {
            return $this->error('INVALID_TOKEN', 'Invalid refresh token', 404);
        }

        $newAccessToken = JWTAuth::fromUser($user);

        return response()->json([
            'success' => true,
            'accessToken' => $newAccessToken,
            'expiresIn' => config('jwt.ttl') * 60,
        ]);
    }

     // ✅ Forgot Password *********************************************
    public function forgotPassword(ForgotPasswordRequest $request)
    {
        # Delete old tokens for this email
        DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->delete();

        # Generate new token
        $token = Str::random(64);

        # Store in DB
        DB::table('password_reset_tokens')->insert([

            'email' => $request->email,
            'token'  => Hash::make($token),
            'created_at' => Carbon::now(),
        ]);

        # Send Email 
        $resetLink = env('APP_URL') . '/reset-password?token='. $token .'&email=' . urlencode($request->email);

        Mail::send('emails.reset-password', ['resetLink' => $resetLink], function ($message) use ($request) {
            $message->to($request->email);
            $message->subject('Reset Your Password');
        });

        return $this->success('Password reset email sent if account exists');
    }

    // ✅ Reset Password *********************************************
    public function resetPassword(ResetPasswordRequest $request)
    {
        # Find token record
        $record = DB::table('password_reset_tokens')
                    ->where('email', $request->email)->first();

        # Check token exist and is valid
        if (!$record || !Hash::check($request->token, $record->token)) {

            return $this->error('INVALID_TOKEN', 'Invalid or expired reset token', 400);
        }

        # Check token is not older than 60 minutes
        $tokenAge = Carbon::parse($record->created_at)->diffInMinutes(Carbon::now());
        
        if ($tokenAge > 60) {
            DB::table('password_reset_tokens')->where('email', $request->email)->delete();

            return $this->error('TOKEN_EXPIRED', 'Reset token has expired. Please request a new one.', 400);
        }

        # Update password
        User::where('email', $request->email)->update([
            'password' => Hash::make($request->password),
        ]);

        # Delete used token
        DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        # Invalidate all existing JWT sessions
        $user = User::where('email', $request->email)->first();
        $user->update(['refresh_token' => null]);

        return $this->success('Password reset successfully. Please login with your new password.');

    }

    // ✅ Logout *********************************************
    public function logout()
    {
        auth('api')->user()->update(['refresh_token' => null]);
        auth('api')->logout();

        return $this->success('Logged out successfully');
    }

    // ✅ Me *********************************************
    public function me()
    {
        $user = auth('api')->user();
        return $this->success(null, $user);
    }
}
