<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\DirectoryAdmin;
use Illuminate\Http\Request;

class DirectoryController extends Controller
{

    public function index(Request $request)
    {
        $vista = 'maestros';

        $departamentoId = $request->integer('departamento');   // 0 si no viene

        // La División primero (show_card = 0) y luego los departamentos
        $departamentos = Department::orderBy('show_card')->orderBy('name')->get();

        $maestros = DirectoryAdmin::with('departments')
            ->when($departamentoId, fn ($q) => $q->whereHas(
                'departments',
                fn ($d) => $d->where('departments.id', $departamentoId)
            ))
            ->orderBy('jerarquia')
            ->orderBy('full_name')
            ->get();

        return view('directorio.index', [
            'vista'              => $vista,
            'maestros'           => $maestros,
            'departamentos'      => $departamentos,
            'departamentoId'     => $departamentoId,
            'departamentoActual' => $departamentos->firstWhere('id', $departamentoId),
        ]);
    }
}   