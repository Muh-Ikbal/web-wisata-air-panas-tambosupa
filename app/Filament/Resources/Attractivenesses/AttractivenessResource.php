<?php

namespace App\Filament\Resources\Attractivenesses;

use App\Filament\Resources\Attractivenesses\Pages\CreateAttractiveness;
use App\Filament\Resources\Attractivenesses\Pages\EditAttractiveness;
use App\Filament\Resources\Attractivenesses\Pages\ListAttractivenesses;
use App\Filament\Resources\Attractivenesses\Pages\ViewAttractiveness;
use App\Filament\Resources\Attractivenesses\Schemas\AttractivenessForm;
use App\Filament\Resources\Attractivenesses\Schemas\AttractivenessInfolist;
use App\Filament\Resources\Attractivenesses\Tables\AttractivenessesTable;
use App\Models\Attractiveness;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class AttractivenessResource extends Resource
{
    protected static ?string $model = Attractiveness::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPresentationChartLine;

    protected static ?string $recordTitleAttribute = 'Daya Tarik';
    protected static ?string $navigationLabel = 'Daya Tarik';

    public static function form(Schema $schema): Schema
    {
        return AttractivenessForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return AttractivenessInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AttractivenessesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAttractivenesses::route('/'),
            'create' => CreateAttractiveness::route('/create'),
            'view' => ViewAttractiveness::route('/{record}'),
            'edit' => EditAttractiveness::route('/{record}/edit'),
        ];
    }
}
