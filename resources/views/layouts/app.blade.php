<!DOCTYPE html>
<html lang="pt-BR" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - Netos-Leão | Sistema de Gestão de Aluguéis</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    
    <script>
        if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>

    <!-- Google Fonts Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,typography"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        // Paleta visual do Netos Leão
                        siga: {
                            grey: '#9f9f9f',
                            steel: '#768790',
                            leather: '#38bdf8',
                            deep: '#0284c7',
                            charcoal: '#3e3e3e',
                        },
                        // Escala principal de destaque baseada no visual Ice do welcome
                        brand: {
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
                        },
                        // Escala neutra / slate harmonizada com #3e3e3e, #768790 e #9f9f9f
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
    
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        :root {
            color-scheme: light;
            --app-bg: #f5f7f9;
            --app-surface: #ffffff;
            --app-surface-soft: #f8fafc;
            --app-surface-strong: #e2e8f0;
            --app-border: rgba(148, 163, 184, 0.28);
            --app-border-strong: rgba(100, 116, 139, 0.35);
            --app-text: #0f172a;
            --app-text-soft: #475569;
            --app-text-muted: #64748b;
            --app-sidebar: #0f172a;
            --app-sidebar-soft: rgba(15, 23, 42, 0.7);
            --app-shadow: 0 18px 40px rgba(15, 23, 42, 0.08);
        }

        [x-cloak] { display: none !important; }

        @media print {
            .no-print { display: none !important; }
            body { background: white !important; }
        }

        html.dark {
            color-scheme: dark;
            background:
                radial-gradient(circle at top left, rgba(126, 98, 82, 0.18), transparent 24%),
                radial-gradient(circle at bottom right, rgba(118, 135, 144, 0.18), transparent 22%),
                #12181d;
            --app-bg: #12181d;
            --app-surface: #1a2128;
            --app-surface-soft: #202a32;
            --app-surface-strong: #111827;
            --app-border: rgba(148, 163, 184, 0.18);
            --app-border-strong: rgba(148, 163, 184, 0.28);
            --app-text: #e5edf5;
            --app-text-soft: #d5dee8;
            --app-text-muted: #a7b7c7;
            --app-sidebar: #0f1720;
            --app-sidebar-soft: rgba(15, 23, 32, 0.9);
            --app-shadow: 0 22px 44px rgba(2, 6, 23, 0.45);
        }

        html.dark body {
            background: var(--app-bg);
            color: var(--app-text);
            transition: background-color 0.2s ease, color 0.2s ease;
        }

        html.dark .bg-white,
        html.dark .bg-slate-50,
        html.dark .bg-slate-50\/50,
        html.dark .bg-slate-50\/70,
        html.dark .bg-slate-100,
        html.dark .bg-slate-100\/80,
        html.dark .bg-slate-200\/60,
        html.dark .bg-slate-900,
        html.dark .bg-slate-950,
        html.dark .bg-slate-900\/60,
        html.dark .bg-slate-900\/80 {
            box-shadow: inset 0 0 0 1px rgba(148, 163, 184, 0.08);
        }

        html.dark .bg-white {
            background-color: var(--app-surface) !important;
        }

        html.dark .bg-slate-50,
        html.dark .bg-slate-50\/50,
        html.dark .bg-slate-50\/70,
        html.dark .bg-slate-100,
        html.dark .bg-slate-100\/80,
        html.dark .bg-slate-200\/60 {
            background-color: var(--app-surface-soft) !important;
        }

        html.dark .bg-slate-900,
        html.dark .bg-slate-950,
        html.dark .bg-slate-900\/60,
        html.dark .bg-slate-900\/80 {
            background-color: var(--app-sidebar) !important;
        }

        html.dark .border-slate-200,
        html.dark .border-slate-200\/80,
        html.dark .border-slate-100,
        html.dark .border-slate-300,
        html.dark .border-slate-800,
        html.dark .border-slate-700,
        html.dark .border-slate-800\/80,
        html.dark .divide-slate-100 > :not([hidden]) ~ :not([hidden]),
        html.dark .divide-slate-200 > :not([hidden]) ~ :not([hidden]) {
            border-color: var(--app-border) !important;
        }

        html.dark .text-slate-950,
        html.dark .text-slate-900,
        html.dark .text-slate-800,
        html.dark .text-slate-700,
        html.dark .text-slate-600,
        html.dark .text-slate-500,
        html.dark .text-slate-400,
        html.dark .text-slate-300,
        html.dark .text-slate-200,
        html.dark .text-slate-100 {
            color: var(--app-text) !important;
        }

        html.dark .text-slate-500,
        html.dark .text-slate-400,
        html.dark .text-slate-300 {
            color: var(--app-text-muted) !important;
        }

        html.dark .text-slate-600,
        html.dark .text-slate-700 {
            color: var(--app-text-soft) !important;
        }

        html.dark .hover\:bg-slate-50:hover,
        html.dark .hover\:bg-slate-50\/80:hover,
        html.dark .hover\:bg-slate-100:hover,
        html.dark .hover\:bg-slate-200:hover,
        html.dark .hover\:bg-slate-200\/60:hover,
        html.dark .hover\:bg-white:hover {
            background-color: rgba(148, 163, 184, 0.1) !important;
        }

        html.dark .hover\:bg-rose-50:hover,
        html.dark .hover\:bg-rose-100:hover {
            background-color: rgba(244, 63, 94, 0.14) !important;
        }

        html.dark .hover\:bg-amber-200:hover {
            background-color: rgba(245, 158, 11, 0.14) !important;
        }

        html.dark .hover\:bg-brand-100:hover {
            background-color: rgba(126, 98, 82, 0.24) !important;
        }

        html.dark .shadow-xs,
        html.dark .shadow-sm,
        html.dark .shadow-md,
        html.dark .shadow-lg,
        html.dark .shadow-xl {
            box-shadow: var(--app-shadow) !important;
        }

        html.dark input:not([type="checkbox"]):not([type="radio"]),
        html.dark select,
        html.dark textarea,
        html.dark button:not([class*="bg-brand"]):not([class*="bg-emerald"]):not([class*="bg-rose"]):not([class*="bg-amber"]):not([class*="bg-slate-900"]) {
            background-color: rgba(15, 23, 32, 0.82) !important;
            color: var(--app-text) !important;
            border-color: var(--app-border-strong) !important;
        }

        html.dark input::placeholder,
        html.dark textarea::placeholder {
            color: var(--app-text-muted) !important;
        }

        html.dark header,
        html.dark footer,
        html.dark aside {
            box-shadow: inset 0 0 0 1px rgba(148, 163, 184, 0.08);
        }

        html.dark header {
            background: rgba(26, 33, 40, 0.88) !important;
            border-color: var(--app-border) !important;
        }

        html.dark footer {
            background: rgba(26, 33, 40, 0.92) !important;
            border-color: var(--app-border) !important;
            color: var(--app-text-soft) !important;
        }

        html.dark aside {
            background: linear-gradient(180deg, rgba(15, 23, 32, 0.96), rgba(17, 24, 39, 0.96)) !important;
            border-right: 1px solid var(--app-border) !important;
        }

        html.dark .bg-brand-600,
        html.dark .bg-brand-700,
        html.dark .bg-brand-500 {
            box-shadow: 0 12px 28px rgba(111, 82, 69, 0.28);
        }

        html.dark .bg-emerald-50,
        html.dark .bg-rose-50,
        html.dark .bg-amber-50 {
            background-color: rgba(15, 23, 32, 0.95) !important;
            border-color: var(--app-border) !important;
            color: var(--app-text) !important;
        }

        html.dark main {
            background: transparent;
        }

        /* Welcome visual system: ice glass, ambient glow and consistent surfaces */
        :root,
        html,
        html.dark {
            --app-bg: #080c14;
            --app-surface: rgba(16, 23, 38, 0.78);
            --app-surface-soft: rgba(22, 32, 50, 0.72);
            --app-surface-strong: rgba(12, 17, 28, 0.92);
            --app-border: rgba(255, 255, 255, 0.08);
            --app-border-strong: rgba(56, 189, 248, 0.22);
            --app-text: #e2e8f0;
            --app-text-soft: #cbd5e1;
            --app-text-muted: #94a3b8;
            --app-sidebar: rgba(8, 12, 20, 0.96);
            --app-shadow: 0 20px 50px rgba(0, 0, 0, 0.45), inset 0 1px 0 rgba(255, 255, 255, 0.06);
            color-scheme: dark;
        }

        html,
        html.dark,
        body,
        html.dark body {
            background: #080c14 !important;
            color: var(--app-text) !important;
        }

        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif !important;
            background:
                radial-gradient(circle at 18% 12%, rgba(56, 189, 248, 0.14), transparent 42%),
                radial-gradient(circle at 82% 18%, rgba(99, 102, 241, 0.14), transparent 48%),
                radial-gradient(circle at 50% 55%, rgba(14, 165, 233, 0.07), transparent 55%),
                radial-gradient(circle at 85% 85%, rgba(16, 185, 129, 0.08), transparent 40%),
                #080c14 !important;
        }

        body::before {
            content: "";
            position: fixed;
            inset: 0;
            pointer-events: none;
            z-index: 0;
            background-image:
                linear-gradient(to right, rgba(255, 255, 255, 0.025) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(255, 255, 255, 0.025) 1px, transparent 1px);
            background-size: 56px 56px;
            opacity: 0.7;
        }

        body > * {
            position: relative;
            z-index: 1;
        }

        body > div[style],
        body > .fixed {
            z-index: 40;
        }

        aside,
        html.dark aside {
            background: rgba(8, 12, 20, 0.94) !important;
            backdrop-filter: blur(20px);
            border-right: 1px solid var(--app-border) !important;
        }

        header,
        html.dark header {
            background: rgba(16, 23, 38, 0.82) !important;
            backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--app-border) !important;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.22) !important;
        }

        footer,
        html.dark footer {
            background: rgba(12, 17, 28, 0.86) !important;
            backdrop-filter: blur(16px);
            border-top: 1px solid var(--app-border) !important;
        }

        .bg-white,
        html.dark .bg-white,
        html.dark .bg-slate-50,
        html.dark .bg-slate-50\/50,
        html.dark .bg-slate-50\/70,
        html.dark .bg-slate-100,
        html.dark .bg-slate-100\/80,
        html.dark .bg-slate-200\/60 {
            background: linear-gradient(145deg, rgba(22, 32, 50, 0.74), rgba(12, 17, 28, 0.86)) !important;
            border-color: var(--app-border) !important;
            backdrop-filter: blur(12px);
            box-shadow: var(--app-shadow) !important;
        }

        .bg-slate-900,
        .bg-slate-950,
        html.dark .bg-slate-900,
        html.dark .bg-slate-950,
        html.dark .bg-slate-900\/60,
        html.dark .bg-slate-900\/80 {
            background: var(--app-sidebar) !important;
        }

        .border-slate-100,
        .border-slate-200,
        .border-slate-200\/80,
        .border-slate-300,
        .divide-slate-100 > :not([hidden]) ~ :not([hidden]),
        .divide-slate-200 > :not([hidden]) ~ :not([hidden]),
        html.dark .border-slate-100,
        html.dark .border-slate-200,
        html.dark .border-slate-200\/80,
        html.dark .border-slate-300,
        html.dark .border-slate-800,
        html.dark .divide-slate-100 > :not([hidden]) ~ :not([hidden]) {
            border-color: var(--app-border) !important;
        }

        .text-slate-950,
        .text-slate-900,
        .text-slate-800,
        .text-slate-700,
        .text-slate-600,
        .text-slate-500,
        .text-slate-400,
        .text-slate-300,
        .text-slate-200,
        .text-slate-100,
        html.dark .text-slate-950,
        html.dark .text-slate-900,
        html.dark .text-slate-800,
        html.dark .text-slate-700,
        html.dark .text-slate-600,
        html.dark .text-slate-500,
        html.dark .text-slate-400,
        html.dark .text-slate-300,
        html.dark .text-slate-200,
        html.dark .text-slate-100 {
            color: var(--app-text) !important;
        }

        .text-slate-500,
        .text-slate-400,
        .text-slate-300,
        html.dark .text-slate-500,
        html.dark .text-slate-400,
        html.dark .text-slate-300 {
            color: var(--app-text-muted) !important;
        }

        .text-slate-600,
        .text-slate-700,
        html.dark .text-slate-600,
        html.dark .text-slate-700 {
            color: var(--app-text-soft) !important;
        }

        .text-brand-900,
        .text-brand-800,
        .text-brand-700,
        .text-brand-600,
        .text-brand-500,
        html.dark .text-brand-900,
        html.dark .text-brand-800,
        html.dark .text-brand-700,
        html.dark .text-brand-600,
        html.dark .text-brand-500 {
            color: #38bdf8 !important;
        }

        .bg-brand-50,
        .bg-brand-100,
        html.dark .bg-brand-50,
        html.dark .bg-brand-100 {
            background: rgba(56, 189, 248, 0.11) !important;
            color: #bae6fd !important;
            border-color: rgba(56, 189, 248, 0.18) !important;
        }

        .bg-brand-500,
        .bg-brand-600,
        .bg-brand-700,
        html.dark .bg-brand-500,
        html.dark .bg-brand-600,
        html.dark .bg-brand-700 {
            background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%) !important;
            border-color: rgba(56, 189, 248, 0.32) !important;
            color: #fff !important;
            box-shadow: 0 0 24px rgba(2, 132, 199, 0.28), inset 0 1px 0 rgba(255, 255, 255, 0.22) !important;
        }

        input:not([type="checkbox"]):not([type="radio"]),
        select,
        textarea,
        html.dark input:not([type="checkbox"]):not([type="radio"]),
        html.dark select,
        html.dark textarea {
            background: rgba(8, 12, 20, 0.72) !important;
            color: var(--app-text) !important;
            border-color: var(--app-border) !important;
        }

        input::placeholder,
        textarea::placeholder,
        html.dark input::placeholder,
        html.dark textarea::placeholder {
            color: #64748b !important;
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: rgba(56, 189, 248, 0.58) !important;
            box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.12) !important;
        }

        .hover\:bg-slate-50\/80:hover,
        .hover\:bg-slate-100:hover,
        .hover\:bg-slate-200:hover,
        .hover\:bg-white:hover,
        html.dark .hover\:bg-slate-50:hover,
        html.dark .hover\:bg-slate-50\/80:hover,
        html.dark .hover\:bg-slate-100:hover,
        html.dark .hover\:bg-slate-200:hover,
        html.dark .hover\:bg-white:hover {
            background: rgba(56, 189, 248, 0.07) !important;
        }

        .bg-emerald-50,
        .bg-rose-50,
        .bg-amber-50,
        html.dark .bg-emerald-50,
        html.dark .bg-rose-50,
        html.dark .bg-amber-50 {
            background: rgba(15, 23, 32, 0.92) !important;
            border-color: var(--app-border) !important;
            backdrop-filter: blur(12px);
        }

        .shadow-xs,
        .shadow-sm,
        .shadow-md,
        .shadow-lg,
        .shadow-xl,
        html.dark .shadow-xs,
        html.dark .shadow-sm,
        html.dark .shadow-md,
        html.dark .shadow-lg,
        html.dark .shadow-xl {
            box-shadow: var(--app-shadow) !important;
        }

        ::-webkit-scrollbar { width: 8px; height: 8px; }
        ::-webkit-scrollbar-track { background: #080c14; }
        ::-webkit-scrollbar-thumb { background: #1e293b; border-radius: 999px; }
        ::-webkit-scrollbar-thumb:hover { background: #334155; }

        ::selection {
            background: #0ea5e9;
            color: #fff;
        }

        @media print {
            body { background: #fff !important; color: #0f172a !important; }
            body::before { display: none; }
        }
    </style>
</head>
<body class="h-full text-slate-800 antialiased flex" x-data="{ sidebarOpen: false }">

    <!-- Mobile Sidebar Backdrop -->
    <div x-show="sidebarOpen" 
         x-cloak
         @click="sidebarOpen = false" 
         class="fixed inset-0 z-40 bg-slate-900/50 backdrop-blur-sm lg:hidden transition-opacity">
    </div>

    <!-- Sidebar Navigation -->
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" 
           class="fixed inset-y-0 left-0 z-50 w-72 bg-slate-900 text-slate-300 flex flex-col transition-transform duration-300 ease-in-out lg:static lg:translate-x-0 no-print">
        
        <!-- App Brand Logo -->
        <div class="h-20 flex items-center px-6 border-b border-slate-800/80 bg-slate-950/40">
            <a href="{{ route('dashboard') }}" class="group flex items-center gap-3">
                <div class="relative flex items-center justify-center h-10 rounded-xl bg-gradient-to-tr from-cyan-600/30 to-slate-800/80 border border-cyan-500/30 shadow-[0_0_20px_rgba(6,182,212,0.25)] group-hover:border-cyan-400/60 transition-all">
                    <img src="{{ asset('img/netos-leao.svg') }}" alt="netos-leao" class="w-9 h-9 rounded-lg object-contain">
                </div>
                <div>
                    <span class="text-xl font-bold tracking-tight text-white flex items-center gap-1.5">
                        Netos Leão
                        <span class="text-[10px] uppercase tracking-wider font-extrabold px-1.5 py-0.5 rounded bg-cyan-500/15 text-cyan-100 border border-cyan-400/30">0.3</span>
                    </span>
                    <p class="text-xs text-slate-400">Sistema de Gestão de Aluguéis</p>
                </div>
            </a>
        </div>

        <!-- Navigation Links -->
        <nav class="flex-1 px-4 py-6 space-y-1.5 overflow-y-auto">
            <div class="px-3 pb-2 text-[11px] font-bold uppercase tracking-wider text-slate-400">Principal</div>

            <a href="{{ route('dashboard') }}" 
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium text-sm transition-colors {{ request()->routeIs('dashboard') ? 'bg-brand-600 text-white shadow-md shadow-brand-600/30' : 'text-slate-300 hover:text-white hover:bg-slate-800/60' }}">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                </svg>
                Painel Geral
            </a>

            <div class="pt-4 px-3 pb-2 text-[11px] font-bold uppercase tracking-wider text-slate-400">Locações & Finanças</div>

            <a href="{{ route('contracts.index') }}" 
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium text-sm transition-colors {{ request()->routeIs('contracts.*') ? 'bg-brand-600 text-white shadow-md shadow-brand-600/30' : 'text-slate-300 hover:text-white hover:bg-slate-800/60' }}">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                Contratos de Locação
            </a>

            <a href="{{ route('invoices.index') }}" 
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium text-sm transition-colors {{ request()->routeIs('invoices.*') ? 'bg-brand-600 text-white shadow-md shadow-brand-600/30' : 'text-slate-300 hover:text-white hover:bg-slate-800/60' }}">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                Faturas & Cobranças
            </a>

            <a href="{{ route('properties.index') }}" 
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium text-sm transition-colors {{ request()->routeIs('properties.*') ? 'bg-brand-600 text-white shadow-md shadow-brand-600/30' : 'text-slate-300 hover:text-white hover:bg-slate-800/60' }}">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
                Imóveis
            </a>

            <div class="pt-4 px-3 pb-2 text-[11px] font-bold uppercase tracking-wider text-slate-400">Cadastros</div>

            <a href="{{ route('tenants.index') }}" 
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium text-sm transition-colors {{ request()->routeIs('tenants.*') ? 'bg-brand-600 text-white shadow-md shadow-brand-600/30' : 'text-slate-300 hover:text-white hover:bg-slate-800/60' }}">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
                Inquilinos
            </a>

            <a href="{{ route('owners.index') }}" 
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium text-sm transition-colors {{ request()->routeIs('owners.*') ? 'bg-brand-600 text-white shadow-md shadow-brand-600/30' : 'text-slate-300 hover:text-white hover:bg-slate-800/60' }}">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
                Proprietários
            </a>

            <a href="{{ route('maintenance.index') }}" 
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium text-sm transition-colors {{ request()->routeIs('maintenance.*') ? 'bg-brand-600 text-white shadow-md shadow-brand-600/30' : 'text-slate-300 hover:text-white hover:bg-slate-800/60' }}">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                Manutenção & Vistorias
            </a>
        </nav>

        <!-- Sidebar Footer -->
        <div class="p-4 border-t border-slate-800 text-xs text-slate-400 bg-slate-950/40">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-full bg-slate-800 border border-[#768790]/40 flex items-center justify-center font-bold text-slate-200">
                    SG
                </div>
                <div>
                    <p class="font-medium text-slate-200">Administrador SIGA</p>
                    <p class="text-[11px] text-slate-400">admin@siga.com.br</p>
                </div>
            </div>
        </div>
    </aside>

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col min-w-0 overflow-y-auto">
        
        <!-- Topbar Header -->
        <header class="h-20 bg-white border-b border-slate-200/80 px-4 sm:px-8 flex items-center justify-between sticky top-0 z-30 shadow-xs no-print">
            <div class="flex items-center gap-4">
                <!-- Hamburger for mobile -->
                <button @click="sidebarOpen = true" class="lg:hidden p-2 rounded-lg text-slate-500 hover:text-slate-700 hover:bg-slate-100">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
                
                <div>
                    <h1 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight">@yield('page_title', 'Visão Geral')</h1>
                    <p class="text-xs text-slate-500 hidden sm:block">@yield('page_subtitle', 'Gestão integrada de imóveis, locações e cobranças')</p>
                </div>
            </div>

            <!-- Topbar Actions -->
            <div class="flex items-center gap-3">
                <!-- Seletor de Modo Claro / Escuro -->
                <div x-data="{
                        darkMode: document.documentElement.classList.contains('dark'),
                        setTheme(dark) {
                            this.darkMode = dark;
                            if (dark) {
                                document.documentElement.classList.add('dark');
                                localStorage.setItem('theme', 'dark');
                            } else {
                                document.documentElement.classList.remove('dark');
                                localStorage.setItem('theme', 'light');
                            }
                        }
                     }" 
                     class="flex items-center p-1 rounded-xl bg-slate-100 dark:bg-[#1e1e1e] border border-slate-200/80 dark:border-slate-700/80 shadow-xs">
                    
                    <!-- Botão Modo Claro -->
                    <button type="button" 
                            @click="setTheme(false)"
                            :class="!darkMode ? 'bg-white text-amber-500 shadow-xs font-bold' : 'text-slate-400 hover:text-slate-600 dark:hover:text-slate-200'"
                            class="flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg text-xs font-medium transition-all"
                            title="Ativar Modo Claro"
                            aria-label="Ativar Modo Claro">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                        <span class="hidden sm:inline">Claro</span>
                    </button>

                    <!-- Botão Modo Escuro -->
                    <button type="button" 
                            @click="setTheme(true)"
                            :class="darkMode ? 'bg-[#3e3e3e] text-[#dce0e3] shadow-xs font-bold' : 'text-slate-400 hover:text-slate-600 dark:hover:text-slate-200'"
                            class="flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg text-xs font-medium transition-all"
                            title="Ativar Modo Escuro"
                            aria-label="Ativar Modo Escuro">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                        </svg>
                        <span class="hidden sm:inline">Escuro</span>
                    </button>
                </div>

                <span class="hidden md:inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200/80">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    Ambiente Ativo
                </span>

                <a href="{{ route('contracts.create') }}" 
                   class="inline-flex items-center gap-2 px-4 py-2 bg-brand-600 hover:bg-brand-700 text-white rounded-xl text-sm font-semibold shadow-sm hover:shadow transition-all duration-150">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
                    </svg>
                    <span>Novo Contrato</span>
                </a>
            </div>
        </header>

        <!-- Flash Messages -->
        <div class="px-4 sm:px-8 pt-6 no-print">
            @if(session('success'))
                <div x-data="{ show: true }" x-show="show" class="mb-4 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-center justify-between shadow-sm">
                    <div class="flex items-center gap-3">
                        <div class="p-1.5 bg-emerald-100 rounded-lg text-emerald-700">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M5 13l4 4L19 7" />
                            </svg>
                        </div>
                        <p class="text-sm font-medium">{{ session('success') }}</p>
                    </div>
                    <button @click="show = false" class="text-emerald-500 hover:text-emerald-800 text-lg font-bold">&times;</button>
                </div>
            @endif

            @if(session('error'))
                <div x-data="{ show: true }" x-show="show" class="mb-4 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 flex items-center justify-between shadow-sm">
                    <div class="flex items-center gap-3">
                        <div class="p-1.5 bg-rose-100 rounded-lg text-rose-700">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </div>
                        <p class="text-sm font-medium">{{ session('error') }}</p>
                    </div>
                    <button @click="show = false" class="text-rose-500 hover:text-rose-800 text-lg font-bold">&times;</button>
                </div>
            @endif

            @if($errors->any())
                <div x-data="{ show: true }" x-show="show" class="mb-4 p-4 rounded-xl bg-amber-50 border border-amber-200 text-amber-900 shadow-sm">
                    <div class="flex items-center justify-between mb-2">
                        <p class="text-sm font-bold flex items-center gap-2">
                            <svg class="w-5 h-5 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                            Por favor, corrija os seguintes erros no formulário:
                        </p>
                        <button @click="show = false" class="text-amber-600 hover:text-amber-900 font-bold">&times;</button>
                    </div>
                    <ul class="list-disc list-inside text-xs space-y-1 text-amber-800">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        <!-- Main Body Page Content -->
        <main class="flex-1 px-4 sm:px-8 py-6">
            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="mt-auto py-6 px-4 sm:px-8 border-t border-slate-200 bg-white text-xs text-slate-500 flex flex-col sm:flex-row items-center justify-between gap-3 no-print">
            <div>
                <strong>SIGA</strong> &mdash; Sistema Integrado de Gestão de Imóveis &copy; {{ date('Y') }}
            </div>
            <div class="flex items-center gap-4">
                <span>Versão 1.0 (Laravel 12 + PHP 8.5)</span>
                <span class="text-slate-300">&bull;</span>
                <span class="text-slate-600">Ambiente Seguro</span>
            </div>
        </footer>

    </div>

    <script>
        (() => {
            const formatDocument = (digits) => {
                if (digits.length <= 11) {
                    return digits
                        .replace(/^(\d{3})(\d)/, '$1.$2')
                        .replace(/^(\d{3}\.\d{3})(\d)/, '$1.$2')
                        .replace(/^(\d{3}\.\d{3}\.\d{3})(\d)/, '$1-$2');
                }

                return digits
                    .replace(/^(\d{2})(\d)/, '$1.$2')
                    .replace(/^(\d{2}\.\d{3})(\d)/, '$1.$2')
                    .replace(/^(\d{2}\.\d{3}\.\d{3})(\d)/, '$1/$2')
                    .replace(/^(\d{2}\.\d{3}\.\d{3}\/\d{4})(\d)/, '$1-$2');
            };

            const formatPhone = (digits) => {
                const areaCode = digits.slice(0, 2);
                const number = digits.slice(2);
                const numberPrefixLength = digits.length > 10 ? 5 : 4;

                if (digits.length <= 2) {
                    return digits.length ? `(${digits}` : '';
                }

                return `(${areaCode}) ${number.slice(0, numberPrefixLength)}${
                    number.length > numberPrefixLength ? `-${number.slice(numberPrefixLength)}` : ''
                }`;
            };

            const formatValue = (type, value) => {
                const limits = { document: 14, phone: 11, cep: 8 };
                const digits = value.replace(/\D/g, '').slice(0, limits[type]);

                if (type === 'document') {
                    return formatDocument(digits);
                }

                if (type === 'phone') {
                    return formatPhone(digits);
                }

                return digits.replace(/^(\d{5})(\d)/, '$1-$2');
            };

            const inputs = document.querySelectorAll('input[data-mask]');

            inputs.forEach((input) => {
                input.value = formatValue(input.dataset.mask, input.value);
                input.addEventListener('input', () => {
                    const cursorPosition = input.selectionStart ?? input.value.length;
                    const digitsBeforeCursor = input.value.slice(0, cursorPosition).replace(/\D/g, '').length;

                    input.value = formatValue(input.dataset.mask, input.value);

                    let nextCursorPosition = 0;
                    let digitsFound = 0;

                    while (nextCursorPosition < input.value.length && digitsFound < digitsBeforeCursor) {
                        if (/\d/.test(input.value[nextCursorPosition])) {
                            digitsFound++;
                        }

                        nextCursorPosition++;
                    }

                    input.setSelectionRange(nextCursorPosition, nextCursorPosition);
                });
            });
        })();
    </script>
    @stack('scripts')
</body>
</html>
