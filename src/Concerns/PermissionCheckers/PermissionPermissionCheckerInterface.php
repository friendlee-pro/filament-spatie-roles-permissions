<?php

namespace Friendlee\FilamentSpatieRolesPermissions\Concerns\PermissionCheckers;

interface PermissionPermissionCheckerInterface
{
    public function check(): bool;
}