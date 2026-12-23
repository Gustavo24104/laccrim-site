<?php

use App\Enums\PerfilAcesso;
use App\Enums\PermissaoPortal;
use App\Models\User;
use Database\Seeders\PerfilSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(PerfilSeeder::class);
});

test('visitante não autenticado é levado ao login ao tentar acessar o portal', function () {
    $this->get('/portal/dashboard')->assertRedirect(route('login'));
});

test('ligante acessa o portal', function () {
    $ligante = User::factory()->comPerfil(PerfilAcesso::Ligante)->create();

    $this->actingAs($ligante)->get('/portal/dashboard')->assertOk();
});

test('perfil sem permissão de portal é bloqueado', function (?PerfilAcesso $perfil) {
    $usuario = $perfil
        ? User::factory()->comPerfil($perfil)->create()
        : User::factory()->create();

    $this->actingAs($usuario)->get('/portal/dashboard')->assertForbidden();
})->with([
    'visitante' => [PerfilAcesso::Visitante],
    'sem perfil' => [null],
]);

test('cada perfil recebe apenas as permissões previstas', function (PerfilAcesso $perfil, array $permitidas) {
    $usuario = User::factory()->comPerfil($perfil)->create();

    foreach (PermissaoPortal::cases() as $permissao) {
        expect($usuario->can($permissao->value))
            ->toBe(in_array($permissao, $permitidas, true), "{$perfil->value} → {$permissao->value}");
    }
})->with([
    'administrador do sistema' => [PerfilAcesso::AdministradorSistema, [
        PermissaoPortal::AcessarPortal, PermissaoPortal::CriarUsuarios, PermissaoPortal::ConfigurarSistema,
        PermissaoPortal::AuditoriaVer,
    ]],
    'presidência' => [PerfilAcesso::Presidencia, [
        PermissaoPortal::AcessarPortal, PermissaoPortal::CriarUsuarios, PermissaoPortal::AlterarCargos,
        PermissaoPortal::EditarSite, PermissaoPortal::AprovarSite, PermissaoPortal::EnviarAvisos,
        PermissaoPortal::PublicacoesCriar, PermissaoPortal::PublicacoesAprovar, PermissaoPortal::EventosGerenciar,
        PermissaoPortal::InscritosVer, PermissaoPortal::InscritosExportar, PermissaoPortal::ProtocolosTriar,
        PermissaoPortal::ProtocolosTratar, PermissaoPortal::TarefasGerenciar, PermissaoPortal::PropostasGerenciar,
        PermissaoPortal::FrequenciaGerenciar, PermissaoPortal::CertificadosEmitir, PermissaoPortal::AuditoriaVer,
        PermissaoPortal::SistemaConsultar,
    ]],
    'vice-presidência' => [PerfilAcesso::VicePresidencia, [
        PermissaoPortal::AcessarPortal, PermissaoPortal::EditarSite, PermissaoPortal::AprovarSite,
        PermissaoPortal::EnviarAvisos, PermissaoPortal::PublicacoesCriar, PermissaoPortal::PublicacoesAprovar,
        PermissaoPortal::EventosGerenciar, PermissaoPortal::InscritosVer, PermissaoPortal::InscritosExportar,
        PermissaoPortal::ProtocolosConsultar, PermissaoPortal::ProtocolosTratar, PermissaoPortal::TarefasGerenciar,
        PermissaoPortal::PropostasGerenciar, PermissaoPortal::FrequenciaGerenciar, PermissaoPortal::CertificadosEmitir,
        PermissaoPortal::UsuariosConsultar, PermissaoPortal::AuditoriaConsultar,
    ]],
    'diretor de comunicação' => [PerfilAcesso::DiretoriaComunicacao, [
        PermissaoPortal::AcessarPortal, PermissaoPortal::EditarSite, PermissaoPortal::PublicacoesCriar,
        PermissaoPortal::EventosPropor, PermissaoPortal::InscritosVer, PermissaoPortal::ProtocolosTratar,
        PermissaoPortal::TarefasGerenciar, PermissaoPortal::PropostasGerenciar, PermissaoPortal::FrequenciaConsultar,
    ]],
    'ligante' => [PerfilAcesso::Ligante, [
        PermissaoPortal::AcessarPortal, PermissaoPortal::PublicacoesCriar, PermissaoPortal::EventosConsultar,
        PermissaoPortal::TarefasGerenciar, PermissaoPortal::PropostasConsultar, PermissaoPortal::FrequenciaPropria,
    ]],
    'consulta' => [PerfilAcesso::Consulta, [
        PermissaoPortal::AcessarPortal, PermissaoPortal::EventosConsultar, PermissaoPortal::PropostasConsultar,
        PermissaoPortal::FrequenciaConsultar,
    ]],
]);

test('usuário com mais de um perfil soma as permissões', function () {
    $usuario = User::factory()
        ->comPerfil(PerfilAcesso::Ligante)
        ->comPerfil(PerfilAcesso::DiretoriaComunicacao)
        ->create();

    expect($usuario->can(PermissaoPortal::EditarSite->value))->toBeTrue()
        ->and($usuario->can(PermissaoPortal::AprovarSite->value))->toBeFalse();
});
