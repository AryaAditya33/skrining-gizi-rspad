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
        [x-cloak] { display: none !important; }

        /* Custom Scrollbar Global (Vertikal Browser, Modal, & Horizontal Tabel) */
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

        /* SweetAlert2 Minimalist Override */
        .swal2-popup {
            font-family: 'Poppins', system-ui, sans-serif !important;
            border-radius: 1rem !important;
            border: 1px solid #e2e8f0 !important;
            padding: 1.75rem !important;
        }
        .swal2-backdrop-show {
            background: rgba(15, 23, 42, 0.45) !important;
            backdrop-filter: blur(2px);
        }
    </style>

    @stack('styles')
</head>
<body class="bg-[#F6F8FA] text-slate-800 font-sans antialiased min-h-screen">

    {{-- Top Navbar Full Width --}}
    <header class="bg-white border-b border-slate-200 sticky top-0 z-30 print:hidden">
        <div class="w-full px-5 sm:px-8 lg:px-10 h-16 flex items-center justify-between gap-4">
            <a href="{{ route('screenings.index') }}" class="flex items-center gap-3.5">
                <img src="{{ asset('images/logo-rspad.png') }}"
                     alt="Logo RSPAD Gatot Soebroto"
                     class="h-10 w-auto object-contain shrink-0"
                     onerror="this.style.display='none'; this.nextElementSibling.classList.remove('hidden');">
                <div class="hidden h-10 w-10 rounded-lg border border-slate-200 bg-slate-100 text-[10px] font-semibold text-slate-500 flex items-center justify-center text-center leading-tight">
                    LOGO
                </div>

                <div class="border-l border-slate-200 pl-3.5">
                    <div class="text-sm font-semibold text-slate-900 leading-tight">
                        RSPAD Gatot Soebroto
                    </div>
                    <div class="text-[11px] font-medium text-slate-500 mt-0.5">
                        Skrining Gizi Lanjut
                    </div>
                </div>
            </a>

            <div class="flex items-center gap-2.5">
                @hasSection('navbar-actions')
                    @yield('navbar-actions')
                @elseif (request()->routeIs('screenings.index'))
                    <button type="button"
                            onclick="window.dispatchEvent(new CustomEvent('open-screening-modal'))"
                            class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-medium bg-med-blue text-white hover:bg-med-blue-dark transition-colors">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                        <span>Skrining Baru</span>
                    </button>
                @else
                    <a href="{{ route('screenings.index') }}"
                       class="px-4 py-2 rounded-lg text-sm font-medium border border-slate-200 text-slate-700 hover:bg-slate-50 transition-colors">
                        Kembali ke Dashboard
                    </a>
                @endif
            </div>
        </div>
    </header>

    <main class="w-full px-5 sm:px-8 lg:px-10 py-7 print:p-0">
        @yield('content')
    </main>

    {{-- Global SweetAlert2 Helper dengan Ilustrasi unDraw --}}
    <script>
        const MedAlert = {
            assets: {
                success: @json(asset('images/undraw-success.svg')),
                error:   @json(asset('images/undraw-error.svg')),
                confirm: @json(asset('images/undraw-confirm.svg')),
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
            }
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