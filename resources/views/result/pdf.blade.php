<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Resultados {{ $ano }}</title>
    <style>
        @page { margin: 10mm 8mm 8mm; }

        body { font-family: Arial, Helvetica, sans-serif; font-size: 13px; }
        table { border-collapse: collapse; width: 100%; margin-top: 6px; }
        th, td { border: 1px solid #000; padding: 1.5px; text-align: center; line-height: 1.15; }
        th { background-color: #b3b3b3; }

        .tabela-wrapper { 
            page-break-before: always;
            page-break-inside: auto;
            margin-bottom: 2rem; 
        }

        .tabela-wrapper:first-of-type {
            page-break-before: auto;
        }

        .tabela-wrapper table {
            page-break-inside: auto;
        }

        .tabela-wrapper tr {
            page-break-inside: avoid;
            page-break-after: auto;
        }

        .assinatura-bloco {
            page-break-inside: avoid;
            page-break-before: avoid;
            break-inside: avoid-page;
            margin-top: 0.05rem;
            font-size: 12px;
            line-height: 1.1;
        }

        .assinatura-bloco p {
            margin: 0;
        }

        .assinatura-img {
            width: 120px;
            max-height: 36px;
        }
    </style>
</head>
<body>

@foreach ($cursos as $curso)
    @foreach (['PCD', 'PUBLICA-AMPLA', 'PUBLICA-PROX-EEEP', 'PRIVATE-AMPLA', 'PRIVATE-PROX-EEEP'] as $categoria)
        @if (!$classificados[$curso->id][$categoria]->isEmpty())
            @include('result.tabela-pdf', [
                'ano' => $ano,
                'cursoNome' => $curso->nome,
                'alunos' => $classificados[$curso->id][$categoria],
                'origin' => $categoria,
                'type' => str_contains($categoria, 'PRIVATE') ? 'Particular' : 'Pública',
                'flag' => true,
            ])
        @endif
    @endforeach

    {{-- Classificáveis - Escola Pública --}}
    @if (!empty($publica_classfv[$curso->id]) && $publica_classfv[$curso->id]->count())
        @include('result.tabela-pdf', [
            'alunos' => $publica_classfv[$curso->id],
            'flag' => false,
            'origin' => null,
            'cursoNome' => $curso->nome,
            'ano' => $ano,
            'type' => 'Pública'
        ])
    @endif

    {{-- Classificáveis - Escola Particular --}}
    @if (!empty($private_classfv[$curso->id]) && $private_classfv[$curso->id]->count())
        @include('result.tabela-pdf', [
            'alunos' => $private_classfv[$curso->id],
            'flag' => false,
            'origin' => null,
            'cursoNome' => $curso->nome,
            'ano' => $ano,
            'type' => 'Privada'
        ])
    @endif
@endforeach
</body>
</html>