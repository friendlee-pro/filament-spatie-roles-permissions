<?php

namespace Friendlee\FilamentSpatieRolesPermissions\Concerns\PermissionCheckers;

interface RolePermissionCheckerInterface
{
    public function check(): bool;
}