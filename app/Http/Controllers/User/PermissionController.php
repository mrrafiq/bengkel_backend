<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use App\Helpers\ApiResponse;

class PermissionController extends Controller
{
    public function index()
    {
        // get all permissions
        $permissions = Permission::all();
        
        return ApiResponse::onlyEntity($permissions);
    }

    public function read(Request $request)
    {
        // get permission
        $permission = Permission::find($request->id);

        return ApiResponse::onlyEntity($permission);
    }

    public function add(Request $request)
    {
        try {
            // validate request
            $request->validate([
                'name' => 'required|string'
            ]);

            // create permission
            $permission = Permission::create(['name' => $request->name]);

        } catch (\Throwable $th) {
            return ApiResponse::failed($th->getMessage());
        }
       

        return ApiResponse::success();
    }

    public function edit(Request $request)
    {
        try {
            // validate request
            $request->validate([
                'id' => 'required',
                'name' => 'required|string'
            ]);

            // update permission
            $permission = Permission::find($request->id);
            $permission->name = $request->name;
            $permission->save();
        } catch (\Throwable $th) {
            return ApiResponse::failed($th->getMessage());
        }

        return ApiResponse::success();
    }

    public function delete(Request $request)
    {
        try {
            // validate request
            $request->validate([
                'id' => 'required'
            ]);

            // delete permission
            $permission = Permission::find($request->id);
            $permission->delete();
        } catch (\Throwable $th) {
            return ApiResponse::failed($th->getMessage());
        }

        return ApiResponse::success();
    }

    public function syncRoles(Request $request)
    {
        try {
            // validate request
            $request->validate([
                'permission_id' => 'required',
                'role_id' => 'required|array'
            ]);

            // add role to permission
            $permission = Permission::find($request->permission_id);
            $permission->syncRoles($request->role_id);
        } catch (\Throwable $th) {
            return ApiResponse::failed($th->getMessage());
        }

        return ApiResponse::success();
    }

}
