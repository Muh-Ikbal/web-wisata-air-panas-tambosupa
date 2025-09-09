<?php

namespace App\Filament\Resources\Sejarahs\Pages;

use App\Filament\Resources\Sejarahs\SejarahResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewSejarah extends ViewRecord
{
    protected static string $resource = SejarahResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
