<?php

use App\Enums\PermissaoPortal;
use App\Http\Controllers\Portal\AusenciaController;
use App\Http\Controllers\Portal\AvisoController;
use App\Http\Controllers\Portal\CargoUsuarioController;
use App\Http\Controllers\Portal\ConfiguracoesController;
use App\Http\Controllers\Portal\ConteudoController;
use App\Http\Controllers\Portal\DashboardController;
use App\Http\Controllers\Portal\DevolverConteudoController;
use App\Http\Controllers\Portal\FotoPerfilController;
use App\Http\Controllers\Portal\ModuloPortalController;
use App\Http\Controllers\Portal\NotificacaoController;
use App\Http\Controllers\Portal\PortalController;
use App\Http\Controllers\Portal\PrimeiroAcessoController;
use App\Http\Controllers\Portal\RestaurarVersaoConteudoController;
use App\Http\Controllers\Portal\UsuarioController;
use Illuminate\Support\Facades\Route;

Route::get('/', PortalController::class)->name('portal')->defaults('titulo', 'Portal da Liga')->middleware('guest');
Route::get('/dashboard', DashboardController::class)->name('dashboard');
Route::get('/dois-fatores', function () {
    return view('paginas.portal.dois_fatores', ['titulo' => 'Configs']);
});

Route::get('/configuracoes', ConfiguracoesController::class)->name('configuracoes');
Route::put('/configuracoes/foto', [FotoPerfilController::class, 'update'])->name('configuracoes.foto');
Route::put('/configuracoes/ausencia', AusenciaController::class)->name('configuracoes.ausencia');

Route::middleware('can:'.PermissaoPortal::EditarSite->value)->group(function () {
    Route::put('/conteudo/{area}', [ConteudoController::class, 'update'])->name('conteudo.update');
    Route::post('/conteudo/{area}/versoes/{versao}/restaurar', RestaurarVersaoConteudoController::class)->name('conteudo.versoes.restaurar')->whereNumber('versao');
    Route::get('/conteudo/{area}', [ConteudoController::class, 'edit'])->name('conteudo.edit');
    Route::get('/conteudo', [ConteudoController::class, 'index'])->name('conteudo.index');
});

Route::post('/conteudo/{area}/devolver', DevolverConteudoController::class)->name('conteudo.devolver')->middleware('can:'.PermissaoPortal::AprovarSite->value);

Route::post('/notificacoes/lidas', [NotificacaoController::class, 'marcarTodasComoLidas'])->name('notificacoes.lidas');
Route::post('/notificacoes/{notificacao}/lida', [NotificacaoController::class, 'marcarComoLida'])->name('notificacoes.lida')->whereUuid('notificacao');

Route::middleware('can:'.PermissaoPortal::EnviarAvisos->value)->group(function () {
    Route::post('/avisos', [AvisoController::class, 'store'])->name('avisos.store');
    Route::get('/avisos/criar', [AvisoController::class, 'create'])->name('avisos.create');
});

Route::get('/primeiro-acesso', [PrimeiroAcessoController::class, 'edit'])->name('primeiro-acesso.edit');
Route::put('/primeiro-acesso', [PrimeiroAcessoController::class, 'update'])->name('primeiro-acesso.update');

Route::middleware('can:'.PermissaoPortal::CriarUsuarios->value)->group(function () {
    Route::post('/usuarios', [UsuarioController::class, 'store'])->name('usuarios.store');
    Route::get('/usuarios/criar', [UsuarioController::class, 'create'])->name('usuarios.create');
});

Route::put('/usuarios/{usuario}/cargo', [CargoUsuarioController::class, 'update'])->name('usuarios.cargo.update')->middleware('can:'.PermissaoPortal::AlterarCargos->value);
Route::get('/usuarios', [UsuarioController::class, 'index'])->name('usuarios.index')->middleware('can:usuarios.listar');

foreach ([
    ['publicacoes', 'publicacoes.index', PermissaoPortal::PublicacoesCriar->value, 'Publicações', 'Notícias, editais e atas. Quem cria envia para aprovação; o site só mostra o que for aprovado e publicado.'],
    ['publicacoes/aprovacao', 'publicacoes.aprovacao', PermissaoPortal::PublicacoesAprovar->value, 'Aprovar publicações', 'Fila do que foi proposto e ainda não foi publicado. A Vice-Presidência aprova quando a Presidência está ausente.'],
    ['eventos', 'eventos.index', 'eventos.acessar', 'Eventos', 'Gestão, proposta ou consulta dos eventos da Liga, conforme o cargo.'],
    ['inscritos', 'inscritos.index', PermissaoPortal::InscritosVer->value, 'Inscritos', 'Listas de inscritos. A exportação fica restrita a quem tem essa permissão e gera registro de auditoria.'],
    ['protocolos', 'protocolos.index', 'protocolos.fila', 'Protocolos', 'Fila de protocolos recebidos. A Presidência tria e encaminha; a Vice-Presidência consulta.'],
    ['protocolos/recebidos', 'protocolos.recebidos', PermissaoPortal::ProtocolosTratar->value, 'Protocolos recebidos', 'Protocolos encaminhados ao seu setor para parecer e resposta.'],
    ['tarefas', 'tarefas.index', PermissaoPortal::TarefasGerenciar->value, 'Tarefas', 'Criação, atribuição e acompanhamento de tarefas e prazos.'],
    ['propostas', 'propostas.index', 'propostas.acessar', 'Propostas semestrais', 'Propostas do semestre. Presidência e Vice-Presidência veem todas; os demais cargos, o próprio setor.'],
    ['frequencia', 'frequencia.index', 'frequencia.acessar', 'Frequência', 'Lançamento, relatório ou o registro da própria presença, conforme o cargo.'],
    ['certificados', 'certificados.index', PermissaoPortal::CertificadosEmitir->value, 'Certificados', 'Emissão de certificados com código de verificação pública.'],
    ['auditoria', 'auditoria.index', 'auditoria.acessar', 'Auditoria', 'Registro de logins, mudanças de cargo, aprovações, protocolos e exportações.'],
    ['sistema', 'sistema.index', 'sistema.acessar', 'Sistema', 'Configurações técnicas. O Administrador do Sistema altera; a Presidência consulta.'],
] as [$caminho, $nome, $permissao, $titulo, $descricao]) {
    Route::get('/'.$caminho, ModuloPortalController::class)
        ->name($nome)
        ->middleware('can:'.$permissao)
        ->defaults('titulo', $titulo)
        ->defaults('descricao', $descricao);
}
