<?php

namespace Database\Seeders;

use App\Enums\PerfilAcesso;
use App\Enums\PermissaoPortal;
use App\Models\Portal\Perfil;
use App\Models\Portal\Permissao;
use Illuminate\Database\Seeder;

class PerfilSeeder extends Seeder
{
    /**
     * Cria (ou atualiza) os perfis padrão e suas permissões iniciais.
     */
    public function run(): void
    {
        $permissoes = collect(PermissaoPortal::cases())->mapWithKeys(fn (PermissaoPortal $permissao) => [
            $permissao->value => Permissao::query()->updateOrCreate(
                ['slug' => $permissao->value],
                ['nome' => $permissao->rotulo()],
            )->id,
        ]);

        foreach (PerfilAcesso::cases() as $perfilAcesso) {
            $perfil = Perfil::query()->updateOrCreate(
                ['slug' => $perfilAcesso->value],
                ['nome' => $perfilAcesso->rotulo()],
            );

            $perfil->permissoes()->sync(
                collect($this->permissoesPadrao($perfilAcesso))
                    ->map(fn (PermissaoPortal $permissao) => $permissoes[$permissao->value])
                    ->all()
            );
        }
    }

    /**
     * Matriz da especificação (seção 3.3). T vira a permissão de gestão,
     * P a de propor, C a de consulta e S a do setor daquele cargo.
     * A Vice-Presidência mantém a edição do site porque a tela de aprovação
     * reaproveita o formulário do CMS.
     *
     * @return list<PermissaoPortal>
     */
    private function permissoesPadrao(PerfilAcesso $perfil): array
    {
        $gestaoSetor = [
            PermissaoPortal::AcessarPortal,
            PermissaoPortal::PublicacoesCriar,
            PermissaoPortal::ProtocolosTratar,
            PermissaoPortal::TarefasGerenciar,
            PermissaoPortal::PropostasGerenciar,
        ];

        return match ($perfil) {
            PerfilAcesso::AdministradorSistema => [
                PermissaoPortal::AcessarPortal,
                PermissaoPortal::CriarUsuarios,
                PermissaoPortal::ConfigurarSistema,
                PermissaoPortal::AuditoriaVer,
            ],
            PerfilAcesso::Presidencia => [
                PermissaoPortal::AcessarPortal,
                PermissaoPortal::CriarUsuarios,
                PermissaoPortal::AlterarCargos,
                PermissaoPortal::EditarSite,
                PermissaoPortal::AprovarSite,
                PermissaoPortal::EnviarAvisos,
                PermissaoPortal::PublicacoesCriar,
                PermissaoPortal::PublicacoesAprovar,
                PermissaoPortal::EventosGerenciar,
                PermissaoPortal::InscritosVer,
                PermissaoPortal::InscritosExportar,
                PermissaoPortal::ProtocolosTriar,
                PermissaoPortal::ProtocolosTratar,
                PermissaoPortal::TarefasGerenciar,
                PermissaoPortal::PropostasGerenciar,
                PermissaoPortal::FrequenciaGerenciar,
                PermissaoPortal::CertificadosEmitir,
                PermissaoPortal::AuditoriaVer,
                PermissaoPortal::SistemaConsultar,
            ],
            PerfilAcesso::VicePresidencia => [
                PermissaoPortal::AcessarPortal,
                PermissaoPortal::EditarSite,
                PermissaoPortal::AprovarSite,
                PermissaoPortal::EnviarAvisos,
                PermissaoPortal::PublicacoesCriar,
                PermissaoPortal::PublicacoesAprovar,
                PermissaoPortal::EventosGerenciar,
                PermissaoPortal::InscritosVer,
                PermissaoPortal::InscritosExportar,
                PermissaoPortal::ProtocolosConsultar,
                PermissaoPortal::ProtocolosTratar,
                PermissaoPortal::TarefasGerenciar,
                PermissaoPortal::PropostasGerenciar,
                PermissaoPortal::FrequenciaGerenciar,
                PermissaoPortal::CertificadosEmitir,
                PermissaoPortal::UsuariosConsultar,
                PermissaoPortal::AuditoriaConsultar,
            ],
            PerfilAcesso::DiretoriaComunicacao => [
                PermissaoPortal::AcessarPortal,
                PermissaoPortal::EditarSite,
                PermissaoPortal::PublicacoesCriar,
                PermissaoPortal::EventosPropor,
                PermissaoPortal::InscritosVer,
                PermissaoPortal::ProtocolosTratar,
                PermissaoPortal::TarefasGerenciar,
                PermissaoPortal::PropostasGerenciar,
                PermissaoPortal::FrequenciaConsultar,
            ],
            PerfilAcesso::DiretoriaExtensao => [
                ...$gestaoSetor,
                PermissaoPortal::EventosGerenciar,
                PermissaoPortal::InscritosVer,
                PermissaoPortal::InscritosExportar,
                PermissaoPortal::FrequenciaConsultar,
                PermissaoPortal::CertificadosEmitir,
            ],
            PerfilAcesso::DiretoriaPesquisa, PerfilAcesso::DiretoriaFinanceira => [
                ...$gestaoSetor,
                PermissaoPortal::InscritosVer,
                PermissaoPortal::InscritosExportar,
                PermissaoPortal::FrequenciaConsultar,
                PermissaoPortal::CertificadosEmitir,
            ],
            PerfilAcesso::CoordenacaoEventos => [
                ...$gestaoSetor,
                PermissaoPortal::EventosGerenciar,
                PermissaoPortal::InscritosVer,
                PermissaoPortal::InscritosExportar,
            ],
            PerfilAcesso::CoordenacaoSecretaria => [
                ...$gestaoSetor,
                PermissaoPortal::CertificadosEmitir,
            ],
            PerfilAcesso::CoordenacaoIntegracao => [
                ...$gestaoSetor,
                PermissaoPortal::FrequenciaGerenciar,
                PermissaoPortal::MembrosGerenciar,
            ],
            PerfilAcesso::CoordenacaoPesquisa, PerfilAcesso::CoordenacaoMidias => $gestaoSetor,
            PerfilAcesso::Ligante => [
                PermissaoPortal::AcessarPortal,
                PermissaoPortal::PublicacoesCriar,
                PermissaoPortal::EventosConsultar,
                PermissaoPortal::TarefasGerenciar,
                PermissaoPortal::PropostasConsultar,
                PermissaoPortal::FrequenciaPropria,
            ],
            PerfilAcesso::Consulta => [
                PermissaoPortal::AcessarPortal,
                PermissaoPortal::EventosConsultar,
                PermissaoPortal::PropostasConsultar,
                PermissaoPortal::FrequenciaConsultar,
            ],
            PerfilAcesso::Visitante => [],
        };
    }
}
