<?php

namespace App\Http\Controllers;

use App\Exports\UsersExport;
use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

class SettingsController extends Controller
{
    public function index()
    {
        $adminRoles = DB::table('user_roles')->get();
        $admins = User::all(); //dd($admins, $admins[0]->user_role);
        return view('settings', compact('adminRoles', 'admins'));
    }

    public function newAdmin(Request $request)
    {
        $this->validate($request, [
            'name' => ['required', 'max:255'],
            'email' => ['required', 'email:rfc,dns', 'unique:users'],
            'role' => ['required', 'integer'],
            'password' => ['required', 'min:6', 'confirmed'],
            'password_confirmation' => ['required', 'min:6'],
        ]);
        $admin = new User();
        $admin->name = $request->name;
        $admin->email = $request->email;
        $admin->user_role_id = $request->role;
        $admin->password = Hash::make($request->password);
        $admin->save();
        return back()->with('success', 'New administrator has been added.');
    }

    public function deleteAdmin($id)
    {
        if ($id == 1 || $id == auth('web')->id()) {
            return back()->withErrors(['adm_err' => 'Administrator cannot be deleted']);
        }
        $admin = User::find($id);
        $admin->delete();
        return back()->with('success', 'Administrator has been deleted');
    }
}
