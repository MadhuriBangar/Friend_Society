<?php

namespace App\Http\Controllers\Admin\RoleManagement;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;


class RoleController extends Controller
{
  public function index(Request $request){
$roles = Role::all();
return view('admin.role_management.role.index', compact('roles'));
  }  
   public function create()
    {
        return view('admin.role_management.role.create');
    }

    public function store(Request $request)
    {
           $request->validate([
            'name' => 'required|string|unique:roles,name',
           ]);

           Role::create([
            'name' => $request->name
           ]);

           return redirect('roles')->with('success','Role created successfully!');
    }

    public function edit($id)
    {
        $role = Role::findOrFail($id);
        return view('admin.role_management.role.edit',compact('role'));
    }

    public function update(Request $request, $id)
{
    $request->validate([
        'name' => 'required|string|unique:roles,name,' . $id,
    ]);

    $role = Role::findOrFail($id);
    $role->update([
        'name' => $request->name,
    ]);

    return redirect('roles')->with('success', 'Role updated successfully!');
}

public function delete($id)
{
    $role = Role::findOrFail($id);
    $role->delete();
    return redirect('roles')->with('success', 'Role deleted successfully!');
}


public function permissionToRole($id)
{
    $permissions = Permission::orderBy('name')->get();
    $role = Role::findOrFail($id);

    $rolePermissions = DB::table('role_has_permissions')
        ->where('role_id', $role->id)
        ->pluck('permission_id')
        ->toArray();

    $permissionGroups = [];
    $allActions = []; // collect all possible actions dynamically

    foreach ($permissions as $permission) {
        $name = strtolower($permission->name);

        $group = '';
        $action = '';

        // 1. Dot notation (post.create)
        if (strpos($name, '.') !== false) {
            [$group, $action] = explode('.', $name);
        } else {
            // 2. Space notation (create permission, add user list)
            $parts = explode(' ', $name);

            // First word as action if it looks like one
            if (count($parts) > 1) {
                $action = $parts[0];
                $group = implode('_', array_slice($parts, 1));

                // treat "add" as "create"
                if ($action === 'add') {
                    $action = 'create';
                }
            } else {
                // fallback → whole string as group
                $group = $name;
                $action = 'other';
            }
        }

        // normalize group
        $group = trim($group, '_');

        // store action in global list
        $allActions[] = $action;

        // group permissions
        $permissionGroups[$group][$action] = $permission;
    }

    // make actions unique + sorted
    $allActions = array_unique($allActions);
    sort($allActions);

    return view('admin.role_management.role.add_permission', compact(
        'role',
        'permissionGroups',
        'rolePermissions',
        'allActions'
    ));
}


public function updatePermissionToRole(Request $request, $id)
{
    $request->validate([
        'permission' => 'required|array'
    ]);

    $role = Role::findOrFail($id);
    $role->syncPermissions($request->permission);

    return redirect()->back()->with('success', 'Permissions added to role successfully!');
}


public function togglePermission(Request $request, $id)
{
    $role = Role::findOrFail($id);
    $permission = Permission::findOrFail($request->permission_id);

    if ($request->checked) {
        $role->givePermissionTo($permission);
    } else {
        $role->revokePermissionTo($permission);
    }

    return response()->json(['success' => true]);
}

}
