<?php

namespace App\Filament\Resources\Programs\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ProgramForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('type')
                    ->label('Kategori Program')
                    ->options([
                        'tahfidz' => 'Tahfidz Al-Qur\'an',
                        'kurikulum' => 'Kurikulum Formal & Diniyah',
                        'ekstrakurikuler' => 'Ekstrakurikuler & Minat Bakat',
                    ])
                    ->required(),
                TextInput::make('title')
                    ->label('Nama Program')
                    ->required()
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', Str::slug($state))),
                TextInput::make('slug')
                    ->label('Slug URL')
                    ->required()
                    ->unique(ignoreRecord: true),
                Textarea::make('summary')
                    ->label('Ringkasan Singkat')
                    ->rows(2)
                    ->columnSpanFull()
                    ->required(),
                RichEditor::make('description')
                    ->label('Deskripsi Lengkap')
                    ->required()
                    ->columnSpanFull(),
                FileUpload::make('image_path')
                    ->label('Foto Program')
                    ->image()
                    ->disk('public')
                    ->directory('programs')
                    ->maxSize(5120)
                    ->columnSpanFull(),
                Toggle::make('is_featured')
                    ->label('Program Unggulan (Tampil di Beranda)')
                    ->default(false),
                Toggle::make('is_published')
                    ->label('Tayang (Publik)')
                    ->default(true),
                TextInput::make('sort_order')
                    ->label('Urutan')
                    ->numeric()
                    ->default(0),
            ]);
    }
}
