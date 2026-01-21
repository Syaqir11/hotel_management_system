<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Helpers\ApiResponse;
use App\Http\Requests\User\UpdateRequest;
use App\Http\Requests\User\StoreRequest;
use Illuminate\Support\Facades\DB;

use function PHPUnit\Framework\isEmpty;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function getTotalUser()
    {
        $userCount = User::count();

        return ApiResponse::success(
            'Fetch total user successfully',
            $userCount
        );
    }
    public function getTotalStaff()
    {
        $staffCount = User::role('staff')->count();
        return ApiResponse::success(
            'Fetch total staff successfully',
            $staffCount
        );
    }
    public function index()
    {
        //
    }

    public function list(Request $request)
    {
        try {
            $query = $request->query('query');
            $filter = $request->query('filter');

            $users = User::query()
                ->when($query, function ($q) use ($query) {
                    $q->where(function ($qq) use ($query) {
                        $qq->where('name', 'like', "%{$query}%")
                            ->orWhere('email', 'like', "%{$query}%");
                    });
                })
                ->when($filter === 'staff_admin', function ($f) {
                    $f->whereHas('roles', function ($r) {
                        $r->whereIn('name', ['staff','admin']);
                    });
                })
                ->orderBy('created_at', 'desc')
                ->paginate(10);

            return ApiResponse::success(
                'Fetch users successfully',
                $users,
            );
        } catch (\Throwable $e) {
            return ApiResponse::error(
                'Failed to fetch users'
            );
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * etore a newly created resource in storage.
     */
    public function store(StoreRequest $request)
    {
        try {
            $user = DB::transaction(function () use ($request) {
                return User::create($request->only([
                    'name',
                    'email',
                    'password',
                    'phone_number',
                ]));
            });
            $user->syncRoles($request->only('roles'));
            return ApiResponse::success(
                'User created successfully',
                $user
            );
        } catch (\Throwable $e) {
            return ApiResponse::error(
                'Failed to create user'
            );
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, string $id)
    {
        $user = User::with('roles', 'booking')->findOrFail($id);

        return ApiResponse::success(
            "Fetch user successful",
            $user
        );
    }

    public function checkEmail(Request $request)
    {
        try {
            $user = User::where('email', $request->query('query'))->first();

            if (!$user) {
                return ApiResponse::error(
                    'User not found'
                );
            }

            return ApiResponse::success(
                'User found',
                $user
            );
        } catch (\Throwable $e) {
            return ApiResponse::error(
                'Something went wrong when checking the email'
            );
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequest $request, string $id)
    {
        try {
            $user = DB::transaction(function () use ($request, $id) {
                $user = User::findOrFail($id);
                $user->update($request->only([
                    'name',
                    'email',
                    'password',
                    'phone_number',
                ]));
                return $user;
            });
            $user->syncRoles($request->only('roles'));
            return ApiResponse::success(
                'User updated successfully',
                $user
            );
        } catch (\Throwable $e) {
            return ApiResponse::error(
                'Failed to update user',
            );
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            DB::transaction(function () use ($id) {
                return User::findOrFail($id)->delete();
            });

            return ApiResponse::success(
                'User deleted successfully',
            );
        } catch (\Throwable $e) {
            return ApiResponse::error(
                'Failed to delete user',
            );
        }
    }
}
