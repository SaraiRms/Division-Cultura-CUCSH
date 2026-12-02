<?php

namespace App\Filament\Widgets;

use App\Support\AvisoLegal;
use Filament\Actions\Action;
use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Actions\Contracts\HasActions;
use Filament\Forms\Components\FileUpload;
use Filament\Notifications\Notification;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Concerns\RestrictsFileUploadsToSchemaComponents;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\Widget;
use Illuminate\Support\Facades\Storage;
use Filament\Support\Enums\Size;

// Tarjeta del escritorio para subir o reemplazar el PDF del Aviso de privacidad integral.
class AvisoDePrivacidad extends Widget implements HasActions, HasSchemas
{
    use InteractsWithActions;
    use InteractsWithSchemas;
    use RestrictsFileUploadsToSchemaComponents;

    protected string $view = 'filament.widgets.aviso-de-privacidad';

    protected static ?int $sort = -2;   // justo después del saludo

    // Solo el administrador y el administrador técnico
    public static function canView(): bool
    {
        return auth()->user()?->hasAnyRole(['administrador', 'administrador_tecnico']) ?? false;
    }

    protected function getViewData(): array
    {
        return [
            'existe'      => AvisoLegal::existe(),
            'actualizado' => AvisoLegal::actualizadoEn(),
        ];
    }

    public function subirAction(): Action
    {
        return Action::make('subir')
            ->label(AvisoLegal::existe() ? 'Reemplazar PDF' : 'Subir PDF')
            ->icon(Heroicon::OutlinedArrowUpTray)
            ->size(Size::Small)
            ->visible(fn () => static::canView())
            ->modalHeading('Aviso de privacidad integral')
            ->modalDescription('Sube el PDF aprobado. Reemplaza al anterior y se mostrará de inmediato en el sitio.')
            ->modalSubmitActionLabel('Publicar')
            ->schema([
                FileUpload::make('archivo')
                    ->label('Archivo PDF (máximo 10 MB)')
                    ->acceptedFileTypes(['application/pdf'])
                    ->maxSize(10240)
                    ->disk('local')
                    ->directory('legal-temporal')
                    ->required(),
            ])
            ->action(function (array $data) {
                abort_unless(static::canView(), 403);

                $disco = Storage::disk('local');
                $temporal = $data['archivo'];

                // Comprobar que de verdad sea un PDF (los PDF empiezan con "%PDF-")
                if (! str_starts_with((string) $disco->get($temporal), '%PDF-')) {
                    $disco->delete($temporal);

                    Notification::make()
                        ->title('El archivo no es un PDF válido')
                        ->danger()
                        ->send();

                    return;
                }

                $disco->delete(AvisoLegal::RUTA);
                $disco->move($temporal, AvisoLegal::RUTA);

                Notification::make()
                    ->title('Aviso de privacidad actualizado')
                    ->body('Ya se muestra en el sitio.')
                    ->success()
                    ->send();
            });
    }

    public function quitarAction(): Action
    {
        return Action::make('quitar')
            ->label('Quitar PDF')
            ->icon(Heroicon::OutlinedTrash)
            ->size(Size::Small)
            ->color('danger')
            ->outlined()
            ->visible(fn () => static::canView() && AvisoLegal::existe())
            ->requiresConfirmation()
            ->modalHeading('Quitar el aviso de privacidad')
            ->modalDescription('El sitio dejará de mostrar el PDF y avisará que el aviso estará disponible próximamente. Podrás subir uno nuevo cuando quieras.')
            ->modalSubmitActionLabel('Sí, quitar')
            ->action(function () {
                abort_unless(static::canView(), 403);

                Storage::disk('local')->delete(AvisoLegal::RUTA);

                Notification::make()
                    ->title('Se quitó el aviso de privacidad')
                    ->success()
                    ->send();
            });
    }
}
