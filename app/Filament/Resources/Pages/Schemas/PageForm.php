<?php

namespace App\Filament\Resources\Pages\Schemas;

use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->label('Judul Halaman')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('slug')
                    ->label('Slug Halaman (sejarah / visi-misi / sambutan-pengasuh)')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->columnSpanFull(),
                RichEditor::make('content')
                    ->label('Isi Konten Halaman')
                    ->required()
                    ->columnSpanFull(),
            ]);
    }
}
