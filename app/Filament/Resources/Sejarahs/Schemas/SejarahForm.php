<?php

namespace App\Filament\Resources\Sejarahs\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Storage;


class SejarahForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                MarkdownEditor::make('content')
                ->toolbarButtons([
                    ['bold', 'italic', 'strike', 'link'],
                    ['undo', 'redo'],
                ])

                    ->required(),
                FileUpload::make('image')
                    ->image()
                    ->disk('public')
                    ->directory('sejarah')
                    ->visibility('public')
                    ->deletable(true)
                    ->deleteUploadedFileUsing(function (string $file): void {
                        Storage::disk('public')->delete($file);
                    })
                    ->maxSize(1024 * 50) // 5 MB
                    ->imageEditor()
            ]);
    }
}
