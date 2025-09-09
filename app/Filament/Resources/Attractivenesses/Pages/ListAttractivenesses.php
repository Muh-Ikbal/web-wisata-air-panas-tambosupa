<?php

namespace App\Filament\Resources\Attractivenesses\Pages;

use App\Filament\Resources\Attractivenesses\AttractivenessResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListAttractivenesses extends ListRecords
{
    protected static string $resource = AttractivenessResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
