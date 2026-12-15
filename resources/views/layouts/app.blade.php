<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Skrining Gizi Lanjut') — RSPAD Gatot Soebroto</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-rspad.png?v=1') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo-rspad.png?v=1') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Poppins', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        med: {
                            blue: '#1769aa',
                            'blue-dark': '#125387',
                            'blue-soft': '#eff6fc',
                            teal: '#16A6A1',
                            'teal-dark': '#118581',
                            'teal-soft': '#eef9f8',
                        }
                    }
                }
            }
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        @view-transition {
            navigation: auto;
        }

        [x-cloak] {
            display: none !important;
        }

        html,
        .custom-scrollbar {
            scrollbar-width: thin;
            scrollbar-color: #cbd5e1 #f6f8fa;
        }
        ::-webkit-scrollbar {
            width: 7px;
            height: 7px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 9999px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #1769aa;
        }

        .page-enter {
            animation: pageFadeSlide 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        }
        @keyframes pageFadeSlide {
            from {
                opacity: 0;
                transform: translateY(5px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .swal2-popup {
            font-family: 'Poppins', system-ui, sans-serif !important;
            border-radius: 1rem !important;
            border: 1px solid #e2e8f0 !important;
            padding: 1.75rem !important;
        }
        .swal2-popup.swal2-toast {
            padding: 0.75rem 1rem !important;
            border-radius: 0.75rem !important;
        }
        .swal2-backdrop-show {
            background: rgba(15, 23, 42, 0.45) !important;
            backdrop-filter: blur(2px);
        }

        @media print {
            .page-enter {
                animation: none !important;
            }
        }
    </style>

    @stack('styles')
</head>
<body class="bg-[#F6F8FA] text-slate-800 font-sans antialiased min-h-screen"
      x-data="appShell()"
      @keydown.escape.window="mobileOpen = false">

    <div class="min-h-screen flex print:block">

        <div x-show="mobileOpen"
             x-cloak
             x-transition:enter="ease-out duration-250"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             @click="mobileOpen = false"
             class="fixed inset-0 z-40 bg-slate-900/40 backdrop-blur-[2px] lg:hidden print:hidden">
        </div>

        <aside :class="[
                    mobileOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0',
                    sidebarCollapsed ? 'lg:w-[76px]' : 'lg:w-[264px]'
               ]"
               class="fixed inset-y-0 left-0 z-50 w-[264px] shrink-0 flex flex-col bg-white border-r border-slate-200 transition-all duration-300 ease-[cubic-bezier(0.22,1,0.36,1)] lg:sticky lg:top-0 lg:h-screen print:hidden">

            <div class="h-16 px-4 border-b border-slate-100 flex items-center justify-between shrink-0">
                <a href="{{ route('screenings.index') }}"
                   :class="sidebarCollapsed ? 'justify-center w-full' : ''"
                   class="flex items-center gap-3 min-w-0">
                    <img src="{{ asset('images/logo-rspad.png') }}"
                         alt="Logo RSPAD Gatot Soebroto"
                         class="h-9 w-9 object-contain shrink-0"
                         onerror="this.style.display='none'; this.nextElementSibling.classList.remove('hidden');">
                    <div class="hidden h-9 w-9 rounded-lg border border-slate-200 bg-slate-100 text-[10px] font-bold text-slate-600 flex items-center justify-center shrink-0">
                        RS
                    </div>

                    <div x-show="!sidebarCollapsed"
                         x-transition:enter="transition ease-out duration-200 delay-75"
                         x-transition:enter-start="opacity-0 -translate-x-1"
                         x-transition:enter-end="opacity-100 translate-x-0"
                         x-transition:leave="transition ease-in duration-100"
                         x-transition:leave-start="opacity-100"
                         x-transition:leave-end="opacity-0"
                         class="min-w-0 overflow-hidden">
                        <div class="text-sm font-semibold text-slate-900 truncate leading-tight">
                            RSPAD Gatot Soebroto
                        </div>
                        <div class="text-[11px] font-medium text-slate-400 truncate mt-0.5">
                            Skrining Gizi Lanjut
                        </div>
                    </div>
                </a>

                <button type="button"
                        @click="mobileOpen = false"
                        class="lg:hidden p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            @php
                $isDashboard = request()->routeIs('screenings.*');
            @endphp

            <nav class="flex-1 px-3 py-5 overflow-y-auto custom-scrollbar space-y-6">

                <div class="space-y-1">
                    <div x-show="!sidebarCollapsed"
                         class="px-3 pb-1 text-[10px] font-semibold uppercase tracking-[0.12em] text-slate-400">
                        Utama
                    </div>

                    <a href="{{ route('screenings.index') }}"
                       :title="sidebarCollapsed ? 'Dashboard' : ''"
                       :class="sidebarCollapsed ? 'justify-center px-0' : 'px-3.5'"
                       class="relative group flex items-center gap-3 py-2.5 rounded-xl transition-all duration-200 {{ $isDashboard ? 'bg-slate-100/90 text-slate-900' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                        @if ($isDashboard)
                            <span x-show="!sidebarCollapsed"
                                  class="absolute left-0 top-1/2 -translate-y-1/2 w-[3px] h-5 rounded-r-full bg-med-blue"></span>
                        @endif

                        <svg class="w-5 h-5 shrink-0 transition-colors duration-200 {{ $isDashboard ? 'text-med-blue' : 'text-slate-400 group-hover:text-med-blue' }}"
                             fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" />
                        </svg>

                        <span x-show="!sidebarCollapsed"
                              class="flex-1 text-[13px] {{ $isDashboard ? 'font-semibold text-slate-900' : 'font-medium' }} truncate whitespace-nowrap">
                            Dashboard
                        </span>
                    </a>
                </div>

                <div :class="sidebarCollapsed ? 'mx-2 border-t border-slate-100 pt-4' : ''"
                     class="space-y-1">
                    <div x-show="!sidebarCollapsed"
                         class="px-3 pb-1 text-[10px] font-semibold uppercase tracking-[0.12em] text-slate-400">
                        Layanan & Arsip
                    </div>

                    <a href="#"
                       @click.prevent="notifyDummyMenu('Data Pasien')"
                       :title="sidebarCollapsed ? 'Data Pasien' : ''"
                       :class="sidebarCollapsed ? 'justify-center px-0' : 'px-3.5'"
                       class="relative group flex items-center gap-3 py-2.5 rounded-xl text-slate-600 hover:bg-slate-50 hover:text-slate-900 transition-all duration-200">
                        <svg class="w-5 h-5 shrink-0 text-slate-400 group-hover:text-med-blue transition-colors duration-200"
                             fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                        </svg>

                        <span x-show="!sidebarCollapsed"
                              class="flex-1 text-[13px] font-medium truncate whitespace-nowrap">
                            Data Pasien
                        </span>

                        <svg x-show="!sidebarCollapsed"
                             class="w-3.5 h-3.5 text-slate-400 opacity-0 -translate-x-1 group-hover:opacity-100 group-hover:translate-x-0 transition-all duration-200 shrink-0"
                             fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                        </svg>
                    </a>

                    <a href="#"
                       @click.prevent="notifyDummyMenu('Laporan Gizi')"
                       :title="sidebarCollapsed ? 'Laporan Gizi' : ''"
                       :class="sidebarCollapsed ? 'justify-center px-0' : 'px-3.5'"
                       class="relative group flex items-center gap-3 py-2.5 rounded-xl text-slate-600 hover:bg-slate-50 hover:text-slate-900 transition-all duration-200">
                        <svg class="w-5 h-5 shrink-0 text-slate-400 group-hover:text-med-blue transition-colors duration-200"
                             fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" />
                        </svg>

                        <span x-show="!sidebarCollapsed"
                              class="flex-1 text-[13px] font-medium truncate whitespace-nowrap">
                            Laporan Gizi
                        </span>

                        <svg x-show="!sidebarCollapsed"
                             class="w-3.5 h-3.5 text-slate-400 opacity-0 -translate-x-1 group-hover:opacity-100 group-hover:translate-x-0 transition-all duration-200 shrink-0"
                             fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                        </svg>
                    </a>
                </div>

            </nav>

            <div class="p-3 mt-auto border-t border-slate-100 shrink-0">
                <div :title="sidebarCollapsed ? 'Siti Rahmawati, S.Gz — Nutrisionis' : ''"
                     :class="sidebarCollapsed ? 'justify-center p-1 border-transparent bg-transparent' : 'p-2.5 bg-slate-50/80 border-slate-200/80'"
                     class="flex items-center gap-3 rounded-xl border transition-all duration-200">
                    <div class="w-9 h-9 rounded-lg bg-slate-900 text-white font-semibold text-xs flex items-center justify-center shrink-0">
                        SR
                    </div>

                    <div x-show="!sidebarCollapsed"
                         x-transition:enter="transition ease-out duration-200 delay-75"
                         x-transition:enter-start="opacity-0"
                         x-transition:enter-end="opacity-100"
                         x-transition:leave="transition ease-in duration-100"
                         x-transition:leave-start="opacity-100"
                         x-transition:leave-end="opacity-0"
                         class="min-w-0 flex-1 overflow-hidden">
                        <div class="text-xs font-semibold text-slate-900 truncate leading-tight">
                            Siti Rahmawati, S.Gz
                        </div>
                        <div class="text-[11px] text-slate-500 truncate mt-0.5">
                            Nutrisionis • Instalasi Gizi
                        </div>
                    </div>
                </div>
            </div>

        </aside>

        <div class="flex-1 min-w-0 flex flex-col">

            <header class="bg-white border-b border-slate-200 sticky top-0 z-30 print:hidden">
                <div class="w-full px-5 sm:px-8 h-16 flex items-center justify-between gap-4">
                    <div class="flex items-center gap-3 min-w-0">
                        <button type="button"
                                @click="mobileOpen = true"
                                class="lg:hidden p-2 -ml-2 rounded-lg text-slate-600 hover:bg-slate-100 hover:text-slate-900 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                            </svg>
                        </button>

                        <button type="button"
                                @click="toggleSidebar()"
                                class="hidden lg:inline-flex p-2 -ml-2 rounded-lg text-slate-500 hover:bg-slate-100 hover:text-slate-900 transition-colors"
                                title="Buka / Tutup Sidebar">
                            <svg class="w-5 h-5 transition-transform duration-300"
                                 :class="sidebarCollapsed ? 'rotate-180' : ''"
                                 fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25H12" />
                            </svg>
                        </button>

                        <div class="text-sm font-semibold text-slate-800 truncate">
                            @yield('title', 'Skrining Gizi Lanjut')
                        </div>
                    </div>

                    <div class="flex items-center gap-2.5 shrink-0">
                        @hasSection('navbar-actions')
                            @yield('navbar-actions')
                        @elseif (request()->routeIs('screenings.index'))
                            <button type="button"
                                    onclick="window.dispatchEvent(new CustomEvent('open-screening-modal'))"
                                    class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-medium bg-med-blue text-white hover:bg-med-blue-dark transition-colors">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                </svg>
                                <span class="hidden sm:inline">Skrining Baru</span>
                            </button>
                        @endif
                    </div>
                </div>
            </header>

            <main class="w-full px-5 sm:px-8 py-7 flex-1 page-enter print:p-0">
                @yield('content')
            </main>

        </div>
    </div>

    <script>
        function appShell() {
            return {
                mobileOpen: false,
                sidebarCollapsed: localStorage.getItem('rspad_sidebar_collapsed') === 'true',

                toggleSidebar() {
                    this.sidebarCollapsed = !this.sidebarCollapsed;
                    localStorage.setItem('rspad_sidebar_collapsed', this.sidebarCollapsed);
                },

                notifyDummyMenu(menuName) {
                    this.mobileOpen = false;
                    MedAlert.maintenance(menuName);
                },
            };
        }

        const MedAlert = {
            assets: {
                success: @json(asset('images/undraw-success.svg')),
                error: @json(asset('images/undraw-error.svg')),
                confirm: @json(asset('images/undraw-confirm.svg')),
                maintenance: @json(asset('images/undraw-maintenance.svg')),
            },

            buildHtml(imgSrc, title, message, listItems = []) {
                const listHtml = listItems.length
                    ? `<ul class="mt-3 text-left text-xs text-slate-700 bg-slate-50 border border-slate-200 rounded-lg p-3 space-y-1 list-disc pl-6 marker:text-rose-500">
                        ${listItems.map(item => `<li>${item}</li>`).join('')}
                    </ul>`
                    : '';

                return `
                    <div class="flex flex-col items-center text-center pt-1">
                        <img src="${imgSrc}" alt=""
                            onerror="this.style.display='none'"
                            class="w-40 h-32 object-contain mb-4 select-none">
                        <h3 class="text-base font-semibold text-slate-900">${title}</h3>
                        <p class="text-xs sm:text-sm text-slate-500 mt-1.5 leading-relaxed max-w-sm">${message}</p>
                        ${listHtml}
                    </div>
                `;
            },

            success(title, message) {
                return Swal.fire({
                    html: this.buildHtml(this.assets.success, title, message),
                    confirmButtonText: 'Mengerti',
                    buttonsStyling: false,
                    customClass: {
                        confirmButton: 'mt-2 px-6 py-2.5 rounded-lg bg-med-blue text-white text-sm font-medium hover:bg-med-blue-dark transition-colors',
                    },
                });
            },

            error(title, message, listItems = []) {
                return Swal.fire({
                    html: this.buildHtml(this.assets.error, title, message, listItems),
                    confirmButtonText: 'Periksa Kembali',
                    buttonsStyling: false,
                    customClass: {
                        confirmButton: 'mt-2 px-6 py-2.5 rounded-lg bg-slate-900 text-white text-sm font-medium hover:bg-slate-800 transition-colors',
                    },
                });
            },

            confirm(title, message, confirmText = 'Ya, Lanjutkan') {
                return Swal.fire({
                    html: this.buildHtml(this.assets.confirm, title, message),
                    showCancelButton: true,
                    reverseButtons: true,
                    confirmButtonText: confirmText,
                    cancelButtonText: 'Batal',
                    buttonsStyling: false,
                    customClass: {
                        actions: 'mt-4 gap-2.5',
                        confirmButton: 'px-5 py-2.5 rounded-lg bg-med-teal text-white text-sm font-medium hover:bg-med-teal-dark transition-colors',
                        cancelButton: 'px-5 py-2.5 rounded-lg border border-slate-200 bg-white text-slate-600 text-sm font-medium hover:bg-slate-50 transition-colors',
                    },
                });
            },

            maintenance(menuName) {
                return Swal.fire({
                    html: this.buildHtml(
                        this.assets.maintenance,
                        'Dalam Tahap Pengembangan',
                        `Modul <strong class="text-slate-800">${menuName}</strong> sedang dalam tahap pengembangan dan akan segera tersedia.`
                    ),
                    confirmButtonText: 'Mengerti',
                    buttonsStyling: false,
                    customClass: {
                        confirmButton: 'mt-2 px-6 py-2.5 rounded-lg bg-med-blue text-white text-sm font-medium hover:bg-med-blue-dark transition-colors',
                    },
                });
            },
        };

        document.addEventListener('DOMContentLoaded', () => {
            @if (session('success'))
                MedAlert.success('Berhasil', @json(session('success')));
            @endif

            @if (session('error'))
                MedAlert.error('Terjadi Kesalahan', @json(session('error')));
            @endif

            @if ($errors->any())
                MedAlert.error(
                    'Validasi Belum Lengkap',
                    'Mohon periksa kembali beberapa isian formulir berikut:',
                    @json($errors->all())
                );
            @endif
        });
    </script>

    @stack('scripts')
</body>
</html>