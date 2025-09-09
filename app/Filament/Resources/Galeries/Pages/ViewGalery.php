<?php

namespace App\Filament\Resources\Galeries\Pages;

use App\Filament\Resources\Galeries\GaleryResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewGalery extends ViewRecord
{
    protected static string $resource = GaleryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
