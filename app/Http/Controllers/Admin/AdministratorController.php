<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminUser;
use App\Support\AdminActivity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdministratorController extends Controller
{
    public function index()
    {
        $administrators = AdminUser::latest()->paginate(15);

        return view('admin.administrators.index', compact('administrators'));
    }

    public function create()
    {
        return view('admin.administrators.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],

            'email' => [
                'required',
                'email',
                'max:255',
                'unique:admin_users,email',
            ],

            'phone' => ['nullable', 'string', 'max:30'],

            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],
        ]);

        $admin = AdminUser::create([
            'uuid' => (string) \Illuminate\Support\Str::uuid(),
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'password' => Hash::make($validated['password']),
            'role' => 'super_admin',
            'status' => 'active',
        ]);

        AdminActivity::log(
            'admin.created',
            "Created administrator: {$admin->name}"
        );

        return redirect()
            ->route('admin.administrators.index')
            ->with('success', 'Administrator created successfully.');
    }

    public function deactivate(AdminUser $administrator)
    {
        if ($administrator->id === auth('admin')->id()) {
            return back()->with('error', 'You cannot deactivate your own account.');
        }

        $administrator->update([
            'status' => 'inactive',
        ]);

        AdminActivity::log(
            'admin.deactivated',
            "Deactivated administrator: {$administrator->name}"
        );

        return back()->with(
            'success',
            'Administrator deactivated successfully.'
        );
    }

    public function activate(AdminUser $administrator)
    {
        $administrator->update([
            'status' => 'active',
        ]);

        AdminActivity::log(
            'admin.activated',
            "Activated administrator: {$administrator->name}"
        );

        return back()->with(
            'success',
            'Administrator activated successfully.'
        );
    }
}
