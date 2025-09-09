<?php

namespace App\Filament\Resources\Attractivenesses\Pages;

use App\Filament\Resources\Attractivenesses\AttractivenessResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditAttractiveness extends EditRecord
{
    protected static string $resource = AttractivenessResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
