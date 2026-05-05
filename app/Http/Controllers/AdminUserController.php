<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Helpers\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminUserController extends Controller
{
    protected array $allPermissions = [
        'create_drivers',
        'edit_drivers',
        'delete_drivers',
        'print_ids',
        'change_status',
    ];

    public function index()
    {
        $users = User::where('id', '!=', auth()->id())
                     ->orderBy('role')
                     ->orderBy('name')
                     ->get();
        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        $permissions = $this->allPermissions;
        return view('admin.users.create', compact('permissions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'                  => 'required|string|max:255',
            'email'                 => 'required|email|unique:users',
            'password'              => 'required|min:8|confirmed',
        ]);

        $permissions = [];
        foreach ($this->allPermissions as $perm) {
            $permissions[$perm] = $request->boolean("perm_{$perm}");
        }

        $user = User::create([
            'name'        => $request->name,
            'email'       => $request->email,
            'password'    => Hash::make($request->password),
            'role'        => 'admin',
            'permissions' => $permissions,
        ]);

        ActivityLogger::log(
            'created_user',
            "Created admin account for {$user->name}",
            'User',
            $user->id
        );

        return redirect()->route('admin.users.index')
                         ->with('success', "Admin account for {$user->name} created.");
    }

    public function edit(User $user)
    {
        $permissions = $this->allPermissions;
        return view('admin.users.edit', compact('user', 'permissions'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
        ]);

        $permissions = [];
        foreach ($this->allPermissions as $perm) {
            $permissions[$perm] = $request->boolean("perm_{$perm}");
        }

        $user->update([
            'name'        => $request->name,
            'email'       => $request->email,
            'permissions' => $permissions,
        ]);

        if ($request->filled('password')) {
            $request->validate(['password' => 'min:8|confirmed']);
            $user->update(['password' => Hash::make($request->password)]);
        }

        ActivityLogger::log(
            'updated_user',
            "Updated permissions for {$user->name}",
            'User',
            $user->id
        );

        return redirect()->route('admin.users.index')
                         ->with('success', 'Admin account updated.');
    }

    public function toggle(User $user)
    {
        if ($user->permissions === null) {
            $user->update(['permissions' => array_fill_keys($this->allPermissions, false)]);
            $status = 'reactivated';
        } else {
            $user->update(['permissions' => null]);
            $status = 'deactivated';
        }

        ActivityLogger::log(
            "{$status}_user",
            ucfirst($status) . " admin account {$user->name}",
            'User',
            $user->id
        );

        return back()->with('success', "Account {$status}.");
    }

    public function destroy(User $user)
    {
        $name = $user->name;
        $user->delete();
        ActivityLogger::log('deleted_user', "Deleted admin account {$name}");
        return back()->with('success', "Admin account deleted.");
    }
}