<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth" data-accent="ice">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Netos Leão - Sistema integrado para gestão de imóveis, contratos de locação, inquilinos, faturas e repasses financeiros.">

    <title>{{ config('app.name', 'Netos-Leão') }} | Sistema de Gestão de Alugeis</title>

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN com plugins -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,typography"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        winter: {
                            50: '#f0f7ff',
                            100: '#e0effe',
                            200: '#bae0fd',
                            300: '#7cc8fb',
                            400: '#38abf7',
                            500: '#0e8fe9',
                            600: '#0270c7',
                            700: '#0359a1',
                            800: '#074c85',
                            900: '#0c406e',
                            950: '#082849',
                        }
                    },
                    animation: {
                        'pulse-slow': 'pulse 4s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                        'float-slow': 'float 6s ease-in-out infinite',
                    },
                    keyframes: {
                        float: {
                            '0%, 100%': { transform: 'translateY(0px)' },
                            '50%': { transform: 'translateY(-8px)' },
                        }
                    }
                }
            }
        }
    </script>

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background-color: #080c14;
            color: #e2e8f0;
            overflow-x: hidden;
        }

        /* Ambient Glow & Color Themes */
        html[data-accent="ice"] .ambient-glow-layer {
            background: 
                radial-gradient(circle at 18% 12%, rgba(56, 189, 248, 0.16), transparent 42%),
                radial-gradient(circle at 82% 18%, rgba(99, 102, 241, 0.16), transparent 48%),
                radial-gradient(circle at 50% 55%, rgba(14, 165, 233, 0.08), transparent 55%),
                radial-gradient(circle at 85% 85%, rgba(16, 185, 129, 0.10), transparent 40%),
                radial-gradient(circle at 10% 90%, rgba(99, 102, 241, 0.12), transparent 45%);
        }

        html[data-accent="emerald"] .ambient-glow-layer {
            background: 
                radial-gradient(circle at 18% 12%, rgba(16, 185, 129, 0.18), transparent 42%),
                radial-gradient(circle at 82% 18%, rgba(5, 150, 105, 0.16), transparent 48%),
                radial-gradient(circle at 50% 55%, rgba(52, 211, 153, 0.08), transparent 55%),
                radial-gradient(circle at 85% 85%, rgba(14, 165, 233, 0.10), transparent 40%),
                radial-gradient(circle at 10% 90%, rgba(16, 185, 129, 0.12), transparent 45%);
        }

        html[data-accent="royal"] .ambient-glow-layer {
            background: 
                radial-gradient(circle at 18% 12%, rgba(168, 85, 247, 0.18), transparent 42%),
                radial-gradient(circle at 82% 18%, rgba(99, 102, 241, 0.18), transparent 48%),
                radial-gradient(circle at 50% 55%, rgba(192, 132, 252, 0.08), transparent 55%),
                radial-gradient(circle at 85% 85%, rgba(236, 72, 153, 0.10), transparent 40%),
                radial-gradient(circle at 10% 90%, rgba(139, 92, 246, 0.12), transparent 45%);
        }

        .grid-pattern-overlay {
            background-image: 
                linear-gradient(to right, rgba(255, 255, 255, 0.03) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(255, 255, 255, 0.03) 1px, transparent 1px);
            background-size: 56px 56px;
        }

        /* Glass Cards & Surfaces */
        .glass-panel {
            background: rgba(16, 23, 38, 0.72);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.45), inset 0 1px 0 rgba(255, 255, 255, 0.1);
        }

        .glass-panel-glow {
            background: rgba(16, 23, 38, 0.78);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(56, 189, 248, 0.22);
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.5), 0 0 40px rgba(56, 189, 248, 0.08), inset 0 1px 0 rgba(255, 255, 255, 0.15);
        }

        .glass-card-interactive {
            background: linear-gradient(145deg, rgba(22, 32, 50, 0.7), rgba(12, 17, 28, 0.8));
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.07);
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .glass-card-interactive:hover {
            transform: translateY(-4px);
            border-color: rgba(56, 189, 248, 0.35);
            box-shadow: 0 18px 45px rgba(0, 0, 0, 0.4), 0 0 30px rgba(56, 189, 248, 0.12);
        }

        /* Gradient Text */
        .text-gradient-ice {
            background: linear-gradient(135deg, #ffffff 0%, #bae6fd 50%, #38bdf8 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* Glowing Button */
        .btn-glow {
            position: relative;
            background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
            box-shadow: 0 0 24px rgba(2, 132, 199, 0.45), inset 0 1px 0 rgba(255, 255, 255, 0.3);
            transition: all 0.25s ease;
        }

        .btn-glow:hover {
            transform: translateY(-2px);
            box-shadow: 0 0 36px rgba(14, 165, 233, 0.65), inset 0 1px 0 rgba(255, 255, 255, 0.4);
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #080c14;
        }
        ::-webkit-scrollbar-thumb {
            background: #1e293b;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #334155;
        }
    </style>
</head>
<body class="min-h-screen antialiased bg-[#080c14] text-slate-100 relative selection:bg-cyan-500 selection:text-white">

    <!-- Ambient Glowing Layers -->
    <div class="fixed inset-0 pointer-events-none ambient-glow-layer z-0 transition-all duration-700"></div>
    <div class="fixed inset-0 pointer-events-none grid-pattern-overlay opacity-60 z-0"></div>

    @php
        $dashboardUrl = route('dashboard');
        $propertiesUrl = route('properties.index');
        $contractsUrl = route('contracts.index');
        $tenantsUrl = route('tenants.index');
        $ownersUrl = route('owners.index');
        $invoicesUrl = route('invoices.index');
        $maintenanceUrl = route('maintenance.index');
    @endphp

    <!-- Top Navigation Bar -->
    <header class="relative z-50 w-full px-4 pt-4 sm:px-6 lg:px-8">
        <nav class="max-w-7xl mx-auto flex items-center justify-between rounded-2xl glass-panel px-4 py-3 sm:px-6 sm:py-3.5 transition-all">
            <!-- Brand & Realm Tag -->
            <div class="flex items-center gap-3.5">
                <a href="{{ url('/') }}" class="flex items-center gap-3 group focus:outline-none">
                    <div class="relative flex items-center justify-center w-11 h-11 rounded-xl bg-gradient-to-tr from-cyan-600/30 to-slate-800/80 border border-cyan-500/30 shadow-[0_0_20px_rgba(6,182,212,0.25)] group-hover:border-cyan-400/60 transition-all">
                    <img src="{{ asset('img/netos-leao.svg') }}" alt="netos-leao" class="w-9 h-9 rounded-lg object-contain">
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="text-xl font-extrabold tracking-tight text-white group-hover:text-cyan-300 transition-colors">
                                Netos Leão
                            </span>
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold tracking-wider uppercase bg-cyan-500/10 text-cyan-400 border border-cyan-500/20">
                                0.5
                            </span>
                        </div>
                        <p class="text-[11px] font-medium text-slate-400 hidden sm:block">Sistema de Gestão de Aluguéis</p>
                    </div>
                </a>
            </div>

            <!-- Desktop Navigation Links -->
            <div class="hidden md:flex items-center gap-1.5 lg:gap-2">
                <a href="#recursos" class="px-3.5 py-1.5 rounded-lg text-sm font-medium text-slate-300 hover:text-white hover:bg-white/5 transition-colors">
                    Recursos
                </a>
                <a href="#plataforma" class="px-3.5 py-1.5 rounded-lg text-sm font-medium text-slate-300 hover:text-white hover:bg-white/5 transition-colors">
                    Plataforma
                </a>
                <a href="#simulador" class="px-3.5 py-1.5 rounded-lg text-sm font-medium text-slate-300 hover:text-white hover:bg-white/5 transition-colors">
                    Simulador
                </a>
                <a href="#depoimentos" class="px-3.5 py-1.5 rounded-lg text-sm font-medium text-slate-300 hover:text-white hover:bg-white/5 transition-colors">
                    Depoimentos
                </a>
                <a href="#faq" class="px-3.5 py-1.5 rounded-lg text-sm font-medium text-slate-300 hover:text-white hover:bg-white/5 transition-colors">
                    FAQ
                </a>
            </div>

            <!-- Action CTAs & Ambient Glow Switcher -->
            <div class="flex items-center gap-2.5">
                <!-- Ambient Atmosphere Selector -->
                <div class="hidden lg:flex items-center gap-1 px-2 py-1 rounded-xl bg-slate-900/60 border border-white/10" title="Personalizar ambiente luminoso">
                    <button type="button" onclick="setAccent('ice')" class="w-3.5 h-3.5 rounded-full bg-cyan-400 ring-2 ring-cyan-400/40 focus:outline-none transition-transform hover:scale-125" title="Tema Ice North"></button>
                    <button type="button" onclick="setAccent('emerald')" class="w-3.5 h-3.5 rounded-full bg-emerald-400 hover:scale-125 focus:outline-none transition-transform" title="Tema Emerald Wealth"></button>
                    <button type="button" onclick="setAccent('royal')" class="w-3.5 h-3.5 rounded-full bg-purple-400 hover:scale-125 focus:outline-none transition-transform" title="Tema Royal Indigo"></button>
                </div>

                <!-- Open Quick Tour Modal Trigger -->
                <button type="button" onclick="openTourModal()" class="hidden sm:inline-flex items-center gap-1.5 px-3 py-2 rounded-xl text-xs font-semibold text-slate-300 bg-white/5 hover:bg-white/10 border border-white/10 transition-colors">
                    <svg class="w-4 h-4 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>Módulos</span>
                </button>

                <a href="{{ $dashboardUrl }}" class="inline-flex items-center gap-2 px-4 py-2 sm:px-5 sm:py-2.5 rounded-xl text-xs sm:text-sm font-semibold text-white btn-glow">
                    <span>Acessar Painel</span>
                    <svg class="w-4 h-4 transition-transform group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                    </svg>
                </a>

                <!-- Mobile Hamburger Button -->
                <button type="button" onclick="toggleMobileMenu()" class="md:hidden p-2 rounded-xl text-slate-300 hover:text-white hover:bg-white/5 focus:outline-none">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </nav>

        <!-- Mobile Menu Drawer (Hidden by default) -->
        <div id="mobile-menu" class="hidden md:hidden mt-2 rounded-2xl glass-panel p-4 space-y-2 border border-white/10">
            <a href="#recursos" onclick="toggleMobileMenu()" class="block px-3 py-2 rounded-lg text-sm text-slate-300 hover:text-white hover:bg-white/5">Recursos</a>
            <a href="#plataforma" onclick="toggleMobileMenu()" class="block px-3 py-2 rounded-lg text-sm text-slate-300 hover:text-white hover:bg-white/5">Plataforma</a>
            <a href="#simulador" onclick="toggleMobileMenu()" class="block px-3 py-2 rounded-lg text-sm text-slate-300 hover:text-white hover:bg-white/5">Simulador</a>
            <a href="#depoimentos" onclick="toggleMobileMenu()" class="block px-3 py-2 rounded-lg text-sm text-slate-300 hover:text-white hover:bg-white/5">Depoimentos</a>
            <a href="#faq" onclick="toggleMobileMenu()" class="block px-3 py-2 rounded-lg text-sm text-slate-300 hover:text-white hover:bg-white/5">Perguntas Frequentes</a>
            <div class="pt-2 border-t border-white/5 flex gap-2">
                <button type="button" onclick="openTourModal(); toggleMobileMenu();" class="w-full py-2 text-center text-xs font-semibold rounded-lg bg-white/5 text-slate-200">
                    Ver Módulos
                </button>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="relative z-10">

        <!-- ================= HERO SECTION ================= -->
        <section class="relative pt-12 pb-20 md:pt-20 md:pb-32 overflow-hidden">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                
                <!-- Announcement Tag -->
                <div class="flex justify-center mb-6">
                    <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full glass-panel text-xs font-semibold text-slate-200 border border-cyan-500/25 shadow-[0_0_20px_rgba(56,189,248,0.15)] animate-pulse-slow">
                        <span class="flex h-2 w-2 rounded-full bg-emerald-400 ring-4 ring-emerald-400/20"></span>
                        <span class="text-cyan-300 font-bold tracking-wide uppercase text-[11px]">Sistema SIGA</span>
                        <span class="text-slate-400">•</span>
                        <span class="text-slate-300">A nova referência em tecnologia imobiliária</span>
                    </div>
                </div>

                <!-- Hero Headlines -->
                <div class="text-center max-w-4xl mx-auto">
                    <h1 class="text-4xl sm:text-6xl lg:text-7xl font-extrabold tracking-tight leading-[1.08] text-white">
                        O sistema completo para sua <br class="hidden sm:inline">
                        <span class="text-gradient-ice">gestão imobiliária.</span>
                    </h1>
                    
                    <p class="mt-6 text-lg sm:text-xl text-slate-300 leading-relaxed max-w-2xl mx-auto font-normal">
                        O SIGA reúne em um só lugar a gestão de imóveis, contratos de locação, inquilinos, cobranças, repasses e solicitações de manutenção.
                    </p>

                    <!-- Hero Call to Actions -->
                    <div class="mt-9 flex flex-col sm:flex-row items-center justify-center gap-4">
                        <a href="{{ $dashboardUrl }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-3 px-8 py-4 rounded-xl text-base font-bold text-white btn-glow shadow-xl">
                            <svg class="w-5 h-5 text-cyan-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                            </svg>
                            <span>Abrir Painel do SIGA</span>
                            <span class="px-2 py-0.5 rounded text-[11px] font-extrabold bg-cyan-900/60 text-cyan-200 border border-cyan-400/30">Livre</span>
                        </a>

                        <button type="button" onclick="openTourModal()" class="w-full sm:w-auto inline-flex items-center justify-center gap-2.5 px-7 py-4 rounded-xl text-base font-semibold text-slate-200 glass-panel hover:bg-white/10 hover:text-white border border-white/10 transition-all">
                            <span>Explorar Funcionalidades</span>
                            <svg class="w-4 h-4 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                        </button>
                    </div>

                    <!-- Trust Micro-Badges -->
                    <div class="mt-8 flex flex-wrap items-center justify-center gap-y-2 gap-x-6 text-xs text-slate-400 font-medium">
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            <span>100% Lei do Inquilinato (Nº 8.245)</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            <span>Sem fidelidade ou carência</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            <span>Backup & Criptografia 256-bit</span>
                        </div>
                    </div>
                </div>

                <!-- ================= HERO SIMULATED DASHBOARD PREVIEW ================= -->
                <div class="mt-14 sm:mt-16 max-w-6xl mx-auto">
                    <div class="relative rounded-2xl sm:rounded-3xl glass-panel-glow p-2 sm:p-4 shadow-2xl transition-all">
                        
                        <!-- Top Window Header Bar with Switchable Tabs -->
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 px-3 py-2.5 mb-3 rounded-xl bg-slate-900/70 border border-white/5">
                            <div class="flex items-center gap-2">
                                <div class="w-3 h-3 rounded-full bg-rose-500/80"></div>
                                <div class="w-3 h-3 rounded-full bg-amber-500/80"></div>
                                <div class="w-3 h-3 rounded-full bg-emerald-500/80"></div>
                                <span class="ml-2 text-[11px] font-mono text-slate-400 hidden sm:inline">SIGA / Painel de Controle</span>
                            </div>

                            <!-- Interactive Dashboard Tabs -->
                            <div class="flex items-center gap-1.5 p-1 rounded-lg bg-slate-950/60 border border-white/5 text-xs font-semibold">
                                <button type="button" onclick="switchMockTab('finance')" id="tab-btn-finance" class="px-3 py-1 rounded-md bg-cyan-600 text-white transition-all">
                                    Finanças & PIX
                                </button>
                                <button type="button" onclick="switchMockTab('contracts')" id="tab-btn-contracts" class="px-3 py-1 rounded-md text-slate-400 hover:text-white transition-all">
                                    Contratos
                                </button>
                                <button type="button" onclick="switchMockTab('maintenance')" id="tab-btn-maintenance" class="px-3 py-1 rounded-md text-slate-400 hover:text-white transition-all">
                                    Vistorias
                                </button>
                            </div>

                            <div class="flex items-center gap-3">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-[11px] font-medium bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                                    Servidores Online • 24ms
                                </span>
                                <a href="{{ $dashboardUrl }}" class="text-xs font-semibold text-cyan-400 hover:text-cyan-300">
                                    Expandir &rarr;
                                </a>
                            </div>
                        </div>

                        <!-- TAB VIEW 1: FINANCE (DEFAULT) -->
                        <div id="mock-tab-finance" class="mock-content">
                            <!-- Live Metrics Preview Grid Inside Mockup -->
                            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 p-2">
                                <div class="rounded-xl p-4 bg-slate-900/60 border border-white/5">
                                    <div class="flex items-center justify-between text-xs text-slate-400 font-medium">
                                        <span>Receita do Mês</span>
                                        <span class="text-emerald-400 font-bold bg-emerald-500/10 px-1.5 py-0.5 rounded">+14.8%</span>
                                    </div>
                                    <div class="mt-2 text-xl sm:text-2xl font-extrabold text-white">R$ 284.950</div>
                                    <div class="mt-1 text-[11px] text-slate-500">Repasses 100% em dia</div>
                                </div>

                                <div class="rounded-xl p-4 bg-slate-900/60 border border-white/5">
                                    <div class="flex items-center justify-between text-xs text-slate-400 font-medium">
                                        <span>Ocupação Ativa</span>
                                        <span class="text-cyan-400 font-bold bg-cyan-500/10 px-1.5 py-0.5 rounded">Alta</span>
                                    </div>
                                    <div class="mt-2 text-xl sm:text-2xl font-extrabold text-cyan-300">98.4%</div>
                                    <div class="mt-1 text-[11px] text-slate-500">126 de 128 imóveis locados</div>
                                </div>

                                <div class="rounded-xl p-4 bg-slate-900/60 border border-white/5">
                                    <div class="flex items-center justify-between text-xs text-slate-400 font-medium">
                                        <span>Inadimplência</span>
                                        <span class="text-emerald-400 font-bold bg-emerald-500/10 px-1.5 py-0.5 rounded">Mínima</span>
                                    </div>
                                    <div class="mt-2 text-xl sm:text-2xl font-extrabold text-white">0.8%</div>
                                    <div class="mt-1 text-[11px] text-slate-500">Régua de cobrança via PIX</div>
                                </div>

                                <div class="rounded-xl p-4 bg-slate-900/60 border border-white/5">
                                    <div class="flex items-center justify-between text-xs text-slate-400 font-medium">
                                        <span>Contratos Ativos</span>
                                        <span class="text-indigo-400 font-bold bg-indigo-500/10 px-1.5 py-0.5 rounded">100% OK</span>
                                    </div>
                                    <div class="mt-2 text-xl sm:text-2xl font-extrabold text-indigo-200">114 vigentes</div>
                                    <div class="mt-1 text-[11px] text-slate-500">Reajustes pelo IPCA/IGPM</div>
                                </div>
                            </div>

                            <!-- Mockup Body Split -->
                            <div class="mt-3 grid grid-cols-1 lg:grid-cols-3 gap-3 sm:gap-4 p-2">
                                <div class="lg:col-span-2 rounded-xl p-4 sm:p-5 bg-slate-900/60 border border-white/5">
                                    <div class="flex items-center justify-between mb-4">
                                        <div>
                                            <h4 class="text-sm font-bold text-white">Fluxo de Caixa & Projeção de Locações</h4>
                                            <p class="text-xs text-slate-400">Desempenho consolidado do portfólio</p>
                                        </div>
                                        <div class="flex items-center gap-2 text-xs">
                                            <span class="px-2 py-1 rounded bg-cyan-500/20 text-cyan-300 font-medium">Mensal</span>
                                            <span class="px-2 py-1 rounded bg-slate-800 text-slate-400 font-medium hidden sm:inline">Anual</span>
                                        </div>
                                    </div>

                                    <div class="relative h-44 sm:h-52 w-full flex items-end pt-4">
                                        <svg class="w-full h-full overflow-visible" viewBox="0 0 500 160" preserveAspectRatio="none">
                                            <defs>
                                                <linearGradient id="chartGrad" x1="0%" y1="0%" x2="0%" y2="100%">
                                                    <stop offset="0%" stop-color="#0284c7" stop-opacity="0.45"/>
                                                    <stop offset="100%" stop-color="#0284c7" stop-opacity="0.0"/>
                                                </linearGradient>
                                            </defs>
                                            <path d="M 0,140 Q 60,110 125,90 T 250,75 T 375,35 T 500,20 L 500,160 L 0,160 Z" fill="url(#chartGrad)"/>
                                            <path d="M 0,140 Q 60,110 125,90 T 250,75 T 375,35 T 500,20" fill="none" stroke="#38bdf8" stroke-width="3" stroke-linecap="round"/>
                                            <circle cx="125" cy="90" r="4" fill="#38bdf8" stroke="#080c14" stroke-width="2"/>
                                            <circle cx="250" cy="75" r="4" fill="#38bdf8" stroke="#080c14" stroke-width="2"/>
                                            <circle cx="375" cy="35" r="4" fill="#38bdf8" stroke="#080c14" stroke-width="2"/>
                                            <circle cx="500" cy="20" r="5" fill="#ffffff" stroke="#0284c7" stroke-width="3"/>
                                        </svg>
                                    </div>

                                    <div class="mt-3 flex items-center justify-between text-[11px] text-slate-500 font-mono">
                                        <span>Jan</span>
                                        <span>Fev</span>
                                        <span>Mar</span>
                                        <span>Abr</span>
                                        <span>Mai</span>
                                        <span>Jun</span>
                                        <span>Jul</span>
                                        <span class="text-cyan-400 font-bold">Hoje (+24%)</span>
                                    </div>
                                </div>

                                <div class="rounded-xl p-4 sm:p-5 bg-slate-900/60 border border-white/5 flex flex-col justify-between">
                                    <div>
                                        <div class="flex items-center justify-between mb-3">
                                            <h4 class="text-sm font-bold text-white">Eventos em Tempo Real</h4>
                                            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span>
                                        </div>

                                        <div class="space-y-3">
                                            <div class="flex items-start gap-3 p-2 rounded-lg bg-slate-800/40 border border-white/5 text-xs">
                                                <div class="w-7 h-7 rounded-lg bg-emerald-500/20 text-emerald-400 flex items-center justify-center shrink-0">
                                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                    </svg>
                                                </div>
                                                <div>
                                                    <p class="font-semibold text-white">Aluguel recebido via PIX</p>
                                                    <p class="text-slate-400 text-[11px]">Apto 1402 Jardins • R$ 4.850</p>
                                                </div>
                                            </div>

                                            <div class="flex items-start gap-3 p-2 rounded-lg bg-slate-800/40 border border-white/5 text-xs">
                                                <div class="w-7 h-7 rounded-lg bg-cyan-500/20 text-cyan-400 flex items-center justify-center shrink-0">
                                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                                    </svg>
                                                </div>
                                                <div>
                                                    <p class="font-semibold text-white">Contrato assinado</p>
                                                    <p class="text-slate-400 text-[11px]">Cobertura Stark • 30 meses</p>
                                                </div>
                                            </div>

                                            <div class="flex items-start gap-3 p-2 rounded-lg bg-slate-800/40 border border-white/5 text-xs">
                                                <div class="w-7 h-7 rounded-lg bg-amber-500/20 text-amber-400 flex items-center justify-center shrink-0">
                                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                    </svg>
                                                </div>
                                                <div>
                                                    <p class="font-semibold text-white">Vistoria finalizada</p>
                                                    <p class="text-slate-400 text-[11px]">Laudo com 28 fotos aprovado</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mt-4 pt-3 border-t border-white/5">
                                        <a href="{{ $dashboardUrl }}" class="flex items-center justify-between text-xs font-semibold text-cyan-400 hover:text-cyan-300">
                                            <span>Acessar visão geral</span>
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                            </svg>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- TAB VIEW 2: CONTRACTS (INTERACTIVE) -->
                        <div id="mock-tab-contracts" class="mock-content hidden p-3">
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-3 mb-4">
                                <div class="p-4 rounded-xl bg-slate-900/60 border border-white/5">
                                    <div class="text-xs text-slate-400 font-medium">Contratos Vigentes</div>
                                    <div class="text-2xl font-extrabold text-white mt-1">118 Contratos</div>
                                    <div class="text-[11px] text-emerald-400 mt-1">✓ Todos com assinatura eletrônica</div>
                                </div>
                                <div class="p-4 rounded-xl bg-slate-900/60 border border-white/5">
                                    <div class="text-xs text-slate-400 font-medium">Renovações Próximas</div>
                                    <div class="text-2xl font-extrabold text-amber-300 mt-1">6 neste trimestre</div>
                                    <div class="text-[11px] text-slate-400 mt-1">Notificações enviadas aos locatários</div>
                                </div>
                                <div class="p-4 rounded-xl bg-slate-900/60 border border-white/5">
                                    <div class="text-xs text-slate-400 font-medium">Reajuste Médio (IPCA)</div>
                                    <div class="text-2xl font-extrabold text-cyan-300 mt-1">+4.2% a.a.</div>
                                    <div class="text-[11px] text-slate-400 mt-1">Indexação automática garantida</div>
                                </div>
                            </div>

                            <div class="rounded-xl bg-slate-900/70 border border-white/5 overflow-x-auto">
                                <table class="w-full text-left text-xs text-slate-300">
                                    <thead class="bg-slate-800/50 text-[11px] uppercase font-bold text-slate-400 border-b border-white/5">
                                        <tr>
                                            <th class="p-3">Imóvel / Endereço</th>
                                            <th class="p-3">Locatário</th>
                                            <th class="p-3">Valor Mensal</th>
                                            <th class="p-3">Vigência</th>
                                            <th class="p-3 text-right">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-white/5">
                                        <tr>
                                            <td class="p-3 font-semibold text-white">Cobertura Stark #1801</td>
                                            <td class="p-3">Carlos Eduardo Rocha</td>
                                            <td class="p-3 text-cyan-300 font-bold">R$ 8.500,00</td>
                                            <td class="p-3">30 Meses</td>
                                            <td class="p-3 text-right"><span class="px-2 py-0.5 rounded-full bg-emerald-500/10 text-emerald-400 font-semibold border border-emerald-500/20">Ativo</span></td>
                                        </tr>
                                        <tr>
                                            <td class="p-3 font-semibold text-white">Apto Jardins #402</td>
                                            <td class="p-3">Juliana Mendes Dias</td>
                                            <td class="p-3 text-cyan-300 font-bold">R$ 4.850,00</td>
                                            <td class="p-3">24 Meses</td>
                                            <td class="p-3 text-right"><span class="px-2 py-0.5 rounded-full bg-emerald-500/10 text-emerald-400 font-semibold border border-emerald-500/20">Ativo</span></td>
                                        </tr>
                                        <tr>
                                            <td class="p-3 font-semibold text-white">Studio Vila Madalena #12</td>
                                            <td class="p-3">Lucas Albuquerque</td>
                                            <td class="p-3 text-cyan-300 font-bold">R$ 3.200,00</td>
                                            <td class="p-3">12 Meses</td>
                                            <td class="p-3 text-right"><span class="px-2 py-0.5 rounded-full bg-cyan-500/10 text-cyan-400 font-semibold border border-cyan-500/20">Em Renovação</span></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- TAB VIEW 3: MAINTENANCE (INTERACTIVE) -->
                        <div id="mock-tab-maintenance" class="mock-content hidden p-3">
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-3 mb-4">
                                <div class="p-4 rounded-xl bg-slate-900/60 border border-white/5">
                                    <div class="text-xs text-slate-400 font-medium">Chamados Abertos</div>
                                    <div class="text-2xl font-extrabold text-amber-400 mt-1">4 em andamento</div>
                                    <div class="text-[11px] text-slate-400 mt-1">Tempo médio de resposta: 3.5h</div>
                                </div>
                                <div class="p-4 rounded-xl bg-slate-900/60 border border-white/5">
                                    <div class="text-xs text-slate-400 font-medium">Vistorias Concluídas</div>
                                    <div class="text-2xl font-extrabold text-emerald-400 mt-1">100% fotográficas</div>
                                    <div class="text-[11px] text-slate-400 mt-1">Laudos digitais assinados</div>
                                </div>
                                <div class="p-4 rounded-xl bg-slate-900/60 border border-white/5">
                                    <div class="text-xs text-slate-400 font-medium">Satisfação dos Inquilinos</div>
                                    <div class="text-2xl font-extrabold text-cyan-300 mt-1">4.9 / 5.0</div>
                                    <div class="text-[11px] text-slate-400 mt-1">Resolução com prestadores qualificados</div>
                                </div>
                            </div>

                            <div class="space-y-2.5">
                                <div class="p-3 rounded-xl bg-slate-900/60 border border-white/5 flex items-center justify-between text-xs">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-lg bg-amber-500/10 text-amber-400 flex items-center justify-center font-bold">
                                            OS
                                        </div>
                                        <div>
                                            <p class="font-bold text-white">Substituição de disjuntor elétrico • Cobertura 1801</p>
                                            <p class="text-slate-400 text-[11px]">Orçamento aprovado pelo proprietário • Técnico em trânsito</p>
                                        </div>
                                    </div>
                                    <span class="px-2.5 py-1 rounded-md bg-amber-500/10 text-amber-300 font-semibold">Em execução</span>
                                </div>

                                <div class="p-3 rounded-xl bg-slate-900/60 border border-white/5 flex items-center justify-between text-xs">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-lg bg-emerald-500/10 text-emerald-400 flex items-center justify-center font-bold">
                                            VT
                                        </div>
                                        <div>
                                            <p class="font-bold text-white">Vistoria de entrada com 32 fotos • Apto 1402</p>
                                            <p class="text-slate-400 text-[11px]">Termo assinado por locador e locatário com geolocalização</p>
                                        </div>
                                    </div>
                                    <span class="px-2.5 py-1 rounded-md bg-emerald-500/10 text-emerald-300 font-semibold">Concluído</span>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </section>

        <!-- ================= STATS COUNTER BAR ================= -->
        <section class="relative z-10 py-10 border-y border-white/5 bg-slate-950/60 backdrop-blur-md">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
                    <div>
                        <div class="text-3xl sm:text-4xl font-extrabold text-white tracking-tight">R$ 150M+</div>
                        <div class="mt-1 text-xs sm:text-sm font-medium text-slate-400">Patrimônio Gerenciado</div>
                    </div>
                    <div>
                        <div class="text-3xl sm:text-4xl font-extrabold text-cyan-400 tracking-tight">99.4%</div>
                        <div class="mt-1 text-xs sm:text-sm font-medium text-slate-400">Pontualidade nos Repasses</div>
                    </div>
                    <div>
                        <div class="text-3xl sm:text-4xl font-extrabold text-white tracking-tight">&lt; 15 min</div>
                        <div class="mt-1 text-xs sm:text-sm font-medium text-slate-400">Emissão de Contrato Completo</div>
                    </div>
                    <div>
                        <div class="text-3xl sm:text-4xl font-extrabold text-indigo-400 tracking-tight">+18.000</div>
                        <div class="mt-1 text-xs sm:text-sm font-medium text-slate-400">Vistorias Digitais com Fotos</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ================= CORE FEATURES BENTO GRID ================= -->
        <section id="recursos" class="py-24 sm:py-32 relative">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                
                <div class="text-center max-w-3xl mx-auto mb-16 sm:mb-20">
                    <p class="text-xs font-bold uppercase tracking-widest text-cyan-400 mb-2">Engenharia Imobiliária</p>
                    <h2 class="text-3xl sm:text-5xl font-extrabold tracking-tight text-white">
                        Tudo o que sua operação precisa para gerenciar com excelência.
                    </h2>
                    <p class="mt-4 text-slate-400 text-base sm:text-lg">
                        Projetado para eliminar gargalos manuais, proteger o patrimônio dos proprietários e oferecer total transparência para inquilinos.
                    </p>
                </div>

                <!-- Bento Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
                    
                    <!-- Card 1: Contratos Inteligentes -->
                    <div class="glass-card-interactive rounded-2xl p-7 flex flex-col justify-between">
                        <div>
                            <div class="w-12 h-12 rounded-xl bg-cyan-500/10 border border-cyan-500/20 text-cyan-400 flex items-center justify-center mb-6 shadow-inner">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                            </div>
                            <h3 class="text-xl font-bold text-white mb-2">Contratos com Validade Jurídica</h3>
                            <p class="text-sm text-slate-400 leading-relaxed">
                                Geração instantânea de minutas de locação em conformidade estrita com a Lei 8.245/91. Assinatura eletrônica e reajustes automáticos via IGP-M ou IPCA sem intervenção manual.
                            </p>
                        </div>
                        <div class="mt-6 pt-4 border-t border-white/5 flex items-center justify-between text-xs text-cyan-400 font-semibold">
                            <a href="{{ $contractsUrl }}" class="hover:underline flex items-center gap-1">
                                Ver módulo de contratos &rarr;
                            </a>
                        </div>
                    </div>

                    <!-- Card 2: Faturamento & Repasse -->
                    <div class="glass-card-interactive rounded-2xl p-7 flex flex-col justify-between">
                        <div>
                            <div class="w-12 h-12 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 flex items-center justify-center mb-6 shadow-inner">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                            </div>
                            <h3 class="text-xl font-bold text-white mb-2">Cobrança & Repasse Automatizado</h3>
                            <p class="text-sm text-slate-400 leading-relaxed">
                                Emissão de faturas com PIX copia-e-cola e boleto bancário. Baixa automática em segundos e conciliação bancária direta para a conta do locador com retenção de taxa de administração.
                            </p>
                        </div>
                        <div class="mt-6 pt-4 border-t border-white/5 flex items-center justify-between text-xs text-emerald-400 font-semibold">
                            <a href="{{ $invoicesUrl }}" class="hover:underline flex items-center gap-1">
                                Ver módulo financeiro &rarr;
                            </a>
                        </div>
                    </div>

                    <!-- Card 3: Portfólio de Imóveis -->
                    <div class="glass-card-interactive rounded-2xl p-7 flex flex-col justify-between">
                        <div>
                            <div class="w-12 h-12 rounded-xl bg-indigo-500/10 border border-indigo-500/20 text-indigo-400 flex items-center justify-center mb-6 shadow-inner">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                </svg>
                            </div>
                            <h3 class="text-xl font-bold text-white mb-2">Controle Unificado de Imóveis</h3>
                            <p class="text-sm text-slate-400 leading-relaxed">
                                Cadastro completo de unidades residenciais, comerciais e condomínios com endereço, IPTU, taxas de condomínio, galeria de imagens e controle de vacância em tempo real.
                            </p>
                        </div>
                        <div class="mt-6 pt-4 border-t border-white/5 flex items-center justify-between text-xs text-indigo-400 font-semibold">
                            <a href="{{ $propertiesUrl }}" class="hover:underline flex items-center gap-1">
                                Ver módulo de imóveis &rarr;
                            </a>
                        </div>
                    </div>

                    <!-- Card 4: Vistorias & Manutenção -->
                    <div class="glass-card-interactive rounded-2xl p-7 flex flex-col justify-between">
                        <div>
                            <div class="w-12 h-12 rounded-xl bg-amber-500/10 border border-amber-500/20 text-amber-400 flex items-center justify-center mb-6 shadow-inner">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                            </div>
                            <h3 class="text-xl font-bold text-white mb-2">Manutenções & Chamados Ágeis</h3>
                            <p class="text-sm text-slate-400 leading-relaxed">
                                Solicitações de reparo com fotos e descrição detalhada. Fluxo de aprovação de orçamentos pelo locador e acompanhamento do técnico do início até a conclusão do serviço.
                            </p>
                        </div>
                        <div class="mt-6 pt-4 border-t border-white/5 flex items-center justify-between text-xs text-amber-400 font-semibold">
                            <a href="{{ $maintenanceUrl }}" class="hover:underline flex items-center gap-1">
                                Ver ordens de serviço &rarr;
                            </a>
                        </div>
                    </div>

                    <!-- Card 5: Inquilinos & Proprietários -->
                    <div class="glass-card-interactive rounded-2xl p-7 flex flex-col justify-between">
                        <div>
                            <div class="w-12 h-12 rounded-xl bg-purple-500/10 border border-purple-500/20 text-purple-400 flex items-center justify-center mb-6 shadow-inner">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                            </div>
                            <h3 class="text-xl font-bold text-white mb-2">Gestão de Locatários & Locadores</h3>
                            <p class="text-sm text-slate-400 leading-relaxed">
                                Histórico consolidado de pagamentos, documentos anexados, contatos de emergência e canal direto para comunicação transparente e sem ruídos entre todas as partes envolvidas.
                            </p>
                        </div>
                        <div class="mt-6 pt-4 border-t border-white/5 flex items-center justify-between text-xs text-purple-400 font-semibold">
                            <a href="{{ $tenantsUrl }}" class="hover:underline flex items-center gap-1">
                                Acessar lista de inquilinos &rarr;
                            </a>
                        </div>
                    </div>

                    <!-- Card 6: DRE & Inteligência Fiscal -->
                    <div class="glass-card-interactive rounded-2xl p-7 flex flex-col justify-between">
                        <div>
                            <div class="w-12 h-12 rounded-xl bg-sky-500/10 border border-sky-500/20 text-sky-400 flex items-center justify-center mb-6 shadow-inner">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                </svg>
                            </div>
                            <h3 class="text-xl font-bold text-white mb-2">Relatórios Financeiros & DRE</h3>
                            <p class="text-sm text-slate-400 leading-relaxed">
                                Demonstrativos de receitas e despesas por unidade, informe de rendimentos anual pronto para o Imposto de Renda e exportação simplificada de relatórios em PDF com 1 clique.
                            </p>
                        </div>
                        <div class="mt-6 pt-4 border-t border-white/5 flex items-center justify-between text-xs text-sky-400 font-semibold">
                            <a href="{{ $dashboardUrl }}" class="hover:underline flex items-center gap-1">
                                Ver relatórios no painel &rarr;
                            </a>
                        </div>
                    </div>

                </div>

            </div>
        </section>

        <!-- ================= INTERACTIVE SIMULATOR ================= -->
        <section id="simulador" class="py-20 bg-slate-950/70 border-y border-white/5 relative">
            <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-2xl mx-auto mb-12">
                    <span class="text-xs font-bold uppercase tracking-wider text-cyan-400">Simulador de Eficiência</span>
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-white mt-2">
                        Como o SIGA ajuda na gestão dos seus imóveis?
                    </h2>
                    <p class="text-slate-400 text-sm mt-3">
                        Selecione a quantidade média de imóveis que você administra e veja o impacto operacional imediato.
                    </p>
                </div>

                <div class="glass-panel rounded-3xl p-6 sm:p-10">
                    <!-- Selector Pills -->
                    <div class="flex flex-wrap items-center justify-center gap-2.5 sm:gap-4 mb-8">
                        <button type="button" onclick="updateSimulator(15, 28, 65, 3200)" class="sim-btn px-5 py-2.5 rounded-xl text-sm font-bold border transition-all bg-cyan-600 text-white border-cyan-400 shadow-[0_0_15px_rgba(6,182,212,0.4)]" data-val="15">
                            Até 15 Imóveis
                        </button>
                        <button type="button" onclick="updateSimulator(45, 54, 75, 7800)" class="sim-btn px-5 py-2.5 rounded-xl text-sm font-bold border transition-all bg-slate-800/80 text-slate-300 border-white/10 hover:border-cyan-400/50" data-val="45">
                            15 a 50 Imóveis
                        </button>
                        <button type="button" onclick="updateSimulator(120, 110, 85, 18500)" class="sim-btn px-5 py-2.5 rounded-xl text-sm font-bold border transition-all bg-slate-800/80 text-slate-300 border-white/10 hover:border-cyan-400/50" data-val="120">
                            50 a 150 Imóveis
                        </button>
                        <button type="button" onclick="updateSimulator(300, 240, 92, 42000)" class="sim-btn px-5 py-2.5 rounded-xl text-sm font-bold border transition-all bg-slate-800/80 text-slate-300 border-white/10 hover:border-cyan-400/50" data-val="300">
                            150+ Imóveis
                        </button>
                    </div>

                    <!-- Metrics Output Display -->
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 text-center">
                        <div class="p-5 rounded-2xl bg-slate-900/80 border border-white/5">
                            <div class="text-xs font-semibold text-slate-400 uppercase tracking-wide">Horas Salvas / Mês</div>
                            <div id="sim-hours" class="text-4xl font-extrabold text-white mt-2">28h</div>
                            <div class="text-[12px] text-cyan-400 mt-1">Automatização de rotinas</div>
                        </div>

                        <div class="p-5 rounded-2xl bg-slate-900/80 border border-white/5">
                            <div class="text-xs font-semibold text-slate-400 uppercase tracking-wide">Queda na Inadimplência</div>
                            <div id="sim-default" class="text-4xl font-extrabold text-emerald-400 mt-2">-65%</div>
                            <div class="text-[12px] text-emerald-300 mt-1">Cobrança e lembretes PIX</div>
                        </div>

                        <div class="p-5 rounded-2xl bg-slate-900/80 border border-white/5">
                            <div class="text-xs font-semibold text-slate-400 uppercase tracking-wide">Economia Estimada / Mês</div>
                            <div id="sim-savings" class="text-4xl font-extrabold text-cyan-300 mt-2">R$ 3.200</div>
                            <div class="text-[12px] text-slate-400 mt-1">Redução de retrabalho e papel</div>
                        </div>
                    </div>

                    <div class="mt-8 text-center">
                        <a href="{{ $dashboardUrl }}" class="inline-flex items-center gap-2 text-sm font-bold text-cyan-300 hover:text-white transition-colors">
                            <span>Comece a economizar agora mesmo no painel</span>
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- ================= WORKFLOW / COMO FUNCIONA ================= -->
        <section id="plataforma" class="py-24 sm:py-32 relative">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                
                <div class="text-center max-w-3xl mx-auto mb-16">
                    <span class="text-xs font-bold uppercase tracking-widest text-cyan-400">Fluxo Intuitivo</span>
                    <h2 class="text-3xl sm:text-5xl font-extrabold text-white mt-2">
                        Simplicidade em cada etapa da locação.
                    </h2>
                    <p class="mt-4 text-slate-400 text-base sm:text-lg">
                        Do cadastro de imóveis ao acompanhamento de contratos e faturas, o SIGA organiza as principais rotinas da gestão imobiliária.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 relative">
                    <!-- Step 1 -->
                    <div class="glass-card-interactive rounded-2xl p-6 relative">
                        <div class="text-4xl font-extrabold text-cyan-500/30 mb-4 font-mono">01</div>
                        <h4 class="text-lg font-bold text-white mb-2">Cadastre as Unidades</h4>
                        <p class="text-xs sm:text-sm text-slate-400 leading-relaxed">
                            Insira endereço, tipologia, valor sugerido de aluguel e vincule ao proprietário com poucos cliques.
                        </p>
                    </div>

                    <!-- Step 2 -->
                    <div class="glass-card-interactive rounded-2xl p-6 relative">
                        <div class="text-4xl font-extrabold text-cyan-500/30 mb-4 font-mono">02</div>
                        <h4 class="text-lg font-bold text-white mb-2">Gere o Contrato</h4>
                        <p class="text-xs sm:text-sm text-slate-400 leading-relaxed">
                            Defina prazos, garantias locatícias, índice de reajuste e gere o documento pronto para assinatura.
                        </p>
                    </div>

                    <!-- Step 3 -->
                    <div class="glass-card-interactive rounded-2xl p-6 relative">
                        <div class="text-4xl font-extrabold text-cyan-500/30 mb-4 font-mono">03</div>
                        <h4 class="text-lg font-bold text-white mb-2">Automatize Faturas</h4>
                        <p class="text-xs sm:text-sm text-slate-400 leading-relaxed">
                            Faturas com chave PIX e boleto emitidas mensalmente com conciliação automática e recibos digitais.
                        </p>
                    </div>

                    <!-- Step 4 -->
                    <div class="glass-card-interactive rounded-2xl p-6 relative">
                        <div class="text-4xl font-extrabold text-cyan-500/30 mb-4 font-mono">04</div>
                        <h4 class="text-lg font-bold text-white mb-2">Acompanhe Tudo</h4>
                        <p class="text-xs sm:text-sm text-slate-400 leading-relaxed">
                            Tenha visão geral de faturamento, vistorias e manutenções abertas através do painel central.
                        </p>
                    </div>
                </div>

            </div>
        </section>

        <!-- ================= TESTIMONIALS ================= -->
        <section id="depoimentos" class="py-20 border-t border-white/5 bg-slate-950/40 relative">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                
                <div class="text-center max-w-2xl mx-auto mb-14">
                    <span class="text-xs font-bold uppercase tracking-wider text-cyan-400">Credibilidade Comprovada</span>
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-white mt-2">
                        O que dizem os gestores de patrimônio
                    </h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- Testimonial 1 -->
                    <div class="glass-panel rounded-2xl p-6 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center gap-1 text-amber-400 mb-4">
                                ★★★★★
                            </div>
                            <p class="text-slate-300 text-sm leading-relaxed italic">
                                "Gerencio 42 apartamentos de locação e antes perdia dias com conferência de depósitos e recibos. O SIGA reduziu meu tempo operacional para menos de uma hora por semana."
                            </p>
                        </div>
                        <div class="mt-6 flex items-center gap-3 pt-4 border-t border-white/5">
                            <div class="w-10 h-10 rounded-full bg-cyan-600/30 border border-cyan-400/40 flex items-center justify-center font-bold text-cyan-200 text-sm">
                                AC
                            </div>
                            <div>
                                <div class="text-sm font-bold text-white">Alexandre Caldas</div>
                                <div class="text-xs text-slate-400">Diretor de Patrimônio • São Paulo</div>
                            </div>
                        </div>
                    </div>

                    <!-- Testimonial 2 -->
                    <div class="glass-panel rounded-2xl p-6 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center gap-1 text-amber-400 mb-4">
                                ★★★★★
                            </div>
                            <p class="text-slate-300 text-sm leading-relaxed italic">
                                "A clareza dos contratos e a precisão do módulo financeiro com baixa por PIX trouxeram uma segurança inestimável para os nossos proprietários. Plataforma moderna e impecável."
                            </p>
                        </div>
                        <div class="mt-6 flex items-center gap-3 pt-4 border-t border-white/5">
                            <div class="w-10 h-10 rounded-full bg-indigo-600/30 border border-indigo-400/40 flex items-center justify-center font-bold text-indigo-200 text-sm">
                                BF
                            </div>
                            <div>
                                <div class="text-sm font-bold text-white">Beatriz Fontenele</div>
                                <div class="text-xs text-slate-400">Gestora Imobiliária • Curitiba</div>
                            </div>
                        </div>
                    </div>

                    <!-- Testimonial 3 -->
                    <div class="glass-panel rounded-2xl p-6 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center gap-1 text-amber-400 mb-4">
                                ★★★★★
                            </div>
                            <p class="text-slate-300 text-sm leading-relaxed italic">
                                "A facilidade no controle de manutenções com registro fotográfico evitou discussões desgastantes na entrega das chaves. O SIGA é indispensável para qualquer carteira séria."
                            </p>
                        </div>
                        <div class="mt-6 flex items-center gap-3 pt-4 border-t border-white/5">
                            <div class="w-10 h-10 rounded-full bg-emerald-600/30 border border-emerald-400/40 flex items-center justify-center font-bold text-emerald-200 text-sm">
                                MV
                            </div>
                            <div>
                                <div class="text-sm font-bold text-white">Marcelo Valente</div>
                                <div class="text-xs text-slate-400">Proprietário & Investidor • Rio de Janeiro</div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        <!-- ================= FAQ SECTION ================= -->
        <section id="faq" class="py-24 sm:py-32 relative">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                
                <div class="text-center mb-14">
                    <span class="text-xs font-bold uppercase tracking-wider text-cyan-400">Esclareça suas Dúvidas</span>
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-white mt-2">
                        Perguntas Frequentes
                    </h2>
                </div>

                <div class="space-y-4">
                    <!-- FAQ 1 -->
                    <div class="glass-panel rounded-2xl p-5 cursor-pointer select-none faq-item" onclick="toggleFaq(this)">
                        <div class="flex items-center justify-between">
                            <h4 class="text-base font-bold text-white">Como funciona o cálculo de reajuste dos aluguéis?</h4>
                            <span class="faq-icon text-cyan-400 text-xl font-bold transition-transform">&plus;</span>
                        </div>
                        <div class="faq-answer hidden mt-3 pt-3 border-t border-white/5 text-sm text-slate-300 leading-relaxed">
                            O SIGA permite acompanhar as datas e condições dos contratos de locação, incluindo os índices de reajuste definidos entre as partes.
                        </div>
                    </div>

                    <!-- FAQ 2 -->
                    <div class="glass-panel rounded-2xl p-5 cursor-pointer select-none faq-item" onclick="toggleFaq(this)">
                        <div class="flex items-center justify-between">
                            <h4 class="text-base font-bold text-white">Os contratos gerados possuem validade jurídica no Brasil?</h4>
                            <span class="faq-icon text-cyan-400 text-xl font-bold transition-transform">&plus;</span>
                        </div>
                        <div class="faq-answer hidden mt-3 pt-3 border-t border-white/5 text-sm text-slate-300 leading-relaxed">
                            Sim. Todos os modelos de contratos seguem as diretrizes da Lei Federal nº 8.245 (Lei do Inquilinato) e da legislação civil brasileira, garantindo plena validade jurídica para execuções e notificações.
                        </div>
                    </div>

                    <!-- FAQ 3 -->
                    <div class="glass-panel rounded-2xl p-5 cursor-pointer select-none faq-item" onclick="toggleFaq(this)">
                        <div class="flex items-center justify-between">
                            <h4 class="text-base font-bold text-white">Como os inquilinos recebem as faturas de cobrança?</h4>
                            <span class="faq-icon text-cyan-400 text-xl font-bold transition-transform">&plus;</span>
                        </div>
                        <div class="faq-answer hidden mt-3 pt-3 border-t border-white/5 text-sm text-slate-300 leading-relaxed">
                            As faturas são geradas diretamente no sistema com código PIX instantâneo e dados bancários. O inquilino tem acesso ao comprovante e recibo de quitação assim que o pagamento for registrado.
                        </div>
                    </div>

                    <!-- FAQ 4 -->
                    <div class="glass-panel rounded-2xl p-5 cursor-pointer select-none faq-item" onclick="toggleFaq(this)">
                        <div class="flex items-center justify-between">
                            <h4 class="text-base font-bold text-white">Como registrar solicitações de manutenção e vistorias?</h4>
                            <span class="faq-icon text-cyan-400 text-xl font-bold transition-transform">&plus;</span>
                        </div>
                        <div class="faq-answer hidden mt-3 pt-3 border-t border-white/5 text-sm text-slate-300 leading-relaxed">
                            Através do módulo de manutenção, é possível abrir chamados com fotos do problema, estimativa de custo, status de execução e anexar laudos de vistoria de entrada e saída.
                        </div>
                    </div>

                    <!-- FAQ 5 -->
                    <div class="glass-panel rounded-2xl p-5 cursor-pointer select-none faq-item" onclick="toggleFaq(this)">
                        <div class="flex items-center justify-between">
                            <h4 class="text-base font-bold text-white">É possível acessar o sistema em dispositivos móveis?</h4>
                            <span class="faq-icon text-cyan-400 text-xl font-bold transition-transform">&plus;</span>
                        </div>
                        <div class="faq-answer hidden mt-3 pt-3 border-t border-white/5 text-sm text-slate-300 leading-relaxed">
                            Sim. O SIGA pode ser acessado em smartphones, tablets e computadores, sem necessidade de instalar um aplicativo adicional.
                        </div>
                    </div>
                </div>

            </div>
        </section>

        <!-- ================= HIGH-IMPACT FINAL CTA ================= -->
        <section class="py-20 relative overflow-hidden">
            <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="relative rounded-3xl p-8 sm:p-14 overflow-hidden glass-panel-glow text-center">
                    
                    <div class="relative z-10 max-w-2xl mx-auto">
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-cyan-500/10 border border-cyan-500/30 text-cyan-400 text-xs font-bold uppercase tracking-wider mb-6">
                            Pronto para começar
                        </div>

                        <h2 class="text-3xl sm:text-5xl font-extrabold text-white tracking-tight leading-tight">
                            Assuma o controle total do seu patrimônio agora.
                        </h2>

                        <p class="mt-4 text-slate-300 text-base sm:text-lg">
                            Conheça os recursos do SIGA para organizar imóveis, contratos, cobranças, repasses e manutenções em um só sistema.
                        </p>

                        <div class="mt-8 flex flex-col sm:flex-row items-center justify-center gap-4">
                            <a href="{{ $dashboardUrl }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-3 px-8 py-4 rounded-xl text-base font-bold text-white btn-glow">
                                <span>Acessar Painel Agora</span>
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </main>

    <!-- ================= MODAL DE MÓDULOS / TOUR INTERATIVO ================= -->
    <div id="tour-modal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4 bg-black/80 backdrop-blur-md">
        <div class="relative w-full max-w-2xl rounded-3xl glass-panel-glow p-6 sm:p-8 max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between pb-4 border-b border-white/10 mb-6">
                <div>
                    <h3 class="text-xl font-bold text-white">Módulos do Sistema SIGA</h3>
                    <p class="text-xs text-slate-400">Acesse qualquer seção do sistema diretamente</p>
                </div>
                <button type="button" onclick="closeTourModal()" class="w-8 h-8 rounded-full bg-slate-800 text-slate-400 hover:text-white flex items-center justify-center text-lg font-bold">
                    &times;
                </button>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 mb-6">
                <a href="{{ $propertiesUrl }}" class="p-3.5 rounded-xl bg-slate-900/60 hover:bg-cyan-950/40 border border-white/5 hover:border-cyan-500/30 transition-all flex items-start gap-3">
                    <span class="text-xl">🏢</span>
                    <div>
                        <div class="text-sm font-bold text-white">Imóveis & Unidades</div>
                        <div class="text-xs text-slate-400">Controle de vacância, IPTU e fotos</div>
                    </div>
                </a>

                <a href="{{ $contractsUrl }}" class="p-3.5 rounded-xl bg-slate-900/60 hover:bg-cyan-950/40 border border-white/5 hover:border-cyan-500/30 transition-all flex items-start gap-3">
                    <span class="text-xl">📝</span>
                    <div>
                        <div class="text-sm font-bold text-white">Contratos de Locação</div>
                        <div class="text-xs text-slate-400">Minutas, reajustes e PDF</div>
                    </div>
                </a>

                <a href="{{ $invoicesUrl }}" class="p-3.5 rounded-xl bg-slate-900/60 hover:bg-cyan-950/40 border border-white/5 hover:border-cyan-500/30 transition-all flex items-start gap-3">
                    <span class="text-xl">💳</span>
                    <div>
                        <div class="text-sm font-bold text-white">Faturas & Cobranças</div>
                        <div class="text-xs text-slate-400">PIX copia-e-cola e baixa rápida</div>
                    </div>
                </a>

                <a href="{{ $maintenanceUrl }}" class="p-3.5 rounded-xl bg-slate-900/60 hover:bg-cyan-950/40 border border-white/5 hover:border-cyan-500/30 transition-all flex items-start gap-3">
                    <span class="text-xl">🔧</span>
                    <div>
                        <div class="text-sm font-bold text-white">Manutenção & Vistorias</div>
                        <div class="text-xs text-slate-400">Ordens de serviço fotográficas</div>
                    </div>
                </a>

                <a href="{{ $tenantsUrl }}" class="p-3.5 rounded-xl bg-slate-900/60 hover:bg-cyan-950/40 border border-white/5 hover:border-cyan-500/30 transition-all flex items-start gap-3">
                    <span class="text-xl">👤</span>
                    <div>
                        <div class="text-sm font-bold text-white">Inquilinos</div>
                        <div class="text-xs text-slate-400">Documentação e histórico</div>
                    </div>
                </a>

                <a href="{{ $ownersUrl }}" class="p-3.5 rounded-xl bg-slate-900/60 hover:bg-cyan-950/40 border border-white/5 hover:border-cyan-500/30 transition-all flex items-start gap-3">
                    <span class="text-xl">🏛️</span>
                    <div>
                        <div class="text-sm font-bold text-white">Proprietários</div>
                        <div class="text-xs text-slate-400">Contas de repasse e IRPF</div>
                    </div>
                </a>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-white/10">
                <button type="button" onclick="closeTourModal()" class="px-4 py-2 text-xs font-semibold text-slate-400 hover:text-white">
                    Fechar
                </button>
                <a href="{{ $dashboardUrl }}" class="px-5 py-2.5 rounded-xl text-xs font-bold text-white btn-glow">
                    Abrir Painel Geral
                </a>
            </div>
        </div>
    </div>

    <!-- ================= FOOTER ================= -->
    <footer class="relative z-10 border-t border-white/10 bg-[#060910] pt-14 pb-12 text-slate-400">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-10 pb-12 border-b border-white/5">
                
                <!-- Col 1: Brand Info -->
                <div class="md:col-span-1">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="flex items-center justify-center w-9 h-9 rounded-lg bg-cyan-600/20 border border-cyan-500/30">
                            <img src="{{ asset('img/logo_siga.svg') }}" alt="SIGA" class="w-9 h-9 rounded-lg object-contain">
                        </div>
                        <span class="text-lg font-bold text-white tracking-tight">SIGA</span>
                    </div>
                    <p class="text-xs text-slate-400 leading-relaxed mb-4">
                        Sistema integrado para organizar a gestão imobiliária, dos imóveis e contratos às faturas, repasses e manutenções.
                    </p>
                    <div class="inline-flex items-center gap-2 text-[11px] font-semibold text-cyan-400 bg-cyan-500/10 px-2.5 py-1 rounded-md border border-cyan-500/20">
                        <span class="w-1.5 h-1.5 rounded-full bg-cyan-400"></span>
                        Sistema Integrado de Gestão de Imóveis
                    </div>
                </div>

                <!-- Col 2: Módulos -->
                <div>
                    <h5 class="text-xs font-bold uppercase tracking-wider text-white mb-4">Módulos</h5>
                    <ul class="space-y-2 text-xs">
                        <li><a href="{{ $propertiesUrl }}" class="hover:text-cyan-300 transition-colors">Imóveis & Unidades</a></li>
                        <li><a href="{{ $contractsUrl }}" class="hover:text-cyan-300 transition-colors">Contratos de Locação</a></li>
                        <li><a href="{{ $tenantsUrl }}" class="hover:text-cyan-300 transition-colors">Inquilinos</a></li>
                        <li><a href="{{ $ownersUrl }}" class="hover:text-cyan-300 transition-colors">Proprietários</a></li>
                        <li><a href="{{ $invoicesUrl }}" class="hover:text-cyan-300 transition-colors">Faturas & Repasses</a></li>
                        <li><a href="{{ $maintenanceUrl }}" class="hover:text-cyan-300 transition-colors">Manutenção & Vistorias</a></li>
                    </ul>
                </div>

                <!-- Col 3: Navegação Rápida -->
                <div>
                    <h5 class="text-xs font-bold uppercase tracking-wider text-white mb-4">Plataforma</h5>
                    <ul class="space-y-2 text-xs">
                        <li><a href="{{ $dashboardUrl }}" class="hover:text-cyan-300 transition-colors">Painel de Controle</a></li>
                        <li><a href="#recursos" class="hover:text-cyan-300 transition-colors">Recursos do Sistema</a></li>
                        <li><a href="#simulador" class="hover:text-cyan-300 transition-colors">Simulador de Economia</a></li>
                        <li><a href="#faq" class="hover:text-cyan-300 transition-colors">Dúvidas Frequentes</a></li>
                    </ul>
                </div>

                <!-- Col 4: Conformidade & Segurança -->
                <div>
                    <h5 class="text-xs font-bold uppercase tracking-wider text-white mb-4">Segurança & Legal</h5>
                    <div class="space-y-2.5 text-xs text-slate-400">
                        <div class="flex items-center gap-2">
                            <span class="text-emerald-400">✔</span>
                            <span>Lei do Inquilinato (Nº 8.245)</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-emerald-400">✔</span>
                            <span>Conformidade com a LGPD</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-emerald-400">✔</span>
                            <span>Criptografia SSL ponta a ponta</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-emerald-400">✔</span>
                            <span>Armazenamento em Nuvem Seguro</span>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Bottom Disclaimer -->
            <div class="pt-8 flex flex-col sm:flex-row items-center justify-between text-xs text-slate-500 gap-4">
                <p>&copy; {{ date('Y') }} SIGA - Sistema de Gestão Imobiliária. Todos os direitos reservados.</p>
                <div class="flex items-center gap-4">
                    <span class="inline-flex items-center gap-1.5 text-emerald-400">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        Status do Sistema: Operacional
                    </span>
                </div>
            </div>
        </div>
    </footer>

    <!-- Interactive Scripts -->
    <script>
        // Simulator interactivity with animation
        function updateSimulator(units, hours, defaultRate, savings) {
            const hoursEl = document.getElementById('sim-hours');
            const defaultEl = document.getElementById('sim-default');
            const savingsEl = document.getElementById('sim-savings');

            if (hoursEl && defaultEl && savingsEl) {
                hoursEl.textContent = hours + 'h';
                defaultEl.textContent = '-' + defaultRate + '%';
                savingsEl.textContent = 'R$ ' + Number(savings).toLocaleString('pt-BR');
            }

            document.querySelectorAll('.sim-btn').forEach(btn => {
                btn.classList.remove('bg-cyan-600', 'text-white', 'border-cyan-400', 'shadow-[0_0_15px_rgba(6,182,212,0.4)]');
                btn.classList.add('bg-slate-800/80', 'text-slate-300', 'border-white/10');
            });

            const activeBtn = event.currentTarget;
            if (activeBtn) {
                activeBtn.classList.remove('bg-slate-800/80', 'text-slate-300', 'border-white/10');
                activeBtn.classList.add('bg-cyan-600', 'text-white', 'border-cyan-400', 'shadow-[0_0_15px_rgba(6,182,212,0.4)]');
            }
        }

        // FAQ Accordion toggle
        function toggleFaq(item) {
            const answer = item.querySelector('.faq-answer');
            const icon = item.querySelector('.faq-icon');
            
            if (answer.classList.contains('hidden')) {
                answer.classList.remove('hidden');
                icon.innerHTML = '&minus;';
                icon.classList.add('text-rose-400');
                icon.classList.remove('text-cyan-400');
            } else {
                answer.classList.add('hidden');
                icon.innerHTML = '&plus;';
                icon.classList.remove('text-rose-400');
                icon.classList.add('text-cyan-400');
            }
        }

        // Hero Mockup Tab Switcher
        function switchMockTab(tabId) {
            document.querySelectorAll('.mock-content').forEach(el => el.classList.add('hidden'));
            const target = document.getElementById('mock-tab-' + tabId);
            if (target) {
                target.classList.remove('hidden');
            }

            ['finance', 'contracts', 'maintenance'].forEach(t => {
                const btn = document.getElementById('tab-btn-' + t);
                if (btn) {
                    if (t === tabId) {
                        btn.className = 'px-3 py-1 rounded-md bg-cyan-600 text-white transition-all';
                    } else {
                        btn.className = 'px-3 py-1 rounded-md text-slate-400 hover:text-white transition-all';
                    }
                }
            });
        }

        // Accent Theme Switcher
        function setAccent(accentName) {
            document.documentElement.setAttribute('data-accent', accentName);
        }

        // Mobile Menu Toggle
        function toggleMobileMenu() {
            const menu = document.getElementById('mobile-menu');
            if (menu) {
                menu.classList.toggle('hidden');
            }
        }

        // Tour Modal Open & Close
        function openTourModal() {
            const modal = document.getElementById('tour-modal');
            if (modal) {
                modal.classList.remove('hidden');
            }
        }

        function closeTourModal() {
            const modal = document.getElementById('tour-modal');
            if (modal) {
                modal.classList.add('hidden');
            }
        }

        // Close modal on Escape
        window.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closeTourModal();
            }
        });

        // Floating Back to Top Button
        const backToTopBtn = document.getElementById('back-to-top');

        function checkScrollPosition() {
            if (!backToTopBtn) return;
            if (window.scrollY > 280) {
                backToTopBtn.classList.remove('opacity-0', 'pointer-events-none', 'translate-y-6');
                backToTopBtn.classList.add('opacity-100', 'pointer-events-auto', 'translate-y-0');
            } else {
                backToTopBtn.classList.remove('opacity-100', 'pointer-events-auto', 'translate-y-0');
                backToTopBtn.classList.add('opacity-0', 'pointer-events-none', 'translate-y-6');
            }
        }

        window.addEventListener('scroll', checkScrollPosition, { passive: true });

        function scrollToTop() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        }
    </script>

    <!-- Floating Back to Top Button -->
    <button 
        id="back-to-top" 
        type="button" 
        onclick="scrollToTop()" 
        aria-label="Voltar ao topo da página" 
        title="Voltar ao topo"
        class="fixed bottom-6 right-6 z-40 p-3.5 rounded-2xl glass-panel text-cyan-300 hover:text-white hover:scale-110 active:scale-95 shadow-[0_12px_35px_rgba(0,0,0,0.6),0_0_25px_rgba(56,189,248,0.25)] border border-cyan-500/40 hover:border-cyan-400 transition-all duration-300 opacity-0 pointer-events-none translate-y-6 focus:outline-none focus:ring-2 focus:ring-cyan-400 group"
    >
        <div class="relative flex items-center justify-center">
            <svg class="w-5 h-5 transition-transform duration-200 group-hover:-translate-y-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 10l7-7m0 0l7 7m-7-7v18"/>
            </svg>
        </div>
    </button>
</body>
</html>