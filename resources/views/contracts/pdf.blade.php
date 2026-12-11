<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Contrato de Locação Residencial - {{ $contract->contract_number }}</title>
    <style>
        @page {
            margin: 2.2cm 2cm 2.2cm 2cm;
            font-family: 'DejaVu Sans', 'Helvetica', 'Arial', sans-serif;
        }
        body {
            font-family: 'DejaVu Sans', 'Helvetica', 'Arial', sans-serif;
            font-size: 11pt;
            line-height: 1.5;
            color: #3e3e3e;
            text-align: justify;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #3e3e3e;
            padding-bottom: 12px;
            margin-bottom: 24px;
        }
        .header h1 {
            font-size: 14pt;
            font-weight: bold;
            margin: 0;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #3e3e3e;
        }
        .header p {
            font-size: 9pt;
            color: #768790;
            margin: 4px 0 0 0;
            text-transform: uppercase;
        }
        .contract-meta {
            margin-bottom: 18px;
            font-size: 9pt;
            color: #768790;
            text-align: right;
            font-family: monospace;
        }
        .clause-title {
            font-size: 11pt;
            font-weight: bold;
            margin-top: 16px;
            margin-bottom: 6px;
            color: #6f5245;
            text-transform: uppercase;
        }
        .paragraph {
            margin-bottom: 10px;
            text-indent: 1.5cm;
        }
        .paragraph-no-indent {
            margin-bottom: 10px;
        }
        .highlight {
            font-weight: bold;
        }
        .signatures {
            margin-top: 35px;
            page-break-inside: avoid;
        }
        .signature-table {
            width: 100%;
            margin-top: 25px;
            border-collapse: collapse;
        }
        .signature-table td {
            width: 50%;
            vertical-align: top;
            text-align: center;
            padding: 20px 15px 5px 15px;
        }
        .signature-line {
            border-top: 1px solid #3e3e3e;
            margin: 0 10px 4px 10px;
            padding-top: 4px;
            font-weight: bold;
            font-size: 9.5pt;
        }
        .signature-role {
            font-size: 8.5pt;
            color: #768790;
        }
        .footer-note {
            font-size: 8pt;
            color: #768790;
            text-align: center;
            margin-top: 30px;
            border-top: 1px dashed #9f9f9f;
            padding-top: 8px;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>Instrumento Particular de Contrato de Locação Residencial</h1>
        <p>Regido pela Lei Federal nº 8.245/1991 (Lei do Inquilinato) e Código Civil Brasileiro</p>
    </div>

    <div class="contract-meta">
        Contrato nº: <strong>{{ $contract->contract_number }}</strong> | Imóvel Código: <strong>{{ $contract->property->code }}</strong>
    </div>

    <!-- PREÂMBULO - IDENTIFICAÇÃO DAS PARTES -->
    <div class="clause-title">Das Partes Contratantes</div>
    
    <div class="paragraph">
        Pelo presente instrumento particular de locação para fins estritamente residenciais, de um lado:
    </div>

    <div class="paragraph-no-indent" style="padding-left: 0.8cm;">
        <strong>LOCADOR(A):</strong> <span class="highlight">{{ $contract->property->owner->name }}</span>, inscrito(a) no CPF/CNPJ sob o nº <span class="highlight">{{ $contract->property->owner->document }}</span>, residente e domiciliado(a) na {{ $contract->property->owner->address ?: 'endereço cadastrado nos registros' }}, no município de {{ $contract->property->owner->city ?: $contract->property->city }}/{{ $contract->property->owner->state ?: $contract->property->state }}, telefone: {{ $contract->property->owner->phone }}, e-mail: {{ $contract->property->owner->email }}; e, de outro lado,
    </div>

    <div class="paragraph-no-indent" style="padding-left: 0.8cm;">
        <strong>LOCATÁRIO(A):</strong> <span class="highlight">{{ $contract->tenant->name }}</span>, inscrito(a) no CPF/CNPJ sob o nº <span class="highlight">{{ $contract->tenant->document }}</span>, de profissão {{ $contract->tenant->profession ?: 'não declarada' }}, telefone: {{ $contract->tenant->phone }}, e-mail: {{ $contract->tenant->email }};
    </div>

    @if($contract->guarantee_type === 'guarantor')
        <div class="paragraph-no-indent" style="padding-left: 0.8cm;">
            <strong>FIADOR(A):</strong> Conforme qualificação e termo constante neste instrumento: <span class="highlight">{{ $contract->guarantee_details ?: 'Fiador idôneo qualificado e solidariamente responsável' }}</span>.
        </div>
    @endif

    <div class="paragraph">
        As partes acima qualificadas têm, entre si, justo e contratado o presente Contrato de Locação Residencial, o qual reger-se-á pelas normas da <strong>Lei Federal nº 8.245, de 18 de outubro de 1991 (Lei do Inquilinato)</strong>, suas alterações posteriores e pelas cláusulas e condições seguintes:
    </div>

    <!-- CLÁUSULA 1 - OBJETO E DESCRIÇÃO DO IMÓVEL -->
    <div class="clause-title">Cláusula 1ª &ndash; Do Objeto e Descrição do Imóvel</div>
    <div class="paragraph">
        O presente contrato tem por objeto a locação exclusivamente residencial do imóvel de propriedade do(a) <strong>LOCADOR(A)</strong>, situado na:
    </div>
    <div class="paragraph-no-indent" style="padding: 6px 12px; background-color: #f7fafc; border-left: 3px solid #cbd5e0; margin: 8px 0.8cm;">
        <strong>Endereço:</strong> {{ $contract->property->full_address }}<br>
        <strong>Residencial/Condomínio e unidade:</strong> {{ $contract->property->contract_property_name }}<br>
        <strong>Tipo:</strong> {{ $contract->property->type_label }} | <strong>Identificação:</strong> {{ $contract->property->code }}<br>
        <strong>Características:</strong> {{ $contract->property->bedrooms }} dormitório(s), {{ $contract->property->bathrooms }} banheiro(s), {{ $contract->property->parking_spaces }} vaga(s) de garagem e área útil aproximada de {{ round($contract->property->area_sqm) }} m².
    </div>
    <div class="paragraph">
        <strong>Parágrafo Primeiro:</strong> O(A) <strong>LOCATÁRIO(A)</strong> declara que vistoriou o imóvel objeto desta locação, recebendo-o no estado em que se encontra, conforme laudo e termo de vistoria de entrada que passa a integrar este instrumento, obrigando-se a devolvê-lo nas mesmas condições de conservação, limpeza e funcionamento.
    </div>

    <!-- CLÁUSULA 2 - DESTINAÇÃO -->
    <div class="clause-title">Cláusula 2ª &ndash; Da Destinação do Imóvel</div>
    <div class="paragraph">
        O imóvel objeto deste contrato destina-se <strong>exclusivamente para fins residenciais</strong> do(a) <strong>LOCATÁRIO(A)</strong> e de seus dependentes familiares, sendo expressamente vedada a alteração da destinação, bem como a sublocação, cessão, transferência ou empréstimo, total ou parcial, a título gratuito ou oneroso, sem o consentimento prévio e por escrito do(a) <strong>LOCADOR(A)</strong>, sob pena de rescisão contratual imediata e aplicação da multa cabível.
    </div>

    <!-- CLÁUSULA 3 - PRAZO DE LOCAÇÃO -->
    <div class="clause-title">Cláusula 3ª &ndash; Do Prazo da Locação</div>
    <div class="paragraph">
        O prazo desta locação é de <strong>{{ $contract->duration_in_months }} ({{ \App\Services\NumberToWords::numberToWords($contract->duration_in_months) }}) meses</strong>, com início em <strong>{{ $contract->start_date->format('d/m/Y') }}</strong> e término previsto para <strong>{{ $contract->end_date->format('d/m/Y') }}</strong>, data em que o(a) <strong>LOCATÁRIO(A)</strong> se obriga a restituir o imóvel inteiramente desocupado e limpo, independentemente de qualquer notificação judicial ou extrajudicial.
    </div>
    <div class="paragraph">
        <strong>Parágrafo Primeiro:</strong> Caso o(a) <strong>LOCATÁRIO(A)</strong> decida desocupar o imóvel antes do término do prazo convencionado, pagará a multa compensatória proporcional ao período restante do contrato, nos termos do <strong>Artigo 4º da Lei Federal nº 8.245/1991</strong>.
    </div>
    <div class="paragraph">
        <strong>Parágrafo Segundo:</strong> Findo o prazo ajustado, se o(a) <strong>LOCATÁRIO(A)</strong> continuar na posse do imóvel por mais de 30 (trinta) dias sem oposição do(a) <strong>LOCADOR(A)</strong>, presumir-se-á prorrogada a locação por prazo indeterminado, mantidas todas as demais cláusulas deste contrato.
    </div>

    <!-- CLÁUSULA 4 - VALOR DO ALUGUEL E ENCARGOS -->
    <div class="clause-title">Cláusula 4ª &ndash; Do Valor do Aluguel, Encargos e Pagamento</div>
    <div class="paragraph">
        O valor mensal do aluguel livremente pactuado entre as partes é de <strong>R$ {{ number_format($contract->rent_amount, 2, ',', '.') }} ({{ $contract->rent_amount_in_words }})</strong>, devendo ser pago impreterivelmente até o dia <strong>{{ $contract->due_day }} ({{ \App\Services\NumberToWords::numberToWords($contract->due_day) }}) de cada mês</strong> subsequente ao vencido.
    </div>
    <div class="paragraph">
        <strong>Parágrafo Primeiro &ndash; Dos Encargos Locatícios:</strong> Além do valor do aluguel, correrão por conta exclusiva do(a) <strong>LOCATÁRIO(A)</strong> as despesas ordinárias de condomínio (atualmente estimadas em R$ {{ number_format($contract->condo_amount, 2, ',', '.') }}), o Imposto Predial e Territorial Urbano &ndash; IPTU (atualmente estimado em R$ {{ number_format($contract->iptu_amount, 2, ',', '.') }}/mês), prêmio de seguro contra incêndio, bem como todas as despesas decorrentes de consumo próprio de energia elétrica, água, gás, esgoto e telecomunicações.
    </div>
    <div class="paragraph">
        <strong>Parágrafo Segundo &ndash; Da Mora:</strong> O não pagamento do aluguel e encargos até a data de vencimento estipulada sujeitará o(a) <strong>LOCATÁRIO(A)</strong> à incidência automática de <strong>multa moratória de 10% (dez por cento)</strong> sobre o valor do débito, <strong>juros de mora de 1% (um por cento) ao mês</strong> calculados pro rata die, e atualização monetária pelo índice oficial (IPCA/IBGE) até a data da efetiva quitação, sem prejuízo de honorários advocatícios em caso de cobrança.
    </div>
    <div class="paragraph">
        <strong>Parágrafo Terceiro &ndash; Do Reajuste:</strong> O valor do aluguel será reajustado anualmente (a cada doze meses), aplicando-se a variação positiva do índice <strong>IPCA (Índice Nacional de Preços ao Consumidor Amplo)</strong> divulgado pelo IBGE, ou na sua falta ou extinção, pelo índice oficial que legalmente o substituir.
    </div>

    <!-- CLÁUSULA 5 - DA GARANTIA LOCATÍCIA -->
    <div class="clause-title">Cláusula 5ª &ndash; Da Garantia Locatícia (Art. 37 da Lei 8.245/91)</div>
    
    @if($contract->guarantee_type === 'deposit')
        <div class="paragraph">
            Como garantia do fiel e exato cumprimento de todas as obrigações assumidas neste contrato, o(a) <strong>LOCATÁRIO(A)</strong> presta <strong>GARANTIA POR CAUÇÃO EM DINHEIRO</strong>, prevista no <strong>Artigo 37, inciso I e Artigo 38, § 2º da Lei Federal nº 8.245/1991</strong>, no valor equivalente acordado, depositado e registrado junto à administração.
        </div>
        <div class="paragraph">
            <strong>Parágrafo Único:</strong> A quantia caucionada será restituída ao(à) <strong>LOCATÁRIO(A)</strong> ao término da locação, devidamente atualizada pelos rendimentos da caderneta de poupança, após a devolução do imóvel com a entrega das chaves e quitação integral de todos os aluguéis, encargos, eventuais reparos e contas de consumo pendentes.
            @if($contract->guarantee_details)
                <br><em>Informações complementares: {{ $contract->guarantee_details }}</em>
            @endif
        </div>
    @elseif($contract->guarantee_type === 'insurance')
        <div class="paragraph">
            A garantia locatícia é constituída mediante <strong>SEGURO DE FIANÇA LOCATÍCIA</strong>, nos termos do <strong>Artigo 37, inciso III da Lei Federal nº 8.245/1991</strong>, contratado junto à companhia seguradora devidamente habilitada.
        </div>
        <div class="paragraph">
            <strong>Parágrafo Único:</strong> O(A) <strong>LOCATÁRIO(A)</strong> se obriga a manter a apólice devidamente vigente durante todo o período da locação, arcando com o custo do respectivo prêmio.
            @if($contract->guarantee_details)
                <br><em>Identificação da apólice/seguradora: {{ $contract->guarantee_details }}</em>
            @endif
        </div>
    @elseif($contract->guarantee_type === 'guarantor')
        <div class="paragraph">
            Como garantia das obrigações assumidas neste contrato, intervém como <strong>FIADOR(A) E PRINCIPAL PAGADOR(A)</strong> a parte identificada neste instrumento, a qual se declara solidariamente responsável por todos os débitos e encargos até a efetiva restituição e desocupação do imóvel, renunciando expressamente aos benefícios dos Artigos 827, 835 e 838 do Código Civil Brasileiro.
            @if($contract->guarantee_details)
                <br><em>Dados e bens do fiador: {{ $contract->guarantee_details }}</em>
            @endif
        </div>
    @else
        <div class="paragraph">
            O presente contrato é celebrado <strong>SEM GARANTIA LOCATÍCIA</strong>, aplicando-se, para todos os efeitos de direito, as disposições especiais contidas no <strong>Artigo 42 da Lei Federal nº 8.245/1991</strong>, facultando-se ao(à) <strong>LOCADOR(A)</strong> exigir o pagamento do aluguel e encargos até o sexto dia útil do mês vincendo.
        </div>
    @endif

    <!-- CLÁUSULA 6 - CONSERVAÇÃO E BENFEITORIAS -->
    <div class="clause-title">Cláusula 6ª &ndash; Da Conservação, Reparos e Benfeitorias</div>
    <div class="paragraph">
        O(A) <strong>LOCATÁRIO(A)</strong> obriga-se a manter o imóvel em perfeito estado de conservação, realizando às suas expensas as manutenções e consertos de danos a que der causa durante a vigência do contrato.
    </div>
    <div class="paragraph">
        <strong>Parágrafo Único:</strong> Nenhuma obra, reforma, modificação ou benfeitoria poderá ser realizada no imóvel sem prévio e expresso consentimento por escrito do(a) <strong>LOCADOR(A)</strong>. As benfeitorias, ainda que úteis ou necessárias, incorporar-se-ão ao imóvel, sem que assista ao(à) <strong>LOCATÁRIO(A)</strong> qualquer direito à retenção ou indenização, nos termos do <strong>Artigo 35 da Lei nº 8.245/1991</strong>.
    </div>

    <!-- CLÁUSULA 7 - ALIENAÇÃO E DIREITO DE PREFERÊNCIA -->
    <div class="clause-title">Cláusula 7ª &ndash; Do Direito de Preferência</div>
    <div class="paragraph">
        Em caso de alienação do imóvel, o(a) <strong>LOCATÁRIO(A)</strong> terá preferência para adquiri-lo em igualdade de condições com terceiros, na forma e prazos previstos nos <strong>Artigos 27 e seguintes da Lei Federal nº 8.245/1991</strong>, devendo manifestar sua aceitação no prazo impreterível de 30 (trinta) dias a contar do recebimento da notificação formal.
    </div>

    <!-- CLÁUSULA 8 - INFRAÇÃO CONTRATUAL E PENALIDADE -->
    <div class="clause-title">Cláusula 8ª &ndash; Da Infração Contratual e Penalidade</div>
    <div class="paragraph">
        A parte que infringir qualquer das cláusulas ou condições deste contrato incorrerá em multa compensatória equivalente a <strong>3 (três) meses de aluguel vigente</strong>, cobrada de forma proporcional ao tempo restante de cumprimento do contrato, na forma do Artigo 4º da Lei do Inquilinato, sem prejuízo da faculdade da parte inocente rescindir a locação e cobrar perdas e danos.
    </div>

    <!-- CLÁUSULA 9 - DO FORO -->
    <div class="clause-title">Cláusula 9ª &ndash; Do Foro de Eleição</div>
    <div class="paragraph">
        Para dirimir quaisquer dúvidas, controvérsias ou litígios oriundos deste contrato de locação, as partes elegem expressamente o <strong>Foro da Comarca de {{ $contract->property->city }}/{{ $contract->property->state }}</strong>, com renúncia irrevogável a qualquer outro, por mais privilegiado que seja, consoante preceitua o <strong>Artigo 58, inciso II, da Lei Federal nº 8.245/1991</strong>.
    </div>

    @if($contract->notes)
        <div class="clause-title">Cláusula 10ª &ndash; Das Disposições Especiais</div>
        <div class="paragraph">
            {{ $contract->notes }}
        </div>
    @endif

    <div class="paragraph" style="margin-top: 20px;">
        E, por estarem assim justos e contratados, assinam o presente instrumento em 2 (duas) vias de igual teor e forma, perante 2 (duas) testemunhas instrumentárias que a tudo presenciaram.
    </div>

    <div class="paragraph-no-indent" style="text-align: right; margin-top: 15px; font-weight: bold;">
        {{ $contract->property->city }}/{{ $contract->property->state }}, {{ now()->isoFormat('D [de] MMMM [de] YYYY') }}.
    </div>

    <!-- ÁREA DE ASSINATURAS -->
    <div class="signatures">
        <table class="signature-table">
            <tr>
                <td>
                    <div class="signature-line">{{ $contract->property->owner->name }}</div>
                    <div class="signature-role">LOCADOR(A)<br>CPF/CNPJ: {{ $contract->property->owner->document }}</div>
                </td>
                <td>
                    <div class="signature-line">{{ $contract->tenant->name }}</div>
                    <div class="signature-role">LOCATÁRIO(A)<br>CPF/CNPJ: {{ $contract->tenant->document }}</div>
                </td>
            </tr>

            @if($contract->guarantee_type === 'guarantor')
                <tr>
                    <td colspan="2" style="padding-top: 35px;">
                        <div class="signature-line" style="width: 60%; margin: 0 auto;">FIADOR(A)</div>
                        <div class="signature-role">Garantidor(a) Solidário(a)</div>
                    </td>
                </tr>
            @endif

            <tr>
                <td style="padding-top: 35px;">
                    <div class="signature-line">1ª Testemunha:</div>
                    <div class="signature-role">Nome:<br>CPF:</div>
                </td>
                <td style="padding-top: 35px;">
                    <div class="signature-line">2ª Testemunha:</div>
                    <div class="signature-role">Nome:<br>CPF:</div>
                </td>
            </tr>
        </table>
    </div>

    <div class="footer-note">
        SIGA &bull; Sistema Integrado de Gestão de Aluguéis &bull; Documento elaborado nos termos da Lei Federal nº 8.245/1991
    </div>

</body>
</html>
