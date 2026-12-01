<?php

namespace App\Filament\Resources\DirectoryRectorias\Schemas;

use App\Models\DirectoryRectoria;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class DirectoryRectoriaInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                ImageEntry::make('photo_path')
                    ->label('Imagen')
                    ->disk('public')
                    ->circular(),

                TextEntry::make('unidad')
                    ->label('Dependencia'),

                TextEntry::make('parent.unidad')
                    ->label('Depende de')
                    ->placeholder('—'),

                TextEntry::make('full_name')
                    ->label('Nombre completo'),

                TextEntry::make('cargo')
                    ->label('Puesto'),

                TextEntry::make('email')
                    ->label('Correo')
                    ->placeholder('—'),

                TextEntry::make('phone')
                    ->label('Teléfono')
                    ->placeholder('—'),

                TextEntry::make('phone_ext')
                    ->label('Extensión(es)')
                    ->placeholder('—'),

                TextEntry::make('address')
                    ->label('Dirección')
                    ->placeholder('—'),

                TextEntry::make('creator.name')
                    ->label('Creado por'),

                TextEntry::make('created_at')
                    ->label('Creado el')
                    ->dateTime(),

                TextEntry::make('updated_at')
                    ->label('Última actualización')
                    ->dateTime(),

                TextEntry::make('deleted_at')
                    ->label('Eliminado el')
                    ->dateTime()
                    ->visible(fn (DirectoryRectoria $record): bool => $record->trashed()),
            ]);
    }
}