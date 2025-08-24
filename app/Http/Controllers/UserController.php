<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;


class UserController extends Controller
{
    public function Register(Request $request) {
        $user = User::create([
            "name" => $request->name,
            "email" => $request->email,
            "password" => Hash::make($request->password),
        ]);
        return $user;
    }

    public function Login(Request $request) {
        $data =$request->all();
        if (!Auth::attempt($data))
            {
                return "you are not auth";
            }
        $user = Auth::user();
        $token = $user->createToken("test")->accessToken;
        if ($token){
            return response()->json(["token"=>$token]);
        }
    }

    public function assignPermission(Request $request, $permission, $user) {
        
        $user = User::find($user);
        $permission = Permission::find($permission);
        $user->givePermissionTo($permission);
        return $user;
    }

    public function assignRole(Request $request, $role, $user) {
        
        $user = User::find($user);
        $role = Role::find($role);
        $user->assignRole($role->name);
        return $user;
    }

    public function addGrade(Request $request) {
        $user  = Auth::user();
        if (!$user->hasRole("teacher"))
        {
            return "you are not auth";
        }
        return "you are auth";
    }


    public function answer(Request $request) {
        // $user  = Auth::user();
        $user  = Auth::user();
                // return $user ;

        if (!$user->can("answer question", "web"))
        {
            return "you are  not auth";
        }
        return "you are  auth";
    }


}
