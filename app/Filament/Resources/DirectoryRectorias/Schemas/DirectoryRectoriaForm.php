<?php

namespace App\Filament\Resources\DirectoryRectorias\Schemas;

use App\Models\DirectoryRectoria;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Model;

class DirectoryRectoriaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Dependencia')
                ->description('El área o cargo institucional, no la persona. Ej.: Coordinación de Docencia.')
                ->columnSpanFull()
                ->columns(2)
                ->schema([
                    TextInput::make('unidad')
                        ->label('Nombre de la dependencia (ej. Secretaría Académica)')
                        ->placeholder('Secretaría Académica')
                        ->required()
                        ->maxLength(150)
                        ->columnSpanFull(),

                    Select::make('parent_id')
                        ->label('Depende de')
                        ->placeholder('Ninguna (es la dependencia principal)')
                        ->searchable()
                        ->options(function (?Model $record) {
                            // No se puede depender de sí misma ni de las que dependen de ella
                            return DirectoryRectoria::arbol()
                                ->reject(fn ($p) => $record && in_array($record->id, $p->ruta_ids))
                                ->mapWithKeys(fn ($p) => [$p->id => implode(' » ', $p->ruta)])
                                ->all();
                        }),
                ]),

            Section::make('Titular')
                ->columnSpanFull()
                ->columns(2)
                ->schema([
                    FileUpload::make('photo_path')
                        ->label('Fotografía')
                        ->image()
                        ->disk('public')
                        ->directory('directory_rectoria')
                        ->visibility('public')
                        ->maxSize(5120)
                        ->columnSpanFull(),

                    TextInput::make('full_name')
                        ->label('Nombre completo (con grado)')
                        ->placeholder('Dra. Rocío Calderón García')
                        ->required()
                        ->maxLength(150),

                    Select::make('cargo')
                        ->label('Puesto')
                        ->options(array_combine(array_keys(DirectoryRectoria::CARGOS), array_keys(DirectoryRectoria::CARGOS)))
                        ->required(),
                ]),

            Section::make('Contacto')
                ->columnSpanFull()
                ->columns(2)
                ->schema([
                    TextInput::make('email')
                        ->label('Correo')
                        ->email()
                        ->maxLength(190),

                    TextInput::make('phone')
                        ->label('Teléfono')
                        ->default('(33) 3819-3300')
                        ->maxLength(40),

                    TextInput::make('phone_ext')
                        ->label('Extensión(es)')
                        ->helperText('Solo números, sin escribir "ext.". Ejemplo: 23609; Apoyo Técnico 23700')
                        ->maxLength(150),

                    TextInput::make('address')
                        ->label('Dirección')
                        ->default('Los Belenes. Av. José Parres Arias #150, San José del Bajío')
                        ->maxLength(255),

                    Hidden::make('created_by')
                        ->default(fn () => auth()->id()),
                ]),
        ]);
    }
}