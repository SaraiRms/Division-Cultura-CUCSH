<?php

namespace App\Filament\Resources\Contributions;

use App\Filament\Resources\Contributions\Pages\EditContribution;
use App\Filament\Resources\Contributions\Pages\ListContributions;
use App\Filament\Resources\Contributions\Schemas\ContributionForm;
use App\Filament\Resources\Contributions\Tables\ContributionsTable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Contracts\Support\Htmlable;
use App\Models\Contribution;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;


class ContributionResource extends Resource
{

    protected static ?string $modelLabel = 'participación académica';
    protected static ?string $pluralModelLabel = 'Participaciones Académicas';
    protected static ?string $navigationLabel = 'Participación Académica';
    protected static string|UnitEnum|null $navigationGroup = 'Contenido';
    protected static ?int $navigationSort = 1;
    protected static ?string $model = Contribution::class;
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;
    protected static ?string $recordTitleAttribute = 'title';

    // No se pueden crear desde el panel
    public static function canCreate(): bool
    {
        return false;
    }

    // Como el título puede estar vacío al inicio, se muestra "Aportación #N"
    public static function getRecordTitle(?Model $record): string|Htmlable|null
    {
        return $record?->title ?: 'Aportación #' . $record?->id;
    }

    // El globito con el número de recibidas
    public static function getNavigationBadge(): ?string
    {
        $pendientes = static::getModel()::where('status', 'in_review')->count();

        return $pendientes > 0 ? (string) $pendientes : null;
    }

    public static function getNavigationBadgeColor(): string|array|null
    {
        return 'warning';
    }

    ///////////////
    public static function table(Table $table): Table
    {
        return ContributionsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    // Para poder abrir también lo que está en la papelera
    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([SoftDeletingScope::class]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListContributions::route('/'),
            'edit' => EditContribution::route('/{record}/edit'),
        ];
    }

    public static function form(Schema $schema): Schema
    {
        return ContributionForm::configure($schema);
    }

}
