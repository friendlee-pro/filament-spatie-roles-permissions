<?php

namespace Friendlee\FilamentSpatieRolesPermissions\Resources\PermissionResource\Pages;

use Friendlee\FilamentSpatieRolesPermissions\Resources\PermissionResource;
use Filament\Resources\Pages\EditRecord;

class EditPermission extends EditRecord
{
    protected static string $resource = PermissionResource::class;

    public function mount(string|int $record): void
    {
        PermissionResource::abortIfHasNotPermissions();
        parent::mount($record);
    }

    protected function getRedirectUrl(): ?string
    {
        $resource = static::getResource();

        return config('filament-spatie-roles-permissions.should_redirect_to_index.permissions.after_edit', false)
            ? $resource::getUrl('index')
            : parent::getRedirectUrl();
    }
}
