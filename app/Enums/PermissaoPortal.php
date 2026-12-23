<?php

namespace App\Enums;

/**
 * Permissões verificadas pelo código. Cada caso é registrado como Gate com o próprio valor.
 */
enum PermissaoPortal: string
{
    case AcessarPortal = 'portal.acessar';
    case CriarUsuarios = 'usuarios.criar';
    case AlterarCargos = 'usuarios.alterar_cargo';
    case EditarSite = 'cms.editar';
    case AprovarSite = 'cms.aprovar';
    case ConfigurarSistema = 'sistema.configurar';
    case SistemaConsultar = 'sistema.consultar';
    case EnviarAvisos = 'avisos.enviar';
    case PublicacoesCriar = 'publicacoes.criar';
    case PublicacoesAprovar = 'publicacoes.aprovar';
    case EventosGerenciar = 'eventos.gerenciar';
    case EventosPropor = 'eventos.propor';
    case EventosConsultar = 'eventos.consultar';
    case InscritosVer = 'inscritos.ver';
    case InscritosExportar = 'inscritos.exportar';
    case ProtocolosTriar = 'protocolos.triar';
    case ProtocolosConsultar = 'protocolos.consultar';
    case ProtocolosTratar = 'protocolos.tratar';
    case TarefasGerenciar = 'tarefas.gerenciar';
    case PropostasGerenciar = 'propostas.gerenciar';
    case PropostasConsultar = 'propostas.consultar';
    case FrequenciaGerenciar = 'frequencia.gerenciar';
    case FrequenciaConsultar = 'frequencia.consultar';
    case FrequenciaPropria = 'frequencia.propria';
    case CertificadosEmitir = 'certificados.emitir';
    case UsuariosConsultar = 'usuarios.consultar';
    case MembrosGerenciar = 'usuarios.membros';
    case AuditoriaVer = 'auditoria.ver';
    case AuditoriaConsultar = 'auditoria.consultar';

    public function rotulo(): string
    {
        return match ($this) {
            self::AcessarPortal => 'Acessar o Portal da Liga',
            self::CriarUsuarios => 'Criar contas de usuários',
            self::AlterarCargos => 'Alterar cargos de usuários',
            self::EditarSite => 'Editar conteúdo do site (CMS)',
            self::AprovarSite => 'Aprovar alterações do site (CMS)',
            self::ConfigurarSistema => 'Configurações técnicas do sistema',
            self::SistemaConsultar => 'Consultar configurações do sistema',
            self::EnviarAvisos => 'Enviar avisos gerais aos membros',
            self::PublicacoesCriar => 'Criar publicações (notícia, edital, ata)',
            self::PublicacoesAprovar => 'Aprovar publicações',
            self::EventosGerenciar => 'Gerenciar eventos',
            self::EventosPropor => 'Propor eventos',
            self::EventosConsultar => 'Consultar eventos',
            self::InscritosVer => 'Ver inscritos',
            self::InscritosExportar => 'Exportar inscritos',
            self::ProtocolosTriar => 'Triar e encaminhar protocolos',
            self::ProtocolosConsultar => 'Consultar a fila de protocolos',
            self::ProtocolosTratar => 'Tratar protocolo encaminhado',
            self::TarefasGerenciar => 'Criar e atribuir tarefas',
            self::PropostasGerenciar => 'Gerenciar propostas semestrais',
            self::PropostasConsultar => 'Consultar propostas semestrais',
            self::FrequenciaGerenciar => 'Lançar frequência e ver relatórios',
            self::FrequenciaConsultar => 'Consultar frequência',
            self::FrequenciaPropria => 'Registrar a própria frequência',
            self::CertificadosEmitir => 'Emitir certificados',
            self::UsuariosConsultar => 'Consultar usuários e cargos',
            self::MembrosGerenciar => 'Gerenciar membros',
            self::AuditoriaVer => 'Ver logs de auditoria',
            self::AuditoriaConsultar => 'Consultar logs de auditoria',
        };
    }

    /**
     * Habilidades de entrada de uma tela, satisfeitas por qualquer permissão da lista.
     * A ação de escrita continua exigindo a permissão específica.
     *
     * @return array<string, list<self>>
     */
    public static function compostos(): array
    {
        return [
            'eventos.acessar' => [self::EventosGerenciar, self::EventosPropor, self::EventosConsultar],
            'protocolos.fila' => [self::ProtocolosTriar, self::ProtocolosConsultar],
            'propostas.acessar' => [self::PropostasGerenciar, self::PropostasConsultar],
            'frequencia.acessar' => [self::FrequenciaGerenciar, self::FrequenciaConsultar, self::FrequenciaPropria],
            'usuarios.listar' => [self::AlterarCargos, self::UsuariosConsultar, self::MembrosGerenciar],
            'auditoria.acessar' => [self::AuditoriaVer, self::AuditoriaConsultar],
            'sistema.acessar' => [self::ConfigurarSistema, self::SistemaConsultar],
        ];
    }
}
