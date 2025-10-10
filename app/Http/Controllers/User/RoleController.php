<?php

namespace App\Http\Controllers\User;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use App\Models\User;

class RoleController extends Controller
{
    public function index()
    {
        // get all roles
        $roles = Role::all();

        return ApiResponse::onlyEntity($roles);
    }

    public function read(Request $request)
    {
        // get role
        $role = Role::find($request->id);

        // get permission from selected role
        $permissions = $role->permissions;

        return ApiResponse::onlyEntity($role, $permissions);
    }

    public function add(Request $request)
    {
        try {
             // validate request
            $request->validate([
                'name' => 'required|string'
            ]);

            // create role
            $role = Role::create([
                'name' => $request->name,
                'guard_name' => 'web'
            ]);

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

            // update role
            $role = Role::find($request->id);
            $role->name = $request->name;
            $role->guard_name = 'web';
            $role->save();

        } catch (\Throwable $th) {
            return ApiResponse::failed($th->getMessage());
        }
        
        return ApiResponse::success();
    }

    public function delete(Request $request)
    {
        try {
            // delete role
            $role = Role::find($request->id);
            $role->delete();

        } catch (\Throwable $th) {
            return ApiResponse::failed($th->getMessage());
        }
        
        return ApiResponse::success();
    }

    public function syncPermissions(Request $request)
    {
        try {
            // validate request
            $request->validate([
                'role_id' => 'required',
                'permission_id' => 'required|array'
            ]);

            // add permission to role
            $role = Role::find($request->role_id);
            $role->syncPermissions($request->permission_id);

        } catch (\Throwable $th) {
            return ApiResponse::failed($th->getMessage());
        }
        
        return ApiResponse::success();
    }

    public function getUser(Request $request)
    {
        // request must contain role name
        $request->validate([
            'role' => 'required|string'
        ]);

        // get users with role
        $data = User::role($request->role)->get();
        if(!$data) {
            return ApiResponse::failed('No user found with this role');
        }
        return ApiResponse::onlyEntity($data);
    }

}
