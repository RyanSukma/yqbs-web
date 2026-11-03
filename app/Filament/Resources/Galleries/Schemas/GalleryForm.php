<?php

namespace App\Filament\Resources\Galleries\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class GalleryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('gallery_category_id')
                    ->label('Kategori Galeri')
                    ->relationship('category', 'name')
                    ->required(),
                TextInput::make('title')
                    ->label('Judul Foto / Kegiatan')
                    ->required(),
                Textarea::make('description')
                    ->label('Deskripsi / Keterangan')
                    ->rows(3)
                    ->columnSpanFull(),
                FileUpload::make('image_path')
                    ->label('Foto Galeri')
                    ->image()
                    ->disk('public')
                    ->directory('galleries')
                    ->maxSize(5120)
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('sort_order')
                    ->label('Urutan')
                    ->numeric()
                    ->default(0),
                Toggle::make('is_published')
                    ->label('Status Tampil (Publik)')
                    ->default(true)
                    ->required(),
            ]);
    }
}
