<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class DirectoryRectoria extends Model
{
    use SoftDeletes;

    protected $table = 'directory_rectoria';

    // Los puestos que se pueden elegir y su nivel: el nivel decide quién aparece primero
    public const CARGOS = [
        'Rector' => 1, 'Rectora' => 1,
        'Secretario Académico' => 2, 'Secretaria Académica' => 2,
        'Secretario Administrativo' => 3, 'Secretaria Administrativa' => 3,
        'Director' => 4, 'Directora' => 4,
        'Coordinador' => 5, 'Coordinadora' => 5,
        'Jefe de Unidad' => 6, 'Jefa de Unidad' => 6,
    ];

    protected $fillable = [
        'full_name', 'unidad', 'parent_id', 'cargo',
        'email', 'phone', 'phone_ext', 'address', 'photo_path', 'created_by',
    ];

    // La dependencia de la que depende esta (ej. Secretaría Académica depende de Rectoría)
    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Todas las personas ordenadas como árbol (Rectoría, sus hijos, los hijos de los hijos...).
    // Entre hermanos: primero el de puesto más alto y, si empatan, por nombre de la dependencia.
    // A cada una se le agrega "ruta" (los nombres de sus dependencias) y "ruta_ids" (sus ids).
    public static function arbol(): Collection
    {
        $todos = static::get()->sort(function ($a, $b) {
            return [self::CARGOS[$a->cargo] ?? 99, Str::lower(Str::ascii((string) $a->unidad))]
                <=> [self::CARGOS[$b->cargo] ?? 99, Str::lower(Str::ascii((string) $b->unidad))];
        })->values();

        $hijos = $todos->groupBy(fn ($p) => $p->parent_id ?? 0);
        $resultado = new Collection();
        $visitados = [];
        $recorrer = null;

        $recorrer = function (int $padreId, array $ruta, array $rutaIds) use (&$recorrer, $hijos, $resultado, &$visitados) {
            foreach ($hijos->get($padreId, []) as $persona) {
                if (isset($visitados[$persona->id])) {
                    continue;
                }
                $visitados[$persona->id] = true;

                $rutaPersona = [...$ruta, $persona->unidad ?: 'Sin dependencia'];
                $rutaIdsPersona = [...$rutaIds, $persona->id];

                $persona->setAttribute('ruta', $rutaPersona);
                $persona->setAttribute('ruta_ids', $rutaIdsPersona);
                $resultado->push($persona);

                $recorrer($persona->id, $rutaPersona, $rutaIdsPersona);
            }
        };

        $recorrer(0, [], []);

        // Si el padre de alguien se eliminó, esa persona no se pierde: aparece al final como principal
        foreach ($todos as $persona) {
            if (isset($visitados[$persona->id])) {
                continue;
            }
            $visitados[$persona->id] = true;

            $ruta = [$persona->unidad ?: 'Sin dependencia'];
            $persona->setAttribute('ruta', $ruta);
            $persona->setAttribute('ruta_ids', [$persona->id]);
            $resultado->push($persona);

            $recorrer($persona->id, $ruta, [$persona->id]);
        }

        return $resultado;
    }
}