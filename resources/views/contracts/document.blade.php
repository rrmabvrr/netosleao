<!DOCTYPE html>
<html lang="pt-BR" class="h-full bg-slate-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contrato de Locação Residencial - {{ $contract->contract_number }}</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Merriweather:ital,wght@0,300;0,400;0,700;1,300;1,400&display=swap" rel="stylesheet">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        siga: {
                            grey: '#9f9f9f',
                            steel: '#768790',
                            leather: '#7e6252',
                            deep: '#6f5245',
                            charcoal: '#3e3e3e',
                        },
                        brand: {
                            50: '#f8f5f3',
                            100: '#ede6e2',
                            200: '#dbcbc3',
                            300: '#c5aba0',
                            400: '#a78a7c',
                            500: '#7e6252',
                            600: '#6f5245',
                            700: '#5a4237',
                            800: '#49352c',
                            900: '#3e3e3e',
                            950: '#251c18',
                        },
                        slate: {
                            50: '#f7f8f9',
                            100: '#edf0f2',
                            200: '#dfe3e5',
                            300: '#c3cbcf',
                            400: '#9f9f9f',
                            500: '#768790',
                            600: '#5f6f77',
                            700: '#4d5b62',
                            800: '#3e3e3e',
                            900: '#2a2b2c',
                            950: '#1c1d1e',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        .font-contract { font-family: 'Merriweather', Georgia, serif; }
        @media print {
            .no-print { display: none !important; }
            body { background: white !important; padding: 0 !important; }
            .contract-paper { border: none !important; box-shadow: none !important; padding: 0 !important; max-width: 100% !important; }
        }
    </style>
</head>
<body class="min-h-screen text-slate-800 antialiased p-4 sm:p-8 flex flex-col items-center">

    <!-- Action Bar (Não impressa) -->
    <div class="max-w-4xl w-full mb-6 flex flex-wrap justify-between items-center gap-3 no-print">
        <a href="{{ route('contracts.show', $contract) }}" 
           class="inline-flex items-center gap-2 text-xs font-semibold text-slate-700 hover:text-slate-900 bg-white px-4 py-2.5 rounded-xl border border-slate-200/80 shadow-xs hover:bg-slate-50 transition-colors">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Voltar ao Contrato
        </a>

        <div class="flex items-center gap-2">
            <button onclick="window.print()" 
                    class="inline-flex items-center gap-2 text-xs font-bold text-slate-700 bg-white hover:bg-slate-50 border border-slate-200/80 px-4 py-2.5 rounded-xl shadow-xs transition-colors">
                <svg class="w-4 h-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                </svg>
                Imprimir
            </button>

            <a href="{{ route('contracts.pdf', $contract) }}" 
               class="inline-flex items-center gap-2 text-xs font-bold text-white bg-brand-600 hover:bg-brand-700 px-4 py-2.5 rounded-xl shadow-sm transition-colors">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                </svg>
                Baixar Contrato em PDF
            </a>
        </div>
    </div>

    <!-- Papel Oficial do Contrato -->
    <div class="max-w-4xl w-full bg-white rounded-2xl border border-slate-200/80 shadow-md p-8 sm:p-14 contract-paper font-contract text-sm text-slate-900 leading-relaxed text-justify">
        
        <!-- Cabeçalho -->
        <div class="text-center border-b-2 border-slate-900 pb-5 mb-8">
            <h1 class="text-xl sm:text-2xl font-bold uppercase tracking-wider text-slate-900 font-sans">
                Instrumento Particular de Contrato de Locação Residencial
            </h1>
            <p class="text-xs uppercase text-slate-600 tracking-wide mt-1 font-sans">
                Regido pela Lei Federal nº 8.245, de 18 de outubro de 1991 (Lei do Inquilinato)
            </p>
        </div>

        <div class="flex justify-end text-xs font-mono text-slate-500 mb-6">
            <span>Contrato nº: <strong>{{ $contract->contract_number }}</strong> | Cód. Imóvel: <strong>{{ $contract->property->code }}</strong></span>
        </div>

        <!-- Preâmbulo: Qualificação das Partes -->
        <div class="mb-6">
            <h2 class="text-sm font-bold uppercase tracking-wide text-slate-800 font-sans mb-3 pb-1 border-b border-slate-200">
                Das Partes Contratantes
            </h2>
            <p class="indent-8 mb-3">
                Pelo presente instrumento particular de contrato de locação para fins estritamente residenciais, têm entre si como justas e contratadas as partes a seguir qualificadas:
            </p>
            <div class="bg-slate-50 p-4 rounded-xl border border-slate-200/70 space-y-3 text-xs mb-3 font-sans">
                <div>
                    <span class="font-bold text-slate-900 uppercase">LOCADOR(A):</span>
                    <strong class="text-slate-900">{{ $contract->property->owner->name }}</strong>, inscrito(a) no CPF/CNPJ sob o nº <span class="font-mono font-semibold">{{ $contract->property->owner->document }}</span>, residente e domiciliado(a) na {{ $contract->property->owner->address ?: 'endereço cadastrado' }}, no município de {{ $contract->property->owner->city ?: $contract->property->city }}/{{ $contract->property->owner->state ?: $contract->property->state }} &ndash; CEP: {{ $contract->property->owner->zip_code ?: $contract->property->zip_code }}, telefone: {{ $contract->property->owner->phone }}, e-mail: {{ $contract->property->owner->email }}.
                </div>
                <div>
                    <span class="font-bold text-slate-900 uppercase">LOCATÁRIO(A):</span>
                    <strong class="text-slate-900">{{ $contract->tenant->name }}</strong>, inscrito(a) no CPF/CNPJ sob o nº <span class="font-mono font-semibold">{{ $contract->tenant->document }}</span>, de profissão {{ $contract->tenant->profession ?: 'não declarada' }}, telefone: {{ $contract->tenant->phone }}, e-mail: {{ $contract->tenant->email }}.
                </div>
                @if($contract->guarantee_type === 'guarantor')
                    <div>
                        <span class="font-bold text-slate-900 uppercase">FIADOR(A):</span>
                        <strong class="text-slate-900">{{ $contract->guarantee_details ?: 'Conforme termo e qualificação de fiador solidário' }}</strong>.
                    </div>
                @endif
            </div>
            <p class="indent-8">
                As partes acima identificadas celebram o presente contrato que se regerá pelas cláusulas seguintes e pelos preceitos da Lei do Inquilinato (Lei nº 8.245/1991):
            </p>
        </div>

        <!-- Cláusula 1: Objeto -->
        <div class="mb-6">
            <h2 class="text-sm font-bold uppercase tracking-wide text-slate-800 font-sans mb-2">
                Cláusula Primeira &ndash; Do Objeto e Descrição do Imóvel
            </h2>
            <p class="indent-8 mb-2">
                O presente contrato tem por objeto a locação exclusivamente residencial do imóvel urbano de propriedade do(a) <strong>LOCADOR(A)</strong>, situado na:
            </p>
            <div class="p-3 bg-slate-50 border-l-4 border-slate-700 text-xs font-sans mb-2">
                <strong>Endereço:</strong> {{ $contract->property->full_address }}<br>
                <strong>Residencial/Condomínio e unidade:</strong> {{ $contract->property->contract_property_name }}<br>
                <strong>Tipo:</strong> {{ $contract->property->type_label }} | <strong>Código:</strong> {{ $contract->property->code }}<br>
                <strong>Composição:</strong> {{ $contract->property->bedrooms }} dormitório(s), {{ $contract->property->bathrooms }} banheiro(s), {{ $contract->property->parking_spaces }} vaga(s) de garagem e área privativa de {{ round($contract->property->area_sqm) }} m².
            </div>
            <p class="indent-8">
                <strong>Parágrafo Primeiro:</strong> O(A) <strong>LOCATÁRIO(A)</strong> declara haver vistoriado o imóvel, recebendo-o no estado em que se encontra, conforme descrito no laudo de vistoria inicial elaborado pela administradora, obrigando-se a mantê-lo e devolvê-lo nas mesmas condições de conservação e limpeza.
            </p>
        </div>

        <!-- Cláusula 2: Destinação -->
        <div class="mb-6">
            <h2 class="text-sm font-bold uppercase tracking-wide text-slate-800 font-sans mb-2">
                Cláusula Segunda &ndash; Da Destinação Exclusiva
            </h2>
            <p class="indent-8">
                O imóvel destina-se <strong>estrita e exclusivamente para residência</strong> do(a) <strong>LOCATÁRIO(A)</strong> e seus familiares. É expressamente vedada a cessão, transferência deste contrato, sublocação total ou parcial, ou empréstimo a terceiros sem autorização prévia por escrito do(a) <strong>LOCADOR(A)</strong>.
            </p>
        </div>

        <!-- Cláusula 3: Prazo -->
        <div class="mb-6">
            <h2 class="text-sm font-bold uppercase tracking-wide text-slate-800 font-sans mb-2">
                Cláusula Terceira &ndash; Do Prazo de Vigência
            </h2>
            <p class="indent-8 mb-2">
                O prazo de vigência desta locação é de <strong>{{ $contract->duration_in_months }} ({{ \App\Services\NumberToWords::numberToWords($contract->duration_in_months) }}) meses</strong>, com início em <strong>{{ $contract->start_date->format('d/m/Y') }}</strong> e encerramento em <strong>{{ $contract->end_date->format('d/m/Y') }}</strong>, ocasião em que o imóvel deverá ser devolvido desocupado e limpo.
            </p>
            <p class="indent-8 mb-2">
                <strong>Parágrafo Primeiro:</strong> A devolução antecipada do imóvel por parte do(a) <strong>LOCATÁRIO(A)</strong> antes do término contratual sujeitá-lo-á ao pagamento de multa rescisória proporcional ao tempo restante do contrato, nos exatos termos do <strong>Artigo 4º da Lei Federal nº 8.245/1991</strong>.
            </p>
            <p class="indent-8">
                <strong>Parágrafo Segundo:</strong> Findo o prazo ajustado sem oposição do(a) <strong>LOCADOR(A)</strong> por mais de 30 dias, prorrogar-se-á a locação por tempo indeterminado, preservadas as demais condições ajustadas.
            </p>
        </div>

        <!-- Cláusula 4: Valor do Aluguel e Encargos -->
        <div class="mb-6">
            <h2 class="text-sm font-bold uppercase tracking-wide text-slate-800 font-sans mb-2">
                Cláusula Quarta &ndash; Do Valor, Encargos e Condições de Pagamento
            </h2>
            <p class="indent-8 mb-2">
                O valor mensal do aluguel é de <strong>R$ {{ number_format($contract->rent_amount, 2, ',', '.') }} ({{ $contract->rent_amount_in_words }})</strong>, a ser pago pontualmente até o dia <strong>{{ $contract->due_day }} de cada mês</strong>.
            </p>
            <p class="indent-8 mb-2">
                <strong>Parágrafo Primeiro &ndash; Dos Encargos:</strong> São de responsabilidade exclusiva do(a) <strong>LOCATÁRIO(A)</strong> o pagamento das despesas condominiais ordinárias (R$ {{ number_format($contract->condo_amount, 2, ',', '.') }}), IPTU proporcional mensal (R$ {{ number_format($contract->iptu_amount, 2, ',', '.') }}), seguro de incêndio e despesas de água, luz e gás.
            </p>
            <p class="indent-8 mb-2">
                <strong>Parágrafo Segundo &ndash; Da Mora:</strong> Em caso de atraso na liquidação, incidirá automaticamente <strong>multa moratória de 10% (dez por cento)</strong> sobre o saldo devedor, juros moratórios de 1% (um por cento) ao mês e atualização monetária pelo IPCA/IBGE calculada pro rata die.
            </p>
            <p class="indent-8">
                <strong>Parágrafo Terceiro &ndash; Do Reajuste Anual:</strong> O aluguel será corrigido anualmente de acordo com a variação acumulada do <strong>IPCA/IBGE</strong> (Índice Nacional de Preços ao Consumidor Amplo).
            </p>
        </div>

        <!-- Cláusula 5: Garantia Locatícia -->
        <div class="mb-6">
            <h2 class="text-sm font-bold uppercase tracking-wide text-slate-800 font-sans mb-2">
                Cláusula Quinta &ndash; Da Garantia Locatícia (Art. 37 da Lei 8.245/91)
            </h2>
            @if($contract->guarantee_type === 'deposit')
                <p class="indent-8 mb-2">
                    Para garantir o adimplemento integral do pactuado, o(a) <strong>LOCATÁRIO(A)</strong> presta <strong>GARANTIA POR CAUÇÃO EM DINHEIRO</strong>, prevista no Artigo 37, inciso I da Lei nº 8.245/1991, depositada em caderneta de poupança vinculada à locação.
                </p>
                <p class="indent-8">
                    <strong>Parágrafo Único:</strong> A caução será restituída ao final da locação, com os devidos rendimentos legais, após a entrega das chaves e vistoria final que ateste a inexistência de danos ou débitos. {{ $contract->guarantee_details ? "Detalhes: {$contract->guarantee_details}" : '' }}
                </p>
            @elseif($contract->guarantee_type === 'insurance')
                <p class="indent-8 mb-2">
                    A garantia contratual é prestada na modalidade de <strong>SEGURO DE FIANÇA LOCATÍCIA</strong> (Artigo 37, inciso III da Lei 8.245/91), cuja apólice deverá permanecer vigente e renovada por todo o período da locação. {{ $contract->guarantee_details ? "Identificação: {$contract->guarantee_details}" : '' }}
                </p>
            @elseif($contract->guarantee_type === 'guarantor')
                <p class="indent-8 mb-2">
                    Intervém como <strong>FIADOR(A)</strong> o responsável qualificado no preâmbulo, respondendo solidariamente por todos os aluguéis e encargos até a efetiva restituição do imóvel, com renúncia aos benefícios dos Artigos 827 e 835 do Código Civil.
                </p>
            @else
                <p class="indent-8 mb-2">
                    A locação é celebrada <strong>SEM GARANTIA</strong>, aplicando-se integralmente a faculdade do <strong>Artigo 42 da Lei 8.245/1991</strong>.
                </p>
            @endif
        </div>

        <!-- Cláusula 6: Vistoria e Benfeitorias -->
        <div class="mb-6">
            <h2 class="text-sm font-bold uppercase tracking-wide text-slate-800 font-sans mb-2">
                Cláusula Sexta &ndash; Da Conservação e Benfeitorias
            </h2>
            <p class="indent-8">
                Nenhuma alteração estrutural, pintura com cores diversas ou benfeitoria poderá ser realizada sem anuência prévia e por escrito do(a) <strong>LOCADOR(A)</strong>. Conforme o Artigo 35 da Lei nº 8.245/1991, as benfeitorias realizadas incorporar-se-ão ao imóvel, não cabendo ao locatário qualquer direito a retenção ou indenização.
            </p>
        </div>

        <!-- Cláusula 7: Infração Contratual -->
        <div class="mb-6">
            <h2 class="text-sm font-bold uppercase tracking-wide text-slate-800 font-sans mb-2">
                Cláusula Sétima &ndash; Da Infração e Multa Contratual
            </h2>
            <p class="indent-8">
                A infração a quaisquer cláusulas deste contrato sujeitará a parte infratora ao pagamento de multa compensatória no valor equivalente a <strong>3 (três) meses de aluguel vigente</strong>, calculada proporcionalmente ao tempo restante do contrato, independentemente da faculdade de rescisão judicial.
            </p>
        </div>

        <!-- Cláusula 8: Foro -->
        <div class="mb-8">
            <h2 class="text-sm font-bold uppercase tracking-wide text-slate-800 font-sans mb-2">
                Cláusula Oitava &ndash; Do Foro de Eleição
            </h2>
            <p class="indent-8">
                As partes elegem o <strong>Foro da Comarca de {{ $contract->property->city }}/{{ $contract->property->state }}</strong> como competente para dirimir quaisquer controvérsias decorrentes deste contrato, com renúncia expressa a qualquer outro (Artigo 58, II da Lei nº 8.245/1991).
            </p>
        </div>

        <p class="indent-8 mb-6">
            E, por estarem assim plenamente de acordo com as cláusulas e condições estipuladas, as partes assinam o presente contrato em 2 (duas) vias de igual teor e forma, na presença de 2 (duas) testemunhas.
        </p>

        <div class="text-right font-sans text-xs font-bold mb-12">
            {{ $contract->property->city }}/{{ $contract->property->state }}, {{ now()->isoFormat('D [de] MMMM [de] YYYY') }}.
        </div>

        <!-- Assinaturas -->
        <div class="mt-12 pt-6 border-t border-slate-300 font-sans text-xs">
            <div class="grid grid-cols-2 gap-12 text-center">
                <div>
                    <div class="border-t border-slate-900 pt-2 font-bold">{{ $contract->property->owner->name }}</div>
                    <div class="text-[11px] text-slate-600">LOCADOR(A)<br>CPF/CNPJ: {{ $contract->property->owner->document }}</div>
                </div>
                <div>
                    <div class="border-t border-slate-900 pt-2 font-bold">{{ $contract->tenant->name }}</div>
                    <div class="text-[11px] text-slate-600">LOCATÁRIO(A)<br>CPF/CNPJ: {{ $contract->tenant->document }}</div>
                </div>
            </div>

            @if($contract->guarantee_type === 'guarantor')
                <div class="max-w-xs mx-auto text-center mt-10">
                    <div class="border-t border-slate-900 pt-2 font-bold">FIADOR(A)</div>
                    <div class="text-[11px] text-slate-600">Garantidor(a) Solidário(a)</div>
                </div>
            @endif

            <div class="grid grid-cols-2 gap-12 text-center mt-12">
                <div>
                    <div class="border-t border-slate-400 pt-2 text-[11px] text-slate-600">
                        1ª Testemunha &bull; Nome:<br>CPF:
                    </div>
                </div>
                <div>
                    <div class="border-t border-slate-400 pt-2 text-[11px] text-slate-600">
                        2ª Testemunha &bull; Nome:<br>CPF:
                    </div>
                </div>
            </div>
        </div>

    </div>

</body>
</html>
