<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recibo de Aluguel - {{ $invoice->invoice_number }}</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Mono:wght@700&display=swap" rel="stylesheet">
    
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
        @media print {
            .no-print { display: none !important; }
            body { padding: 0 !important; background: white !important; }
            .receipt-box { border: 1px solid #e2e8f0 !important; box-shadow: none !important; }
        }
    </style>
</head>
<body class="bg-slate-100 font-sans text-slate-800 p-4 sm:p-8 min-h-screen flex flex-col items-center">

    <!-- Action Bar no-print -->
    <div class="max-w-2xl w-full mb-6 flex justify-between items-center no-print">
        <a href="{{ route('invoices.show', $invoice) }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600 hover:text-slate-900 bg-white px-3.5 py-2 rounded-xl border border-slate-200 shadow-xs">
            &larr; Voltar para Fatura
        </a>

        <button onclick="window.print()" class="inline-flex items-center gap-2 text-xs font-bold text-white bg-slate-900 hover:bg-slate-800 px-4 py-2 rounded-xl shadow-xs transition-colors">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
            </svg>
            Imprimir / Salvar PDF
        </button>
    </div>

    <!-- Receipt Container Paper Sheet -->
    <div class="max-w-2xl w-full bg-white rounded-2xl border border-slate-200/80 shadow-md p-8 sm:p-10 receipt-box">
        
        <!-- Header -->
        <div class="flex justify-between items-start border-b border-slate-200 pb-6 mb-6">
            <div>
                <span class="text-xl font-black tracking-tight text-slate-900 flex items-center gap-1.5">
                    SIGA
                    <span class="text-[10px] uppercase font-bold px-1.5 py-0.5 rounded bg-slate-100 text-slate-700">Administração Imobiliária</span>
                </span>
                <p class="text-xs text-slate-500 mt-1">Sistema Integrado de Gestão de Imóveis</p>
                <p class="text-[11px] text-slate-400">CNPJ: 12.345.678/0001-90 &bull; CRECI: 24.890-J</p>
            </div>

            <div class="text-right">
                <span class="inline-block px-3 py-1 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-200 font-bold text-xs">
                    RECIBO DE ALUGUEL
                </span>
                <p class="text-xs font-mono font-bold text-slate-700 mt-2">Nº {{ $invoice->invoice_number }}</p>
                <p class="text-[11px] text-slate-400">Emissão: {{ now()->format('d/m/Y') }}</p>
            </div>
        </div>

        <!-- Locatário & Locador -->
        <div class="grid grid-cols-2 gap-6 pb-6 mb-6 border-b border-slate-100 text-xs">
            <div>
                <span class="text-slate-400 font-bold uppercase tracking-wider block text-[10px] mb-1">Locatário / Inquilino</span>
                <span class="text-sm font-bold text-slate-900 block">{{ $invoice->rentalContract->tenant->name }}</span>
                <span class="text-slate-600 block">CPF/CNPJ: {{ $invoice->rentalContract->tenant->document }}</span>
                <span class="text-slate-500 block">{{ $invoice->rentalContract->tenant->phone }}</span>
            </div>

            <div>
                <span class="text-slate-400 font-bold uppercase tracking-wider block text-[10px] mb-1">Locador / Proprietário</span>
                <span class="text-sm font-bold text-slate-900 block">{{ $invoice->rentalContract->property->owner->name }}</span>
                <span class="text-slate-600 block">CPF/CNPJ: {{ $invoice->rentalContract->property->owner->document }}</span>
            </div>
        </div>

        <!-- Imóvel -->
        <div class="p-4 bg-slate-50 rounded-xl border border-slate-100 mb-6 text-xs">
            <span class="text-slate-400 font-bold uppercase text-[10px] block mb-1">Imóvel Locado</span>
            <p class="text-sm font-bold text-slate-800">{{ $invoice->rentalContract->property->code }} - {{ $invoice->rentalContract->property->title }}</p>
            <p class="text-slate-600 mt-0.5">{{ $invoice->rentalContract->property->full_address }}</p>
        </div>

        <!-- Discriminação de Valores -->
        <div class="mb-6">
            <span class="text-xs font-bold uppercase tracking-wider text-slate-400 block mb-3">Discriminação das Verbas</span>
            <table class="w-full text-xs text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 text-slate-400 font-semibold uppercase text-[10px]">
                        <th class="py-2">Item / Descrição</th>
                        <th class="py-2 text-center">Mês de Referência</th>
                        <th class="py-2 text-right">Valor (R$)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    <tr>
                        <td class="py-2 font-medium">Aluguel Residencial/Comercial</td>
                        <td class="py-2 text-center">{{ $invoice->formatted_reference_month }}</td>
                        <td class="py-2 text-right font-medium">R$ {{ number_format($invoice->rent_amount, 2, ',', '.') }}</td>
                    </tr>
                    @if($invoice->condo_amount > 0)
                        <tr>
                            <td class="py-2">Cota Condominial Ordinária</td>
                            <td class="py-2 text-center">{{ $invoice->formatted_reference_month }}</td>
                            <td class="py-2 text-right">R$ {{ number_format($invoice->condo_amount, 2, ',', '.') }}</td>
                        </tr>
                    @endif
                    @if($invoice->iptu_amount > 0)
                        <tr>
                            <td class="py-2">Parcela IPTU</td>
                            <td class="py-2 text-center">{{ $invoice->formatted_reference_month }}</td>
                            <td class="py-2 text-right">R$ {{ number_format($invoice->iptu_amount, 2, ',', '.') }}</td>
                        </tr>
                    @endif
                    @if($invoice->late_fee > 0)
                        <tr class="text-rose-600">
                            <td class="py-2">Multa / Juros por Mora</td>
                            <td class="py-2 text-center">-</td>
                            <td class="py-2 text-right font-semibold">+ R$ {{ number_format($invoice->late_fee, 2, ',', '.') }}</td>
                        </tr>
                    @endif
                    @if($invoice->discount > 0)
                        <tr class="text-emerald-600">
                            <td class="py-2">Bonificação / Desconto</td>
                            <td class="py-2 text-center">-</td>
                            <td class="py-2 text-right font-semibold">- R$ {{ number_format($invoice->discount, 2, ',', '.') }}</td>
                        </tr>
                    @endif
                </tbody>
                <tfoot>
                    <tr class="border-t-2 border-slate-800 text-sm font-black text-slate-900">
                        <td class="py-3" colspan="2">TOTAL PAGO E LIQUIDADO:</td>
                        <td class="py-3 text-right text-base text-emerald-700">
                            R$ {{ number_format($invoice->paid_amount ?: $invoice->total_amount, 2, ',', '.') }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <!-- Termo de Quitação -->
        <div class="p-4 bg-slate-50 rounded-xl border border-slate-100 text-xs text-slate-700 leading-relaxed mb-8">
            <p>
                Declaramos ter recebido do locatário <strong>{{ $invoice->rentalContract->tenant->name }}</strong> a importância total supra referida, liquidada em <strong>{{ $invoice->payment_date ? $invoice->payment_date->format('d/m/Y') : now()->format('d/m/Y') }}</strong> via <strong>{{ $invoice->payment_method_label }}</strong>, relativa ao aluguel e encargos da locação do imóvel acima qualificado, dando-lhe por este instrumento plena, rasa e geral quitação tão somente dos valores e competência expressos neste recibo.
            </p>
        </div>

        <!-- Assinatura -->
        <div class="mt-12 pt-6 border-t border-slate-200 text-center text-xs text-slate-500">
            <div class="max-w-xs mx-auto border-t border-slate-400 pt-2 font-semibold text-slate-800">
                SIGA &mdash; Sistema Integrado de Gestão de Imóveis
            </div>
            <p class="text-[11px] text-slate-400 mt-1">Autenticação digital gerada eletronicamente pelo SIGA</p>
        </div>

    </div>

</body>
</html>

