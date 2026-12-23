<?php

use App\Enums\PerfilAcesso;
use App\Models\User;
use Database\Seeders\PerfilSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(PerfilSeeder::class);
});

test('cada cargo entra só nas áreas da matriz', function (PerfilAcesso $perfil, array $liberadas, array $negadas) {
    $usuario = User::factory()->comPerfil($perfil)->create();

    foreach ($liberadas as $rota) {
        $this->actingAs($usuario)->get(route($rota))->assertOk();
    }

    foreach ($negadas as $rota) {
        $this->actingAs($usuario)->get(route($rota))->assertForbidden();
    }
})->with([
    'diretoria de extensão gerencia eventos e não aprova publicação' => [
        PerfilAcesso::DiretoriaExtensao,
        ['portal.eventos.index', 'portal.inscritos.index', 'portal.certificados.index'],
        ['portal.publicacoes.aprovacao', 'portal.protocolos.index'],
    ],
    'diretoria de pesquisa não gerencia eventos' => [
        PerfilAcesso::DiretoriaPesquisa,
        ['portal.publicacoes.index', 'portal.protocolos.recebidos'],
        ['portal.eventos.index'],
    ],
    'coordenação de eventos vê inscritos e a de pesquisa não' => [
        PerfilAcesso::CoordenacaoEventos,
        ['portal.inscritos.index', 'portal.eventos.index'],
        ['portal.certificados.index', 'portal.frequencia.index'],
    ],
    'coordenação de integração lança frequência e vê membros' => [
        PerfilAcesso::CoordenacaoIntegracao,
        ['portal.frequencia.index', 'portal.usuarios.index'],
        ['portal.inscritos.index', 'portal.certificados.index'],
    ],
    'coordenação de secretaria emite certificados' => [
        PerfilAcesso::CoordenacaoSecretaria,
        ['portal.certificados.index', 'portal.tarefas.index'],
        ['portal.frequencia.index', 'portal.inscritos.index'],
    ],
    'consulta só lê eventos, propostas e frequência' => [
        PerfilAcesso::Consulta,
        ['portal.eventos.index', 'portal.propostas.index', 'portal.frequencia.index'],
        ['portal.publicacoes.index', 'portal.tarefas.index', 'portal.usuarios.index'],
    ],
]);

test('a vice-presidência só vê a aprovação de publicações com a presidência ausente', function () {
    $presidente = User::factory()->comPerfil(PerfilAcesso::Presidencia)->create();
    $vice = User::factory()->comPerfil(PerfilAcesso::VicePresidencia)->create();

    $this->actingAs($vice)->get(route('portal.publicacoes.aprovacao'))->assertForbidden();
    $this->actingAs($vice)->get(route('portal.dashboard'))->assertDontSee('Aprovar publicações');

    $presidente->forceFill(['ausente' => true])->save();

    $this->actingAs($vice)->get(route('portal.publicacoes.aprovacao'))->assertOk();
    $this->actingAs($vice)->get(route('portal.protocolos.index'))->assertOk();
    $this->actingAs($vice)->get(route('portal.protocolos.recebidos'))->assertOk();
});

test('quem só consulta usuários não altera cargo', function () {
    $vice = User::factory()->comPerfil(PerfilAcesso::VicePresidencia)->create();
    $ligante = User::factory()->comPerfil(PerfilAcesso::Ligante)->create();

    $this->actingAs($vice)->get(route('portal.usuarios.index'))
        ->assertOk()
        ->assertDontSee('name="perfil_id"', false);

    $this->actingAs($vice)
        ->put(route('portal.usuarios.cargo.update', $ligante), ['perfil_id' => 1])
        ->assertForbidden();
});
