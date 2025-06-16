<?php

namespace Friendlee\FilamentSpatieRolesPermissions\Resources\PermissionResource\Pages;

use Friendlee\FilamentSpatieRolesPermissions\Resources\PermissionResource;
use Friendlee\FilamentSpatieRolesPermissions\Resources\RoleResource;
use Filament\Resources\Pages\CreateRecord;

class CreatePermission extends CreateRecord
{
    protected static string $resource = PermissionResource::class;

    public function mount(): void
    {
        PermissionResource::abortIfHasNotPermissions();
        parent::mount();
    }

    protected function getRedirectUrl(): string
    {
        $resource = static::getResource();

        return config('filament-spatie-roles-permissions.should_redirect_to_index.permissions.after_create', false)
            ? $resource::getUrl('index')
            : parent::getRedirectUrl();
    }
}
