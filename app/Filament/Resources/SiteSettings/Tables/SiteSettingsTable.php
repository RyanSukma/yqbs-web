<?php

namespace App\Filament\Resources\SiteSettings\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class SiteSettingsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('group')
                    ->label('Kategori')
                    ->badge()
                    ->sortable(),
                TextColumn::make('key')
                    ->label('Pengaturan (Key)')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('value')
                    ->label('Nilai (Value)')
                    ->searchable()
                    ->limit(60),
                TextColumn::make('updated_at')
                    ->label('Terakhir Diubah')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('group')
                    ->label('Filter Kategori')
                    ->options([
                        'general' => 'Umum',
                        'hero' => 'Hero Banner',
                        'contact' => 'Kontak',
                        'social' => 'Sosial Media',
                        'stats' => 'Statistik',
                    ]),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
