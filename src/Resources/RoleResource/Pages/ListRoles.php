<?php

namespace Friendlee\FilamentSpatieRolesPermissions\Resources\RoleResource\Pages;

use Friendlee\FilamentSpatieRolesPermissions\Resources\PermissionResource;
use Friendlee\FilamentSpatieRolesPermissions\Resources\RoleResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListRoles extends ListRecords
{
    protected static string $resource = RoleResource::class;

    protected function getHeaderActions(): array
    {
        if(!RoleResource::checkPermissions()) {
            return [];
        }

        return [
            CreateAction::make(),
        ];
    }
}
