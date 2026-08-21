<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Vinculo;

class VinculoController extends Controller
{
    public function index()
    {
        return response()->json(
            Vinculo::with(['paciente', 'profissional'])->orderByDesc('iniciado_em')->get()
        );
    }
}
