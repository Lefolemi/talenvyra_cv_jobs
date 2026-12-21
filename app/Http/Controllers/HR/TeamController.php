<?php

namespace App\Http\Controllers\HR;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;

class TeamController extends Controller
{
    /**
     * HR Team & Role Management Page (HR/Team/Index)
     */
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $roleFilter = (string) $request->query('role', 'all');

        $roles = Role::orderBy('label')->get(['id', 'name', 'label']);

        $hrRoleNames = [UserRole::RECRUITER->value, UserRole::ADMIN->value];

        $usersQuery = User::query()
            ->select(['id', 'name', 'email', 'created_at'])
            ->with(['roles:id,name,label'])
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('name', 'ilike', "%{$search}%")
                        ->orWhere('email', 'ilike', "%{$search}%");
                });
            })
            ->when($roleFilter !== 'all', function ($q) use ($roleFilter) {
                $q->whereHas('roles', fn ($r) => $r->where('name', $roleFilter));
            })
            ->latest('created_at');

        $users = $usersQuery->get()->map(function ($user) {
            $primaryRole = $user->roles->first();

            return [
                'id'         => $user->id,
                'name'       => $user->name,
                'email'      => $user->email,
                'role_id'    => $primaryRole?->id,
                'role_name'  => $primaryRole?->name ?? UserRole::APPLICANT->value,
                'role_label' => $primaryRole?->label ?? 'Applicant',
                'joined_at'  => $user->created_at?->toDateString() ?? '-',
                'is_self'    => $user->id === auth()->id(),
            ];
        });

        $stats = [
            'total_users'     => User::count(),
            'hr_count'        => User::whereHas('roles', fn ($r) => $r->whereIn('name', $hrRoleNames))->count(),
            'applicant_count' => User::whereDoesntHave('roles', fn ($r) => $r->whereIn('name', $hrRoleNames))->count(),
        ];

        return Inertia::render('HR/Team/Index', [
            'users'   => $users,
            'roles'   => $roles,
            'stats'   => $stats,
            'filters' => [
                'search' => $search,
                'role'   => $roleFilter,
            ],
        ]);
    }

    /**
     * Appoint or change a user's role.
     */
    public function updateRole(Request $request, User $user)
    {
        $validated = $request->validate([
            'role_name' => ['required', 'string', 'exists:roles,name'],
        ]);

        $hrRoleNames = [UserRole::RECRUITER->value, UserRole::ADMIN->value];

        if ($user->id === auth()->id() && !in_array($validated['role_name'], $hrRoleNames, true)) {
            return back()->with('error', 'You cannot remove your own HR access while logged in.');
        }

        $role = Role::where('name', $validated['role_name'])->firstOrFail();

        $user->roles()->sync([$role->id]);

        return back()->with('success', "{$user->name} is now appointed as {$role->label}.");
    }
}