<?php

namespace App\Http\Controllers;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Http\Request;


class RolesController extends Controller
{
    public function add(Request $request) 
    {
        $role = Role::create(["name" => $request->name]);

        return $role;
    }    
    
    public function assign(Request $request, $permission, $role) 
    {
        $role = Role::find($role);
        $permission = Permission::find($permission);
        $role->givePermissionTo($permission);
        return $role;
    }
}
