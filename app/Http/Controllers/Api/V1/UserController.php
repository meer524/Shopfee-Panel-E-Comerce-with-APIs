<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\{UpdateProfileRequest,UpdateStatusRequest};
use App\Models\{User,Order};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Traits\ApiResponse;

class UserController extends Controller
{
    use ApiResponse;  # trait

    // ✅ Private helper — find user or return 404
    private function findUserOrFail(string $id)
    {
        $user = User::find($id);

        if (!$user) {
            return $this->error('NOT_FOUND', 'User not found', 404);
        }

        return $user;
    }

    // ✅ GET /users — paginated list (admin) *********************************************
    public function index(Request $request)
    {
        $query = User::query();

        # search by name or email
        if ($request->has('search')) {

            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        # Filter by status
        if ($request->status && $request->status == 'all') {
            $query->where('status', $request->status);
        }

        # Sorting
        $sortBy = $request->get('sortBy', 'created_at');
        $order = $request->get('order', 'desc');
        $allowedSorts = ['name', 'email', 'created_at', 'status'];
        
        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $order);
        }

        // Pagination
        $limit = min($request->get('limit', 20), 100); // max 100, default 20
        $users = $query->paginate($limit);

        return response()->json([
            'success' => true,
            'data' => [
                 'users'      => $users->items(),
                'pagination' => [
                    'total'        => $users->total(),
                    'perPage'      => $users->perPage(),
                    'currentPage'  => $users->currentPage(),
                    'lastPage'     => $users->lastPage(),
                ]
            ]
        ]);
    }

    // ✅ GET /users/:id — single user  *********************************************
    public function show(string $id)
    {
        $authUser = auth('api')->user();

        // Regular user can only see their own profile
        if ($authUser->role !== 'admin' && $authUser->id != $id) {

            return $this->error('FORBIDDEN', 'You can only view your own profile', 403);
        }

        $user = $this->findUserOrFail($id);
        if ($user instanceof \Illuminate\Http\JsonResponse) return $user;

        return $this->success(null, $user);
    }

    // ✅ PUT /users/:id — update profile *********************************************
    public function update(UpdateProfileRequest $request, string $id)
    {
        $authUser = auth('api')->user();

        // Regular user can only update their own profile
        if ($authUser->role !== 'admin' && $authUser->id != $id) {

            return $this->error('FORBIDDEN', 'You can only update your own profile', 403);
        }

        $user = $this->findUserOrFail($id);
        if ($user instanceof \Illuminate\Http\JsonResponse) return $user;

        if ($request->has('name'))     $user->name  = $request->name;
        if ($request->has('phone'))    $user->phone = $request->phone;
        if ($request->has('password')) $user->password = Hash::make($request->password);

        $user->save();

        return $this->success('Profile updated successfully', $user);  
    }

    // ✅ DELETE /users/:id — soft delete (admin) *********************************************
    public function destroy(string $id)
    {
        $user = $this->findUserOrFail($id);
        if ($user instanceof \Illuminate\Http\JsonResponse) return $user;

        // Prevent admin from deleting themselves
        if ($user->id === auth('api')->user()->id) {

            return $this->error('FORBIDDEN', 'You cannot delete your own account', 403);
        }

        $user->delete(); // soft delete

        return $this->success('User deactivated successfully');
    }

    // ✅ GET /users/:id/orders — all orders for a user *********************************************
    public function userOrders(string $id)
    {
        $authUser = auth('api')->user();

        if ($authUser->role !== 'admin' && $authUser->id != $id) {
            return $this->error('FORBIDDEN', 'Access denied', 403);
        }

        $user = $this->findUserOrFail($id);
        if ($user instanceof \Illuminate\Http\JsonResponse) return $user;

        $orders = Order::where('user_id', $id)
                       ->orderBy('created_at', 'desc')
                       ->get();

        return $this->success(null, $orders);
    }

    // ✅ PATCH /users/:id/status — activate or deactivate (admin) *********************************************
    public function updateStatus(UpdateStatusRequest  $request, string $id)
    {
        $user = $this->findUserOrFail($id);
        if ($user instanceof \Illuminate\Http\JsonResponse) return $user;

        $user->update(['status' => $request->status]);

        return response()->json([
            'success' => true,
            'message' => 'User status updated to ' . $request->status,
            'data'    => ['id' => $user->id, 'status' => $user->status]
        ]);
    }

    // ✅ GET /users/stats/summary — admin dashboard stats
    public function stats()
    {
        $now = now();
        $startOfMonth  = $now->copy()->startOfMonth();

        $totalUsers = User::count();
        $newThisMonth  = User::where('created_at', '>=', $startOfMonth)->count();
        $activeUsers   = User::where('status', 'active')->count();
        $inactiveUsers = User::where('status', 'inactive')->count();

        return response()->json([
            'success' => true,
            'data'    => [
                'totalUsers'    => $totalUsers,
                'newThisMonth'  => $newThisMonth,
                'activeUsers'   => $activeUsers,
                'inactiveUsers' => $inactiveUsers,
                'period'        => 'current_month'
            ]
        ]);
    }
}
