<?php

namespace App\Http\Controllers\Admin\RoleManagement;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;
use Yajra\DataTables\Services\DataTables;

class UserRoleController extends Controller
{
    /**
     * Display a listing of the users
     */
  public function index()
{
   $users = User::with(['roles', 'contributions', 'loanApplications' => function ($q) {
        $q->where('status', 'Approved');
    }])
    ->whereDoesntHave('roles', function ($query) {
        $query->where('name', 'super-admin');
    })
    ->latest()
    ->paginate(10); // <-- remove ->get() here


    return view('admin.role_management.user.index', compact('users'));
}


   

    /**
     * Show the form for creating a new user
     */
    public function create()
    {
        $roles = Role::pluck('name', 'id');
         $user = new User();
        return view('admin.role_management.user.create', compact('roles','user'));
    }

    /**
     * Store a newly created user in storage
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'phone'    => 'required|digits:10|unique:users,phone',
            'email'    => 'required|string|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
            'roles'    => 'required|array',
             'status' => 'required',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'phone'    => $request->phone,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'status' => $request->status,
        ]);

      $user->syncRoles(
    Role::whereIn('id', $request->roles)->pluck('name')->toArray()
);


        return redirect()->route('users.list')->with('success', 'User created successfully!');
    }

    /**
     * Show the form for editing the specified user
     */
    public function edit($id)
    {
        $user  = User::findOrFail($id);
         $roles = Role::all(); 
        $userRoles = $user->roles->pluck('name')->toArray();

        return view('admin.role_management.user.edit', compact('user', 'roles', 'userRoles'));
    }

    /**
     * Update the specified user in storage
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'phone'    => 'required|digits:10|unique:users,phone,' . $id,
            'email'    => 'required|string|email|unique:users,email,' . $id,
            'password' => 'nullable|min:8|confirmed',
            'roles'    => 'required|array',
             'status' => 'required',
        ]);

        $user = User::findOrFail($id);

        $user->update([
            'name'     => $request->name,
            'phone'    => $request->phone,
            'email'    => $request->email,
            'password' => $request->password ? Hash::make($request->password) : $user->password,
            'status' => $request->status,
        ]);

    $user->syncRoles(
    Role::whereIn('id', $request->roles)->pluck('name')->toArray()
);


        return redirect()->route('users.list')->with('success', 'User updated successfully!');
    }

    /**
     * Remove the specified user from storage
     */
    public function delete($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('users.list')->with('success', 'User deleted successfully!');
    }

    public function history($user_id)
{
    $user = User::with('contributions.plan')->findOrFail($user_id);

    // Optionally paginate contributions
    $contributions = $user->contributions()->with('plan')->latest()->paginate(10);

    return view('admin.role_management.user.history', compact('user', 'contributions'));
}

}
