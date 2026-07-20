<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserManagementController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', User::class);

        $users = User::with('roles')->where('tenant_id', $request->user()->tenant_id)->latest()->get();
        $roles = PermissionSeeder::ROLES;

        return view('users.index', compact('users', 'roles'));
    }

    public function updateRole(Request $request, User $user): RedirectResponse
    {
        $this->authorize('update', $user);
        abort_unless($user->tenant_id === $request->user()->tenant_id, 403);

        $validated = $request->validate([
            'role' => ['required', 'in:'.implode(',', PermissionSeeder::ROLES)],
        ]);

        $user->update($validated);
        $user->syncRoles([$validated['role']]);

        AuditLog::record('user.role_changed', $user, ['role' => $validated['role']]);

        return redirect()
            ->route('users.index')
            ->with('success', 'User role updated successfully.');
    }
}
