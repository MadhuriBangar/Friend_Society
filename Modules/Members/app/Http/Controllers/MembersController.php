<?php

namespace Modules\Members\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\GeneralSettings\Models\GeneralSetting;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use App\Models\User;


class MembersController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
          $getSetting = GeneralSetting::first(); 
    return view('members::index', compact('getSetting'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('members::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request) {}

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('members::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('members::edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id) {}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id) {}


    public function editProfile()
    {
        $user = Auth::user(); // current logged-in member
        $getSetting = GeneralSetting::first();

        return view('members::profile.update_profile', compact('user', 'getSetting'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name'  => ['required', 'string', 'max:255'],
            'phone' => 'required|string|digits:10',
            'email' => 'required|string|email|max:255|unique:users,email,' . auth()->id(),
             'profile_photo'=>'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:10240',
        ]);

        // Update basic info
        $user->name = $validated['name'];
        $user->phone = $validated['phone'];
        $user->email = $validated['email'];
       
        if ($request->hasFile('profile_photo')) {
        $file = $request->file('profile_photo');
        $filename = time() . '.' . $file->getClientOriginalExtension();

        // Save in public/upload/profile_photo
        $file->move(public_path('upload/profile_photo'), $filename);

        // Build path to store in DB
        $dbPath = 'upload/profile_photo/' . $filename;

        // Delete old file if exists
        if ($user->profile_photo && file_exists(public_path($user->profile_photo))) {
            unlink(public_path($user->profile_photo));
        }

        $user->profile_photo = $dbPath;
    }


        $user->save();

        return redirect()->back()->with('success', 'Profile updated successfully!');
    }

    ////Change Password & update password
public function updatePassword(Request $request) 
{
    $request->validate([
        'current_password' => 'required',
        'new_password' => 'required|string|min:8|confirmed'
    ]);

    $user = auth()->user();

    if (!Hash::check($request->current_password, $user->password)) {
        return redirect()->back()
                         ->withErrors(['current_password' => 'Current password is incorrect.'])
                         ->withInput();
    }

    $user->password = Hash::make($request->new_password);
    $user->save();
    return redirect()->back()->with('success', 'Password updated successfully!');
}
}
