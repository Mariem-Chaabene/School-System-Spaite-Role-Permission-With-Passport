<?php

namespace App\Http\Controllers;
use Spatie\Permission\Models\Permission;

use Illuminate\Http\Request;

class PermissionsController extends Controller
{
    public function add(Request $request) 
    {
        $permission = Permission::create(["name" => $request->name]);

        return $permission;
    }
}
