<?php

use App\Enums\PermissaoPortal;

return [

    /*
    |--------------------------------------------------------------------------
    | Menu lateral do Portal
    |--------------------------------------------------------------------------
    |
    | Cada item só aparece para quem possui a permissão indicada (null = todos
    | que acessam o portal). A mesma permissão protege a rota no servidor.
    |
    */

    'menu' => [
        ['rotulo' => 'Início', 'rota' => 'portal.dashboard', 'icone' => 'casa', 'permissao' => null],
        ['rotulo' => 'Publicações', 'rota' => 'portal.publicacoes.index', 'icone' => 'documento', 'permissao' => PermissaoPortal::PublicacoesCriar->value],
        ['rotulo' => 'Aprovar publicações', 'rota' => 'portal.publicacoes.aprovacao', 'icone' => 'lista', 'permissao' => PermissaoPortal::PublicacoesAprovar->value],
        ['rotulo' => 'Eventos', 'rota' => 'portal.eventos.index', 'icone' => 'calendario', 'permissao' => 'eventos.acessar'],
        ['rotulo' => 'Inscritos', 'rota' => 'portal.inscritos.index', 'icone' => 'usuario', 'permissao' => PermissaoPortal::InscritosVer->value],
        ['rotulo' => 'Protocolos', 'rota' => 'portal.protocolos.index', 'icone' => 'email', 'permissao' => 'protocolos.fila'],
        ['rotulo' => 'Protocolos recebidos', 'rota' => 'portal.protocolos.recebidos', 'icone' => 'seta', 'permissao' => PermissaoPortal::ProtocolosTratar->value],
        ['rotulo' => 'Tarefas', 'rota' => 'portal.tarefas.index', 'icone' => 'lista', 'permissao' => PermissaoPortal::TarefasGerenciar->value],
        ['rotulo' => 'Propostas', 'rota' => 'portal.propostas.index', 'icone' => 'livro', 'permissao' => 'propostas.acessar'],
        ['rotulo' => 'Frequência', 'rota' => 'portal.frequencia.index', 'icone' => 'relogio', 'permissao' => 'frequencia.acessar'],
        ['rotulo' => 'Certificados', 'rota' => 'portal.certificados.index', 'icone' => 'download', 'permissao' => PermissaoPortal::CertificadosEmitir->value],
        ['rotulo' => 'Usuários', 'rota' => 'portal.usuarios.index', 'icone' => 'pessoas', 'permissao' => 'usuarios.listar'],
        ['rotulo' => 'Novo usuário', 'rota' => 'portal.usuarios.create', 'icone' => 'usuario-mais', 'permissao' => PermissaoPortal::CriarUsuarios->value],
        ['rotulo' => 'Conteúdo do site', 'rota' => 'portal.conteudo.index', 'ativo_em' => 'portal.conteudo.*', 'icone' => 'documento', 'permissao' => PermissaoPortal::EditarSite->value],
        ['rotulo' => 'Enviar aviso', 'rota' => 'portal.avisos.create', 'icone' => 'envio', 'permissao' => PermissaoPortal::EnviarAvisos->value],
        ['rotulo' => 'Auditoria', 'rota' => 'portal.auditoria.index', 'icone' => 'lupa', 'permissao' => 'auditoria.acessar'],
        ['rotulo' => 'Sistema', 'rota' => 'portal.sistema.index', 'icone' => 'globo', 'permissao' => 'sistema.acessar'],
        ['rotulo' => 'Configurações', 'rota' => 'portal.configuracoes', 'icone' => 'engrenagem', 'permissao' => null],
    ],

    /*
    |--------------------------------------------------------------------------
    | Acesso livre em localhost
    |--------------------------------------------------------------------------
    |
    | Entra no portal sem login, com todas as permissões, para testes e
    | visualização de páginas. Só funciona com APP_ENV=local e requisições
    | vindas da própria máquina; em qualquer outro ambiente é ignorado.
    |
    */

    'acesso_livre_local' => [
        'habilitado' => (bool) env('PORTAL_ACESSO_LIVRE', false),
        'ips' => ['127.0.0.1', '::1'],
        'email' => 'desenvolvedor@localhost',
        'nome' => 'Desenvolvedor Local',
    ],

];
