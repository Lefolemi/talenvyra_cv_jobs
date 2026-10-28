<?php

namespace App\Traits;

use App\Models\Role;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

trait HasRoles
{
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class);
    }

    public function assignRole(string $roleName): void
    {
        $role = Role::whereName($roleName)->firstOrFail();
        $this->roles()->syncWithoutDetaching($role);
    }

    public function hasRole(string ...$roles): bool
    {
        return $this->roles->pluck('name')->intersect($roles)->count() > 0;
    }

    public function hasPermission(string $permissionName): bool
    {
        return $this->roles->flatMap->permissions->pluck('name')->contains($permissionName);
    }
}