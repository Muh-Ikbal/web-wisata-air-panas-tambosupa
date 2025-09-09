<?php

namespace App\Filament\Resources\Attractivenesses\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Schemas\Schema;

class AttractivenessForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('subtitle'),
                FileUpload::make('image')
                    ->image()
                    ->disk('public')
                    ->directory('daya-tarik')
                    ->visibility('public')
                    ->deletable(true)
                    ->deleteUploadedFileUsing(function (string $file): void {
                        Storage::disk('public')->delete($file);
                    })
                    ->maxSize(1024 * 50) // 5 MB
                    ->imageEditor(),
                MarkdownEditor::make('description')
                    ->toolbarButtons([
                        ['bold', 'italic', 'strike', 'link'],
                        ['undo', 'redo'],
                    ])
                    ->columnSpanFull(),

            ]);
    }
}
