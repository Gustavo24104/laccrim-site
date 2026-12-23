<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Entrada das áreas da matriz de permissões cujo fluxo ainda será implementado.
 * A rota já exige a permissão; a tela só confirma o acesso.
 */
class ModuloPortalController extends Controller
{
    public function __invoke(Request $request): View
    {
        return view('paginas.portal.modulo', [
            'titulo' => $request->route()->defaults['titulo'],
            'descricao' => $request->route()->defaults['descricao'],
        ]);
    }
}
