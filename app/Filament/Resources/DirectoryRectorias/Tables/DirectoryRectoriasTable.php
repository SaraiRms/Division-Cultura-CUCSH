<?php

namespace App\Filament\Resources\DirectoryRectorias\Tables;

use App\Filament\Support\Eliminacion;
use App\Models\DirectoryRectoria;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\RestoreBulkAction;
use Filament\Support\Enums\FontWeight;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class DirectoryRectoriasTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('photo_path')
                    ->label('Foto')
                    ->disk('public')
                    ->circular(),

                TextColumn::make('unidad')
                    ->label('Dependencia')
                    ->weight(FontWeight::Medium)
                    ->description(fn ($record) => $record->full_name)
                    ->searchable(['unidad', 'full_name', 'cargo'])
                    ->sortable(),

                TextColumn::make('cargo')
                    ->label('Puesto'),

                TextColumn::make('parent.unidad')
                    ->label('Depende de')
                    ->placeholder('—'),
            ])

            ->defaultSort('unidad')

            ->filters([
                Eliminacion::filtroPapelera(DirectoryRectoria::class),
            ])

            ->recordActions([
                Eliminacion::grupo('el', 'integrante de Rectoría', 'full_name'),
            ])

            ->toolbarActions([
                BulkActionGroup::make([
                    Eliminacion::eliminarVarios(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }
}