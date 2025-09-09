<?php

namespace App\Filament\Resources\Attractivenesses\Pages;

use App\Filament\Resources\Attractivenesses\AttractivenessResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewAttractiveness extends ViewRecord
{
    protected static string $resource = AttractivenessResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
