<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Helpers\ApiResponse;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    /**
     * This function is for register user in mobile app
     */
    public function register(Request $request)
    {
        try {
            // validate request
            $request->validate([
                'name' => 'required|string',
                'email' => 'required|email|unique:users',
                'password' => 'required|string'
            ]);

            // create user
            $user = new User;
            $user->name = $request->name;
            $user->email = $request->email;
            $user->password = Hash::make($request->password);
            $user->assignRole('client');
            $user->save();

            // return response
            return ApiResponse::success($user);
        } catch (\Throwable $th) {
            return ApiResponse::failed($th->getMessage());
        }
    }

    public function login(Request $request)
    {
        try {
            // validate request
            $request->validate([
                'email' => 'required|email',
                'password' => 'required|string'
            ]);

            // check user
            $user = User::where('email', $request->email)->first();
            $password = Hash::check($request->password, $user->password);
            if(!$user || !$password){
                return ApiResponse::failed('Email or password is incorrect!');
            }

            /** 
                * create token
                *"dashboard_token" is for user login with dashboard web based
                *"client_token" is for user login with mobile app
            */

            // check if user is client or not
            if($user->hasRole('client')){
                $token = $user->createToken('client_token')->plainTextToken;
            }else{
                $token = $user->createToken('dashboard_token')->plainTextToken;
            }
            
            return ApiResponse::onlyEntity([
                'token' => $token
            ]);
        } catch (\Throwable $th) {
            return ApiResponse::failed($th->getMessage());
        }
    }

    public function logout(Request $request)
    {
        try {
            $request->user()->currentAccessToken()->delete();
            return ApiResponse::success('Logout success');
        } catch (\Throwable $th) {
            return ApiResponse::failed($th->getMessage());
        }
    }

    public function index()
    {
        try {
            $users = User::all();
            return ApiResponse::onlyEntity($users);
        } catch (\Throwable $th) {
            return ApiResponse::failed($th->getMessage());
        }
    }

    /**
     * This function is for add user in dashboard
     */
    public function add(Request $request)
    {
        try {
            // validate request
            $request->validate([
                'name' => 'required|string',
                'email' => 'required|email|unique:users',
                'password' => 'required|string',
                'role_id' => 'required|array'
            ]);

            // check if role is exist
            foreach ($request->role_id as $role) {
                $check = Role::find($role);
                if(!$check){
                    return ApiResponse::failed('Role '. $role .' is not found!');
                }
            }

            // create user
            $user = new User;
            $user->name = $request->name;
            $user->email = $request->email;
            $user->password = Hash::make($request->password);
            $user->assignRole($request->role_id);
            $user->save();

            // return response
            return ApiResponse::success($user);
        } catch (\Throwable $th) {
            return ApiResponse::failed($th->getMessage());
        }
    }

    public function read(Request $request)
    {
        try {
            $user = User::find($request->id);
            $role = $user->getRoleNames();
            return ApiResponse::onlyEntity($user, $role);
        } catch (\Throwable $th) {
            return ApiResponse::failed($th->getMessage());
        }
    }

    public function assignRoles(Request $request)
    {
        try {
            // validate request
            $request->validate([
                'user_id' => 'required',
                'role_id' => 'required|array'
            ]);

            // check if user is exist
            $user = User::find($request->user_id);
            if(!$user){
                return ApiResponse::failed('User not found!');
            }

            // check if role is exist
            foreach ($request->role_id as $role) {
                $check = Role::find($role);
                if(!$check){
                    return ApiResponse::failed('Role is not found!');
                }
            }

            // assign role
            $user->assignRole($request->role_id);

            // return response
            return ApiResponse::success();
        } catch (\Throwable $th) {
            return ApiResponse::failed($th->getMessage());
        }
    }
}
