<?php

namespace App\Filament\Resources\SiteSettings\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class SiteSettingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('group')
                    ->label('Kategori Pengaturan')
                    ->options([
                        'general' => 'Umum (General)',
                        'hero' => 'Hero Banner Beranda',
                        'contact' => 'Kontak & WhatsApp',
                        'social' => 'Sosial Media',
                        'stats' => 'Statistik / Angka Pencapaian',
                    ])
                    ->required(),
                TextInput::make('key')
                    ->label('Kata Kunci (Key)')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->helperText('Contoh: whatsapp_number, hero_title, address, email, maps_link, maps_embed_url'),
                Textarea::make('value')
                    ->label('Nilai Pengaturan (Value)')
                    ->rows(3)
                    ->columnSpanFull()
                    ->helperText('Teks, URL, atau angka yang akan ditampilkan di website.'),
            ]);
    }
}
