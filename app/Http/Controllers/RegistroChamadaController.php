<?php

namespace App\Http\Controllers;

use App\Models\RegistroChamada;
use Illuminate\Http\Request;

class RegistroChamadaController extends Controller
{
    public function index(Request $request)
    {
        $registros = RegistroChamada::with([
            'paciente',
            'funcionario',
            'triagem',
        ])
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        return view('registros-chamadas.index', compact('registros'));
    }
}
