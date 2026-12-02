<?php

namespace App\Filament\Resources\Conversatorios\Schemas;

use App\Models\Conversatorio;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Hidden;
use Filament\Schemas\Schema;
use App\Rules\EnlaceDeYoutube;

class ConversatorioForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Section::make('Información del conversatorio')
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        
                        TextInput::make('title')
                            ->label('Título')
                            ->required()
                            ->maxLength(200)
                            ->columnSpanFull(),

                        TextInput::make('speaker')
                            ->label('Ponente(s)')
                            ->maxLength(200),

                        DateTimePicker::make('scheduled_at')
                            ->label('Fecha y hora')
                            ->seconds(false)
                            ->native(false)
                            ->displayFormat('d/m/Y H:i')
                            ->required(),

                        Select::make('duration_minutes')
                            ->label('Duración estimada')
                            ->options([
                                60  => '1 hora',
                                90  => '1 hora 30 minutos',
                                120 => '2 horas',
                                150 => '2 horas 30 minutos',
                                180 => '3 horas',
                                240 => '4 horas',
                            ])
                            ->default(120)
                            ->required()
                            ->helperText('Pasado este tiempo desde la hora de inicio, el conversatorio pasa solo a Finalizado. Si dura más, elige un tiempo más largo.'),

                        TextInput::make('stream_url')
                            ->label('Enlace de la transmisión (YouTube)')
                            ->url()
                            ->rule(new EnlaceDeYoutube)
                            ->maxLength(255)
                            ->placeholder('https://www.youtube.com/watch?v=...')
                            ->columnSpanFull(),

                        Select::make('status')
                            ->label('Estado')
                            ->options(Conversatorio::STATUS_LABELS)
                            ->default('scheduled')
                            ->required()
                            ->helperText('Cambia solo con la fecha, la hora y la duración (con enlace de transmisión puesto). Solo cámbialo a mano si quieres adelantarlo.'),

                        Textarea::make('description')
                            ->label('Descripción')
                            ->rows(4)
                            ->columnSpanFull(),

                        Hidden::make('created_by')
                            ->default(fn () => auth()->id()),
                    ]),

            ]);
    }
}
