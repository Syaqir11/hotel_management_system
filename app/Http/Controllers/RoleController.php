<?php

namespace App\Http\Controllers;

use Spatie\Permission\Models\Role;
use App\Http\Requests\Role\StoreRequest;
use App\Http\Requests\Role\UpdateRequest;
use Illuminate\Support\Facades\DB;

class RoleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function list()
    {
        $role = Role::all();

        return response()->json(
            [
                'success' => true,
                'message' => 'Fetch roles successfully',
                'data' => $role,
            ]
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

            return response()->json([
                'success' => true,
                'message' => 'Role created successfully',
                'data' => $role,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create role',
            ]);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $role = Role::find($id);

        return response()->json([
            "Fetch role successful",
            $role,
        ]);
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
                return Role::findOrFail($id)
                    ->update($request->only([
                        'name',
                        'role_desc',
                        'role_title',
                    ]));
            });

            return response()->json([
                'success' => true,
                'message' => 'Role updated successfully',
                'data' => $role,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update role',
            ]);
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

            return response()->json([
                'success' => true,
                'message' => 'Role deleted successfully',
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete role',
            ]);
        }
    }
}
