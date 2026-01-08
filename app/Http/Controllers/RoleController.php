<?php

namespace App\Http\Controllers;

use Spatie\Permission\Models\Role;
use App\Http\Requests\Role\StoreRequest;
use App\Http\Requests\Role\UpdateRequest;
use Illuminate\Support\Facades\DB;
use App\Helpers\ApiResponse;

class RoleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function list()
    {
        $role = Role::all();

        return ApiResponse::success(
            'Fetch roles successfully',
            $role
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRequest $request)
    {
        try {
            $role = DB::transaction(function () use ($request) {
                return Role::create($request->only([
                    'name',
                    'role_desc',
                    'role_title',
                ]));
            });

            return ApiResponse::success(
                'Role created successfully',
                $role
            );
        } catch (\Throwable $e) {
            return ApiResponse::error(
                'Failed to create role'
            );
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $role = Role::find($id);

        return ApiResponse::success(
            "Fetch role successful",
            $role
        );
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $role   = Role::find($id);
        return view("role.editrole", compact("role", "permissions"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequest $request, string $id)
    {
        try {
            $role = DB::transaction(function () use ($request, $id) {
                $role = Role::findOrFail($id);
                $role->update($request->only([
                    'name',
                    'role_desc',
                    'role_title',
                ]));
                return $role;
            });

            return ApiResponse::success(
                'Role updated successfully',
                $role
            );
        } catch (\Throwable $e) {
            return ApiResponse::error(
                'Failed to update role',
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
                return Role::findOrFail($id)->delete();
            });

            return ApiResponse::success(
                'Role deleted successfully',
            );
        } catch (\Throwable $e) {
            return ApiResponse::error(
                'Failed to delete role',
            );
        }
    }
}
