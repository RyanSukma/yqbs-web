<?php

namespace App\Filament\Resources\Staff\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class StaffForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nama Lengkap & Gelar')
                    ->required(),
                TextInput::make('position')
                    ->label('Jabatan')
                    ->required(),
                Select::make('group')
                    ->label('Kategori Jabatan')
                    ->options([
                        'pengasuh' => 'Pengasuh / Dewan Masyayikh',
                        'pengurus' => 'Pengurus Pesantren',
                        'pengajar' => 'Pengajar / Asatidz',
                    ])
                    ->required(),
                FileUpload::make('photo_path')
                    ->label('Foto Formal')
                    ->image()
                    ->disk('public')
                    ->directory('staff')
                    ->maxSize(3072),
                Textarea::make('bio')
                    ->label('Biografi Singkat / Profil')
                    ->rows(3)
                    ->columnSpanFull(),
                TextInput::make('sort_order')
                    ->label('Urutan')
                    ->numeric()
                    ->default(0),
                Toggle::make('is_active')
                    ->label('Aktif')
                    ->default(true)
                    ->required(),
            ]);
    }
}
