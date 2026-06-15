<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::latest()->get();
        return view('pages.roles.index', compact('roles'));
    }

    public function create()
    {
        return view('pages.roles.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:roles,name'
        ]);

        Role::create([
            'name' => $request->name,
            'guard_name' => 'admin' // IMPORTANT
        ]);

        return redirect()->route('roles.index')->with('success', 'Role added successfully');
    }

    public function destroy($id)
    {
        Role::find($id)->delete();
        return back()->with('success', 'Role deleted');
    }
    public function permissions($id)
{
    $role = Role::findOrFail($id);

    $permissions = Permission::where('guard_name','admin')->get()
        ->groupBy(function ($permission) {

            if (str_contains($permission->name, 'customer')) {
                return 'Customers';
            } elseif (str_contains($permission->name, 'domain')) {
                return 'Domains';
            } elseif (str_contains($permission->name, 'hosting')) {
                return 'Hosting';
            }

            return 'Other';
        });

    return view('pages.roles.permissions', compact('role','permissions'));
}

public function updatePermissions(Request $request, $id)
{
    $role = Role::findOrFail($id);

    $permissions = Permission::whereIn('name', $request->permissions ?? [])
        ->where('guard_name', $role->guard_name)
        ->pluck('name');

    $role->syncPermissions($permissions);

    return back()->with('success','Permissions updated');
    
}

}
