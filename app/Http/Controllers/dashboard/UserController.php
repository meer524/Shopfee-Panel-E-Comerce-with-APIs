<?php

namespace App\Http\Controllers\dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\AdminPanel\User\UpdateUserRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    /**
     ***** index  ******************************************
     */
    public function index(Request $request)
    {
        $users = User::with('orders')->where('role', 'customer');

        # search by name or email
        if (!empty($request->get('keyword'))) {

            $users = $users->whereAny(['name', 'email'], 'like', '%'.$request->get('keyword').'%');
        }

        # Filter by status
        if ($request->filled('status') && $request->status !== 'all') {
            $users->where('status', $request->status);
        }

        # Sorting
         $sortBy = in_array($request->sortBy, ['name', 'email', 'created_at']) 
                  ? $request->sortBy 
                  : 'created_at';
        
        #sort order asc/desc   
        $order  = $request->order === 'asc' ? 'asc' : 'desc';
        $users->orderBy($sortBy, $order);

        $users = $users->paginate(20);

         // ✅ Return JSON for AJAX requests
        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'html'    => view('admin.users.partials.table', compact('users'))->render(),
            ]);
        }

        $activeUsers = User::where('status', 'active')->count();
        $inActiveUsers = User::where('status', 'inactive')->count();

        return view('admin.users.index', compact('users','activeUsers','inActiveUsers'));
    }
    
    /**
     ***** updateStatus  ******************************************
     */
    public function updateStatus(Request $request, string $id)
    {
        $user = User::find($id);
        if (!$user) {
            $request->session()->flash('error', 'User Not Found');
        }

        $user->update(['status' => $request->status]);
        $user->refresh();

        return response()->json([
            'success' => true,
            'message' => 'User status updated to ' . $request->status,
            'data'    => ['id' => $user->id, 'status' => $user->status]
        ]);
    }

    /**
     ***** edit  ******************************************
     */
    public function edit(string $id,Request $request)
    {
        $user = User::find($id);

        if (empty($user)) {
            $request->session()->flash('error', 'User Not Found');
            return redirect()->route('user.index');
        }
        return view('admin.users.edit',compact('user'));
    }

    /**
     ***** edit  ******************************************
     */
    public function update(UpdateUserRequest $request, string $id)
    {
        $user = User::find($id);

        if (empty($user)) {
            $request->session()->flash('error', 'User Not Found');
            return redirect()->route('user.index');
        }
        $user->update($request->validated());

        $request->session()->flash('success', 'User Updated Successsfully');
        return redirect()->route('user.index');
    }

    /**
     ***** edit  ******************************************
     */
    public function destroy(Request $request, string $id)
    {
        $user = User::find($id);

        if (empty($user)) {
            $request->session()->flash('error', 'User Not Found');
            return redirect()->route('user.index');
        }
        $user->delete(); // soft delete
        $request->session()->flash('success', 'User Deleted Successsfully');
        return redirect()->route('user.index');
    }
}
