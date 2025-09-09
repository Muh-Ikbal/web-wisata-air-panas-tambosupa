<?php

namespace App\Filament\Resources\Facilities\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Storage;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Flex;

class FacilityForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                TextInput::make('name')
                    ->required(),
                Textarea::make('deskripsi')
                    ->required()
                    ->rows(4)
                    ->cols(5),
                FileUpload::make('image')
                    ->image()
                    ->disk('public')
                    ->directory('facilities')
                    ->visibility('public')
                    ->deletable(true)
                    ->deleteUploadedFileUsing(function (string $file): void {
                        Storage::disk('public')->delete($file);
                    })
                    ->maxSize(1024 * 50) // 50 MB
                    ->imageEditor()
                    ->required(),

            ]);
    }
}
