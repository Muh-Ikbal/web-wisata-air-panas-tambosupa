<?php

namespace App\Filament\Resources\Artikels\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Storage;

class ArtikelForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required(),
                FileUpload::make('image')
                    ->image()
                    ->disk('public')
                    ->directory('artikel')
                    ->visibility('public')
                    ->deletable(true)
                    ->deleteUploadedFileUsing(function (string $file): void {
                        Storage::disk('public')->delete($file);
                    })
                    ->maxSize(1024 * 50) // 5 MB
                    ->imageEditor(),
                MarkdownEditor::make('content')
                    ->required()
                    ->toolbarButtons([
                        ['bold', 'italic', 'strike', 'link'],
                        ['undo', 'redo'],
                        ['heading'],
                    ])
                    ->fileAttachmentsDisk('public')
                    ->fileAttachmentsDirectory('artikel')
                    ->columnSpanFull(),

            ]);
    }
}
