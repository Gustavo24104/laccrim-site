<?php

namespace App\Http\Controllers\Portal;

use App\Contracts\PerfilRepository;
use App\Contracts\UsuarioRepository;
use App\Http\Controllers\Controller;
use App\Http\Requests\Portal\CriarUsuarioRequest;
use App\Mail\CriacaoUsuario;
use App\Models\Portal\Convite;
use App\Services\Portal\CriarUsuarioService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class UsuarioController extends Controller
{
    public function create(PerfilRepository $perfis): View
    {
        return view('paginas.portal.usuarios.criar', [
            'titulo' => 'Novo usuário',
            'perfis' => $perfis->todos(),
        ]);
    }

    public function store(CriarUsuarioRequest $request, CriarUsuarioService $criarUsuario): View
    {
        Log::emergency("aaaaaa botao clicado");
        //TODO: nao acho que esse botao devia criar o usuario no BD, na vdd. So o convite (perguntar)
        
        // $usuario = $criarUsuario->handle($request->validated());
        // return redirect()->route('portal.usuarios.create')
            // ->with('status', "Conta de {$usuario->name} criada. A senha provisória foi enviada para {$usuario->email}."); 

    // de qlqr modo... basta usar o Mail::To
        Mail::to($request['email'])->send(new CriacaoUsuario($request['name'], 'teste', 'temp'));
        return view('paginas.portal.dashboard');
    }

    public function testeRota(Request $request): View {
        Mail::to($request['email'])->send(new CriacaoUsuario($request['name'], 'teste', 'temp'));

        return view('paginas.portal.usuarios.criar', [
            'titulo' => 'Novo usuário',
            // 'perfis' => $perfis->todos(),
        ]);
    }

    public function index(UsuarioRepository $usuarios, PerfilRepository $perfis): View
    {
        return view('paginas.portal.usuarios.index', [
            'titulo' => 'Usuários',
            'usuarios' => $usuarios->listarComPerfis(),
            'perfis' => $perfis->todos(),
        ]);
    }
}
