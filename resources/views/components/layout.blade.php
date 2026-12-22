@props(['titulo' => null, 'descricao' => null])

@php
    $tituloCompleto = $titulo ? "{$titulo} – {$identidade['sigla']}" : $identidade['sigla'];
    $descricaoPagina = $descricao ?? $identidade['descricao'];
    $declaracoesCss = implode('', array_map(
        fn (string $valor, string $nome): string => "--color-{$nome}: {$valor};",
        $coresPersonalizadas,
        array_keys($coresPersonalizadas),
    ));
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" @class(['dark' => request()->cookie('tema') === 'escuro'])>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $tituloCompleto }}</title>
    <link rel="icon" type="image/x-icon" href="/images/logo_laccrim.svg">
    <meta name="description" content="{{ $descricaoPagina }}">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="pt_BR">
    <meta property="og:title" content="{{ $tituloCompleto }}">
    <meta property="og:description" content="{{ $descricaoPagina }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @if ($areaEmPrevia)
        <meta name="robots" content="noindex, nofollow">
    @endif

    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @if ($declaracoesCss !== '')
        {{-- A tag fica partida para o validador de CSS não ler este trecho como CSS. --}}
        @php echo '<'.'style>:root { '.$declaracoesCss.' }</'.'style>'; @endphp
    @endif
</head>
<body class="flex min-h-screen flex-col">
    <a href="#conteudo" class="sr-only z-50 rounded-md bg-destaque px-4 py-2 font-semibold text-primaria focus:not-sr-only focus:fixed focus:top-3 focus:left-3">
        Pular para o conteúdo
    </a>

    @if ($areaEmPrevia)
        <div class="bg-amber-100 px-4 py-2 text-center text-sm font-semibold text-amber-900" role="status">
            Pré-visualização do rascunho de "{{ $areaEmPrevia->pagina }} – {{ $areaEmPrevia->rotulo }}". Este conteúdo ainda não foi publicado.
        </div>
    @endif

    <x-site.header :identidade="$identidade" :itens-menu="$itensMenu" :item-menu-destaque="$itemMenuDestaque" />

    <main id="conteudo" tabindex="-1" class="flex-1 focus:outline-none">
        {{ $slot }}
    </main>
    <x-site.footer :identidade="$identidade" :rodape="$rodape" />
</body>
</html>
