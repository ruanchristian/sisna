@php
    $box = fn (bool $on) => $on ? 'X' : '&nbsp;';
    $nota = fn ($v) => $v !== null ? number_format((float) $v, 2, ',', '') : '';
    $opcao = $courses->search(fn ($c) => $c->id === $student->curso_id);
    $origem = (string) $student->origem;
    $publica = $student->isEscolaPublica();
    $dataInscricao = optional($student->created_at)->format('d/m/Y') ?? now()->format('d/m/Y');
@endphp
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ficha de inscrição nº {{ $student->numero_inscricao }} - {{ $student->nome }}</title>
    <style>
        @page { size: A4; margin: 6mm; }
        *, *::before, *::after { box-sizing: border-box; }
        body { margin: 0; background: #e9ecef; font-family: Arial, Helvetica, sans-serif; font-size: 12px; color: #000; }

        .toolbar { position: sticky; top: 0; z-index: 10; display: flex; gap: 12px; align-items: center;
                   justify-content: center; padding: 10px; background: #343a40; color: #fff; }
        .toolbar button { background: #3c6cac; color: #fff; border: 0; border-radius: 4px; padding: 8px 18px;
                          font-size: 14px; cursor: pointer; }

        .page { width: 210mm; min-height: 297mm; margin: 16px auto; padding: 10mm 12mm; background: #fff;
                box-shadow: 0 2px 8px rgba(0,0,0,.2); position: relative; }

        /* table-layout: fixed impede que textos longos alarguem a tabela além da folha */
        table.ficha { width: 100%; border-collapse: collapse; table-layout: fixed; }
        table.ficha td { border: 1px solid #000; padding: 3px 6px; vertical-align: middle; overflow-wrap: anywhere; }
        td.label { width: 23%; font-weight: bold; text-align: center; text-transform: uppercase; font-size: 11px; }
        .header { text-align: center; font-size: 11px; line-height: 1.3; }
        .header b { font-size: 12px; }
        .logo { width: 23%; text-align: center; }
        .logo img { width: 82px; height: 82px; max-width: 100%; object-fit: contain; }

        .line { display: flex; flex-wrap: wrap; align-items: baseline; gap: 2px 6px; margin: 2px 0; }
        .fill { flex: 1 1 0; min-width: 0; border-bottom: 1px solid #000; min-height: 15px; padding: 0 4px;
                font-weight: bold; overflow-wrap: anywhere; }
        .fill.sm { flex: 0 1 auto; min-width: 65px; }
        .chk { display: inline-block; min-width: 24px; text-align: center; font-weight: bold; }

        h3 { text-align: center; font-size: 12.5px; margin: 10px 0 4px; text-decoration: underline; }
        .termo { text-align: justify; line-height: 1.55; }
        .termo .fill { display: inline-block; min-width: 240px; max-width: 100%; }
        .sign { margin: 24px auto 0; width: 70%; border-top: 1px solid #000; text-align: center; padding-top: 2px; font-size: 11px; }

        table.docs { width: 100%; border-collapse: collapse; }
        table.docs td { padding: 2px 0; }
        table.docs td.opt { width: 68px; white-space: nowrap; }

        .obs .line { margin: 3px 0; }
        .obs .k { font-weight: bold; }

        /* Recibo de entrega de documentos */
        .recibo-sep { border: 0; border-top: 1px dashed #000; margin: 14px 0 10px; }
        .recibo-header { text-align: center; font-size: 11.5px; line-height: 1.35; margin-bottom: 6px; }
        .recibo-dados { font-size: 11.5px; line-height: 1.5; margin-bottom: 6px; }
        .recibo-info { font-size: 11px; line-height: 1.38; }
        .recibo-info p { margin: 3px 0; }
        .recibo-info ul { margin: 2px 0 4px; padding-left: 18px; }
        .recibo-info li { margin: 1px 0; }
        .hl { background: #ff0; padding: 0 2px; font-weight: bold; }

        @media print {
            body { background: #fff; font-size: 10.5px; }
            .toolbar { display: none; }
            html, body { width: 100%; }
            .page {
                margin: 0;
                padding: 4mm 6mm;
                width: 100%;
                max-width: 198mm;
                min-height: 285mm;
                height: 285mm;
                box-shadow: none;
                page-break-after: avoid;
                overflow: hidden;
            }
            table.ficha td { padding: 2.5px 4px; }
            td.label { font-size: 10px; }
            .header, .recibo-header { font-size: 10px; line-height: 1.25; }
            .header b { font-size: 10.5px; }
            .logo img { width: 64px; height: 64px; }
            h3 { font-size: 10.5px; margin: 7px 0 3px; }
            .line { line-height: 1.35; margin: 2px 0; }
            .fill { min-height: 13px; }
            .termo { line-height: 1.45; }
            .sign { margin-top: 10px; font-size: 9.5px; }
            table.docs td { padding: 1.5px 0; }
            .recibo-sep { margin: 8px 0 5px; }
            .recibo-dados { font-size: 10px; line-height: 1.35; margin-bottom: 4px; }
            .recibo-info { font-size: 9.5px; line-height: 1.28; }
            .recibo-info p { margin: 2px 0; }
            .recibo-info ul { margin: 2px 0 3px; }
            .recibo-info li { margin: 1px 0; }
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <button type="button" onclick="window.print()">🖨 Imprimir ficha</button>
    </div>

    <div class="page">
        <table class="ficha">
            <tr>
                <td class="logo"><img width="70" height="70" src="{{ asset('img/eeepjas-icon.png') }}" alt="Brasão da escola"></td>
                <td class="header">
                    <b>GOVERNO DO ESTADO DO CEARÁ</b><br>
                    SECRETARIA DA EDUCAÇÃO BÁSICA<br>
                    12ª COORDENADORIA REGIONAL DE DESENVOLVIMENTO DA EDUCAÇÃO<br>
                    <u>EEEP DR. JOSÉ ALVES DA SILVEIRA</u><br>
                    Av: Humberto Sena – 250 &nbsp; Contato: (88) 3441-3170<br>
                    <b>FICHA DE INSCRIÇÃO — SELEÇÃO {{ $student->process->ano }}</b>
                </td>
            </tr>
            <tr>
                <td class="label">
                    Identificação do aluno<br><br>
                    Nº de inscrição:<br>
                    <span style="font-size: 17px;">{{ $student->numero_inscricao }}</span>
                </td>
                <td>
                    <div class="line">Nome do aluno: <span class="fill">{{ $student->nome }}</span></div>
                    <div class="line">Data de nascimento:
                        <span class="fill">{{ \Carbon\Carbon::parse($student->data_nascimento)->format('d/m/Y') }}</span></div>
                    <div class="line">Endereço – Rua/Av.: <span class="fill">{{ mb_strtoupper($student->endereco) }}</span></div>
                    <div class="line">Nº <span class="fill sm">{{ $student->numero }}</span>
                        CEP <span class="fill sm">{{ $student->cep }}</span>
                        Bairro <span class="fill">{{ mb_strtoupper($student->bairro) }}</span></div>
                    <div class="line">Fones: <span class="fill">{{ $student->telefone_1 }}</span>
                        <span class="fill">{{ $student->telefone_2 }}</span></div>
                </td>
            </tr>
            <tr>
                <td class="label">Informações sobre a escola de origem</td>
                <td>
                    <div class="line">Escola em que cursou o 9º ano:
                        (<span class="chk">{!! $box($student->escola_origem_tipo === 'ESTADUAL') !!}</span>) Estadual
                        (<span class="chk">{!! $box($student->escola_origem_tipo === 'MUNICIPAL') !!}</span>) Municipal
                        (<span class="chk">{!! $box($student->escola_origem_tipo === 'PARTICULAR') !!}</span>) Particular
                    </div>
                    <div class="line">Escola: <span class="fill">{{ $student->escola_origem_nome }}</span></div>
                </td>
            </tr>
            <tr>
                <td class="label">Opção de curso</td>
                <td>
                    <div>CURSOS:
                        @foreach ($courses as $n => $course)
                            <b>{{ $n + 1 }}.</b> {{ mb_strtoupper($course->nome) }}@if (!$loop->last) &nbsp; @endif
                        @endforeach
                    </div>
                    <div class="line" style="justify-content: center; margin-top: 4px;">
                        (<span class="chk">{{ $opcao !== false ? $opcao + 1 : '' }}</span>) OPÇÃO DE CURSO
                        — <b>{{ mb_strtoupper(optional($student->course)->nome) }}</b>
                    </div>
                </td>
            </tr>
        </table>

        <h3>TERMO DE CIÊNCIA</h3>
        <div class="termo">
            Eu, <span class="fill">{{ mb_strtoupper($student->responsavel_nome) }}</span>
            (<b>{{ $student->responsavel_parentesco }}</b>), responsável pelo(a) aluno(a) acima citado, estou ciente das
            normas do edital de adesão da EEEP DR. JOSÉ ALVES DA SILVEIRA e declaro que fiz a escolha do Curso Técnico de
            Nível Médio de acordo com a opção do(a) aluno(a).
        </div>
        <div style="text-align: right; margin-top: 4px;">Quixeramobim, {{ $dataInscricao }}.</div><br>
        <div class="sign">Assinatura do(a) responsável pelo aluno</div>

        <h3>ENTREGA DE DOCUMENTOS E OBSERVAÇÕES</h3>
        <table class="docs">
            @foreach ([
                'doc_comprovante_idade' => 'Entregou a cópia do comprovante de idade (Registro de Nascimento; RG)',
                'doc_comprovante_residencia' => 'Entregou a cópia do comprovante de residência',
                'doc_historico' => 'Entregou a cópia do histórico ou declaração com notas do 6º ao 9º ano',
            ] as $field => $label)
                <tr>
                    <td>{{ $label }}</td>
                    <td class="opt">(<span class="chk">{!! $box($student->$field) !!}</span>) SIM</td>
                    <td class="opt">(<span class="chk">{!! $box(!$student->$field) !!}</span>) Não</td>
                </tr>
            @endforeach
        </table>

        <h3>OBSERVAÇÕES</h3>
        <div class="obs">
            <div class="line"><span class="k">Média aritmética das notas do 6º ao 9º ano:</span>
                <span class="fill sm">{{ $nota($student->media_final) }}</span></div>
            <div class="line"><span class="k">Média aritmética da disciplina de Língua Portuguesa:</span>
                <span class="fill sm">{{ $nota($student->media_pt) }}</span></div>
            <div class="line"><span class="k">Média aritmética da disciplina de Matemática:</span>
                <span class="fill sm">{{ $nota($student->media_mt) }}</span></div>
            <div class="line"><span class="k">Ampla Concorrência:</span>
                (<span class="chk">{!! $box(str_ends_with($origem, 'AMPLA')) !!}</span>)</div>
            <div class="line"><span class="k">Bairro de Território da Escola:</span>
                (<span class="chk">{!! $box(str_ends_with($origem, 'PROX-EEEP')) !!}</span>) Qual:
                <span class="fill">{{ str_ends_with($origem, 'PROX-EEEP') ? mb_strtoupper($student->bairro) : '' }}</span></div>
            <div class="line"><span class="k">Necessidades Especiais:</span>
                (<span class="chk">{!! $box($origem === 'PCD') !!}</span>)</div>
            <div class="line"><span class="k">Escola Pública:</span>
                (<span class="chk">{!! $box($publica) !!}</span>)
                &nbsp;&nbsp;&nbsp;&nbsp;<span class="k">Escola Particular:</span>
                (<span class="chk">{!! $box(!$publica) !!}</span>)</div>
        </div><br><br>

        <div class="sign">
            <b>({{ optional($student->inscritoPor)->name }})</b><br>
            Assinatura do(a) do funcionário responsável pela inscrição
        </div>
        <br>
        <hr class="recibo-sep">
        <br>

        <div class="recibo-header">
            <b>EEEP DR. JOSÉ ALVES DA SILVEIRA – Fone/Fax: (88) 3441-3170</b><br>
            <b>RECIBO DE ENTREGA DE DOCUMENTOS</b>
        </div>

        <div class="recibo-dados">
            <div class="line">
                <span>NOME DO ALUNO(A):</span> <span class="fill">{{ $student->nome }}</span>
                <span>MÉDIA:</span> <span class="fill sm">{{ $nota($student->media_final) }}</span>
            </div>
            <div class="line">
                <span>OPÇÃO DE CURSO</span> (<span class="fill">{{ mb_strtoupper(optional($student->course)->nome) }}</span>)
            </div>
        </div>

        <div class="recibo-info">
            <p><b>DIVULGAÇÃO DOS RESULTADOS:</b> Escola, emissoras de rádio, site da CREDE 12, INSTAGRAM</p>
            <p><b>DATA DO RESULTADO PRELIMINAR:</b> <span class="hl">14/12/2026</span> &rarr; <b>DATA DO RESULTADO:</b> <span class="hl">21/12/2026</span></p>
            <p><b>Matrícula dos Classificados – OBS:</b> Comparecer o <b>aluno</b> acompanhado do <b>Responsável</b> para participar de Seminário de Introdução ao Curso, entrevista com orientações sobre as normas e funcionamento da Escola, conforme calendário a seguir:</p>
            <ul>
                <li><b>04 de janeiro de 2027 – 07:30 às 11:30</b> – Curso Téc. em Administração</li>
                <li><b>04 de janeiro de 2027 – 12:30 às 16:30</b> – Curso Téc. em Edificações</li>
                <li><b>05 de janeiro de 2027 – 07:30 às 11:30</b> – Curso Téc. em Enfermagem</li>
                <li><b>06 de janeiro de 2027 – 07:30 às 11:30</b> – Curso Téc. em Inteligência Artificial</li>
                <li><b>07 de janeiro de 2027 – 07:30 às 11:30</b> – Curso Téc. em Manutenção Automotiva</li>
            </ul>
            <p><b>OBS:</b> Será entregue uma senha na entrada e as matrículas ocorrerão por ordem de chegada.</p>
            <p><b>DOCUMENTAÇÃO NECESSÁRIA PARA A MATRÍCULA:</b></p>
            <ul>
                <li>a) Histórico Escolar (se já concluiu) ou declaração de aprovação expedida pela escola de origem;</li>
                <li>b) <b>02</b> fotografias recentes e iguais;</li>
                <li>c) Cópia de RG, CPF, Título de Eleitor, Bolsa Família e cartão do SUS (se tiver);</li>
                <li>d) <b>01</b> (uma) pasta escolar;</li>
                <li>e) Número do NIS do (a) aluno(a).</li>
                <li>f) Cartão de vacinação do (a) aluno (a) com até 18 anos de idade.</li>
            </ul>
            <p><b>OBS:</b> Encerrada a matrícula dos classificados, havendo desistência os classificáveis serão contactados por telefone.</p>
        </div><br><br>

        <div class="sign">
            <b>({{ optional($student->inscritoPor)->name }})</b><br>
            Assinatura do(a) do funcionário responsável pela inscrição
        </div>
    </div>
</body>
</html>