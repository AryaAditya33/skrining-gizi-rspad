@extends('layouts.app')

@section('title', 'Dashboard Skrining Gizi Lanjut')

@section('content')
<div x-data="screeningDashboard()"
     x-init="initClock()"
     @open-screening-modal.window="openModal()"
     @keydown.escape.window="closeModal()"
     x-effect="document.body.classList.toggle('overflow-hidden', modalOpen)">

    {{-- Header Halaman + Jam Real-Time WIB --}}
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl sm:text-2xl font-semibold text-slate-900 tracking-tight">
                Data Skrining Gizi Lanjut
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                Monitoring skrining gizi pasien kehamilan, obstetri, ginekologi, dan onkologi.
            </p>
        </div>

        <div class="inline-flex items-center gap-2 text-xs font-medium text-slate-600 bg-white border border-slate-200 rounded-lg px-3.5 py-2 self-start sm:self-auto tabular-nums">
            <svg class="w-4 h-4 text-med-blue shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span x-text="liveClockWib">Memuat waktu WIB...</span>
        </div>
    </div>

    {{-- KPI Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="bg-white rounded-xl border border-slate-200 p-5 flex items-center justify-between">
            <div>
                <p class="text-xs font-medium text-slate-500">Skrining Hari Ini</p>
                <p class="mt-1.5 text-3xl font-bold text-slate-900 tabular-nums">{{ $stats['today'] }}</p>
                <p class="mt-1 text-xs text-slate-400">Pasien terskrining hari ini</p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-slate-100 border border-slate-200/80 text-med-blue flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25z" />
                </svg>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5 flex items-center justify-between">
            <div>
                <p class="text-xs font-medium text-slate-500">Rujukan Tim Terapi Gizi</p>
                <p class="mt-1.5 text-3xl font-bold text-slate-900 tabular-nums">{{ $stats['needs_ttg'] }}</p>
                <p class="mt-1 text-xs text-slate-400">Memenuhi kriteria pengkajian lanjut</p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-slate-100 border border-slate-200/80 text-med-teal flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z" />
                </svg>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5 flex items-center justify-between">
            <div>
                <p class="text-xs font-medium text-slate-500">Belum Dilaporkan ke TTG</p>
                <p class="mt-1.5 text-3xl font-bold {{ $stats['pending_ttg'] > 0 ? 'text-rose-600' : 'text-slate-900' }} tabular-nums">{{ $stats['pending_ttg'] }}</p>
                <p class="mt-1 text-xs text-slate-400">Menunggu konfirmasi pelaporan</p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-slate-100 border border-slate-200/80 text-rose-600 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                </svg>
            </div>
        </div>
    </div>

    {{-- Table Card --}}
    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200 flex flex-col md:flex-row md:items-center justify-between gap-3">
            <form method="GET" action="{{ route('screenings.index') }}" class="flex flex-wrap items-center gap-2.5 w-full md:w-auto">
                <div class="relative flex-1 sm:flex-initial">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                    </svg>
                    <input type="text" name="search" value="{{ request('search') }}"
                           placeholder="Cari No. RM atau Nama Pasien..."
                           class="w-full sm:w-80 rounded-lg border border-slate-200 bg-slate-50/70 pl-10 pr-3.5 py-2 text-sm text-slate-800 placeholder:text-slate-400 focus:bg-white focus:border-med-blue focus:outline-none transition-colors">
                </div>

                <select name="filter" onchange="this.form.submit()"
                        class="rounded-lg border border-slate-200 bg-white px-3.5 py-2 text-sm text-slate-700 focus:border-med-blue focus:outline-none">
                    <option value="">Semua Status</option>
                    <option value="pending_ttg" @selected(request('filter') === 'pending_ttg')>Rujuk TTG (Belum Lapor)</option>
                    <option value="needs_ttg" @selected(request('filter') === 'needs_ttg')>Semua Rujuk TTG</option>
                </select>

                <button type="submit"
                        class="px-4 py-2 rounded-lg bg-slate-900 text-white text-sm font-medium hover:bg-slate-800 transition-colors">
                    Cari
                </button>

                @if (request()->hasAny(['search', 'filter']))
                    <a href="{{ route('screenings.index') }}" class="text-xs font-medium text-slate-500 hover:text-med-blue px-2">
                        Reset
                    </a>
                @endif
            </form>

            <div class="text-xs text-slate-500 tabular-nums">
                Total: <span class="font-semibold text-slate-800">{{ $screenings->total() }}</span> data
            </div>
        </div>

        {{-- Table Wrapper dengan Custom Scrollbar --}}
        <div class="overflow-x-auto custom-scrollbar pb-1">
            <table class="w-full text-sm text-left">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50/80 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                        <th class="px-5 py-3.5 whitespace-nowrap">Waktu Skrining</th>
                        <th class="px-5 py-3.5 whitespace-nowrap">Pasien</th>
                        <th class="px-5 py-3.5 whitespace-nowrap">Jalur Skrining</th>
                        <th class="px-5 py-3.5 whitespace-nowrap">Hasil Evaluasi</th>
                        <th class="px-5 py-3.5 whitespace-nowrap">Nutrisionis</th>
                        <th class="px-5 py-3.5 whitespace-nowrap">Pelaporan TTG</th>
                        <th class="px-5 py-3.5 text-right whitespace-nowrap">Dokumen</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($screenings as $item)
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="px-5 py-4 whitespace-nowrap tabular-nums">
                                <div class="font-medium text-slate-900">{{ $item->screening_at->timezone('Asia/Jakarta')->translatedFormat('d M Y') }}</div>
                                <div class="text-xs text-slate-400 mt-0.5">{{ $item->screening_at->timezone('Asia/Jakarta')->format('H:i') }} WIB</div>
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap">
                                <div class="font-semibold text-slate-900">{{ $item->patient->nama }}</div>
                                <div class="text-xs text-slate-500 mt-0.5 tabular-nums">
                                    RM {{ $item->patient->no_rm }}
                                    <span class="mx-1 text-slate-300">•</span>
                                    {{ $item->patient->jenis_kelamin === 'L' ? 'Laki-Laki' : 'Perempuan' }}
                                </div>
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap">
                                @if ($item->screening_type === 'obstetri')
                                    <span class="inline-flex items-center gap-1.5 rounded-md bg-med-blue-soft px-2.5 py-1 text-xs font-medium text-med-blue">
                                        <span class="w-1.5 h-1.5 rounded-full bg-med-blue"></span>
                                        Obstetri / Kehamilan
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 rounded-md bg-med-teal-soft px-2.5 py-1 text-xs font-medium text-med-teal-dark">
                                        <span class="w-1.5 h-1.5 rounded-full bg-med-teal"></span>
                                        Ginekologi / Onkologi
                                    </span>
                                @endif
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-2">
                                    @if ($item->needs_ttg_followup)
                                        <span class="inline-flex items-center rounded-md bg-rose-50 border border-rose-200 px-2.5 py-0.5 text-xs font-semibold text-rose-700">
                                            Rujuk TTG
                                        </span>
                                    @else
                                        <span class="inline-flex items-center rounded-md bg-med-teal-soft border border-med-teal/25 px-2.5 py-0.5 text-xs font-semibold text-med-teal-dark">
                                            Risiko Rendah
                                        </span>
                                    @endif
                                    <span class="text-xs font-medium text-slate-500 tabular-nums">
                                        {{ $item->screening_type === 'obstetri' ? $item->total_score . '/4' : 'Skor ' . $item->total_score }}
                                    </span>
                                </div>
                            </td>
                            <td class="px-5 py-4 text-xs font-medium text-slate-700 whitespace-nowrap">
                                {{ $item->nutritionist_name }}
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap">
                                @if ($item->is_reported_to_ttg)
                                    <div class="inline-flex items-center gap-1.5 text-xs font-medium text-med-teal-dark">
                                        <svg class="w-4 h-4 text-med-teal" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                        </svg>
                                        Sudah Dilaporkan
                                    </div>
                                    <div class="text-[11px] text-slate-400 mt-0.5 tabular-nums">
                                        {{ optional($item->reported_to_ttg_at)->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB
                                    </div>
                                @elseif ($item->needs_ttg_followup)
                                    <form method="POST"
                                          action="{{ route('screenings.report-ttg', $item) }}"
                                          @submit.prevent="confirmReportTtg($event.target, @js($item->patient->nama))">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                                class="text-xs font-medium px-3 py-1.5 rounded-lg bg-med-teal text-white hover:bg-med-teal-dark transition-colors">
                                            Tandai Lapor TTG
                                        </button>
                                    </form>
                                @else
                                    <span class="text-xs text-slate-400">Tidak Perlu</span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-right whitespace-nowrap">
                                <a href="{{ route('screenings.print', $item) }}"
                                   @click="handlePrint($event, {{ $item->needs_ttg_followup ? 'true' : 'false' }}, {{ $item->is_reported_to_ttg ? 'true' : 'false' }}, @js($item->patient->nama))"
                                   class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-slate-200 bg-white text-xs font-medium text-slate-700 hover:border-med-blue hover:text-med-blue transition-colors">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    Pratinjau & Cetak
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-16 text-center">
                                <div class="max-w-sm mx-auto flex flex-col items-center">
                                    <img src="{{ asset('images/undraw-empty.svg') }}"
                                         alt="Belum ada data skrining gizi"
                                         class="w-52 h-40 object-contain mb-5 select-none">

                                    <h3 class="text-sm font-semibold text-slate-800">
                                        Belum ada data skrining gizi
                                    </h3>
                                    <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
                                        Data skrining pasien akan muncul di sini. Mulai catat skrining gizi lanjut pertama untuk pasien baru.
                                    </p>
                                    <button type="button" @click="openModal()"
                                            class="mt-5 inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-med-blue text-white text-xs font-medium hover:bg-med-blue-dark transition-colors">
                                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                        </svg>
                                        Tambah Skrining Pertama
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($screenings->hasPages())
            <div class="px-5 py-4 border-t border-slate-200">
                {{ $screenings->links() }}
            </div>
        @endif
    </div>

    {{-- ===================================================================== --}}
    {{-- MODAL TAMBAH SKRINING GIZI LANJUT                                     --}}
    {{-- ===================================================================== --}}
    <div x-show="modalOpen" x-cloak class="fixed inset-0 z-50 overflow-hidden" role="dialog" aria-modal="true">
        <div x-show="modalOpen"
             x-transition:enter="ease-out duration-250"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             @click="closeModal()"
             class="fixed inset-0 bg-slate-900/45 backdrop-blur-[2px]"></div>

        <div class="fixed inset-0 flex items-center justify-center p-3 sm:p-6 pointer-events-none">
            <div x-show="modalOpen"
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-4 sm:scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave-end="opacity-0 translate-y-4 sm:scale-95"
                 class="pointer-events-auto bg-white w-full max-w-6xl max-h-[92vh] rounded-2xl border border-slate-200 shadow-2xl flex flex-col overflow-hidden">

                {{-- Modal Header --}}
                <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between bg-white shrink-0">
                    <div>
                        <h2 class="text-base sm:text-lg font-semibold text-slate-900">
                            Formulir Skrining Gizi Lanjut
                        </h2>
                        <p class="text-xs text-slate-500 mt-0.5">
                            Pasien Dengan Kehamilan • RSPAD Gatot Soebroto
                        </p>
                    </div>
                    <button type="button" @click="closeModal()"
                            class="w-9 h-9 rounded-lg border border-slate-200 text-slate-500 hover:bg-slate-100 hover:text-slate-800 flex items-center justify-center transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                {{-- Modal Scrollable Body --}}
                <form id="screening-create-form" method="POST" action="{{ route('screenings.store') }}" class="flex-1 overflow-y-auto custom-scrollbar bg-[#F8FAFC]">
                    @csrf

                    <div class="p-6 grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                        {{-- Kolom Kiri --}}
                        <div class="lg:col-span-8 space-y-5">

                            {{-- 1. Identitas Pasien --}}
                            <section class="bg-white rounded-xl border border-slate-200 p-5">
                                <div class="flex items-center justify-between gap-2 pb-3.5 mb-5 border-b border-slate-100">
                                    <div class="flex items-center gap-2.5">
                                        <span class="w-6 h-6 rounded-md bg-slate-900 text-white text-xs font-semibold flex items-center justify-center">1</span>
                                        <h3 class="text-sm font-semibold text-slate-900">Identitas Pasien & Waktu Skrining</h3>
                                    </div>
                                    <span x-show="lookupStatus" x-text="lookupStatus" x-cloak
                                          class="text-[11px] font-medium px-2.5 py-0.5 rounded-md bg-med-teal-soft text-med-teal-dark border border-med-teal/20"></span>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-4 gap-y-5">
                                    {{-- No. RM --}}
                                    <div class="relative">
                                        <input type="text" id="no_rm" name="no_rm" x-model="noRm" @blur="lookupPatient()" required placeholder=" "
                                               class="peer block w-full rounded-lg border border-slate-300 bg-white px-3.5 pt-3 pb-2.5 text-sm text-slate-900 focus:border-med-blue focus:ring-1 focus:ring-med-blue focus:outline-none transition-colors">
                                        <label for="no_rm"
                                               class="pointer-events-none absolute left-3 -top-2.5 bg-white px-1 text-[11px] font-medium text-slate-500 transition-all
                                                      peer-placeholder-shown:top-2.5 peer-placeholder-shown:text-sm peer-placeholder-shown:font-normal peer-placeholder-shown:text-slate-400
                                                      peer-focus:-top-2.5 peer-focus:text-[11px] peer-focus:font-medium peer-focus:text-med-blue">
                                            No. Rekam Medis *
                                        </label>
                                    </div>

                                    {{-- Nama Pasien --}}
                                    <div class="relative">
                                        <input type="text" id="nama" name="nama" x-model="nama" required placeholder=" "
                                               class="peer block w-full rounded-lg border border-slate-300 bg-white px-3.5 pt-3 pb-2.5 text-sm text-slate-900 focus:border-med-blue focus:ring-1 focus:ring-med-blue focus:outline-none transition-colors">
                                        <label for="nama"
                                               class="pointer-events-none absolute left-3 -top-2.5 bg-white px-1 text-[11px] font-medium text-slate-500 transition-all
                                                      peer-placeholder-shown:top-2.5 peer-placeholder-shown:text-sm peer-placeholder-shown:font-normal peer-placeholder-shown:text-slate-400
                                                      peer-focus:-top-2.5 peer-focus:text-[11px] peer-focus:font-medium peer-focus:text-med-blue">
                                            Nama Lengkap Pasien *
                                        </label>
                                    </div>

                                    {{-- Tanggal Lahir --}}
                                    <div class="relative">
                                        <input type="date" id="tgl_lahir" name="tgl_lahir" x-model="tglLahir" required
                                               class="peer block w-full rounded-lg border border-slate-300 bg-white px-3.5 pt-3 pb-2.5 text-sm text-slate-900 focus:border-med-blue focus:ring-1 focus:ring-med-blue focus:outline-none transition-colors">
                                        <label for="tgl_lahir"
                                               class="pointer-events-none absolute left-3 -top-2.5 bg-white px-1 text-[11px] font-medium text-slate-500 peer-focus:text-med-blue transition-colors">
                                            Tanggal Lahir *
                                        </label>
                                    </div>

                                    {{-- Jenis Kelamin (Default Perempuan, Laki-Laki Opsional) --}}
                                    <div class="relative">
                                        <div class="grid grid-cols-2 gap-1.5 rounded-lg border border-slate-300 bg-white p-1.5 pt-2">
                                            <label class="flex items-center justify-center rounded-md py-1.5 text-xs font-medium cursor-pointer transition-colors"
                                                   :class="jenisKelamin === 'P' ? 'bg-med-blue text-white' : 'text-slate-600 hover:bg-slate-100'">
                                                <input type="radio" name="jenis_kelamin" value="P" x-model="jenisKelamin" class="sr-only">
                                                Perempuan
                                            </label>
                                            <label class="flex items-center justify-center rounded-md py-1.5 text-xs font-medium cursor-pointer transition-colors"
                                                   :class="jenisKelamin === 'L' ? 'bg-med-blue text-white' : 'text-slate-600 hover:bg-slate-100'">
                                                <input type="radio" name="jenis_kelamin" value="L" x-model="jenisKelamin" class="sr-only">
                                                Laki-Laki
                                            </label>
                                        </div>
                                        <span class="pointer-events-none absolute left-3 -top-2.5 bg-white px-1 text-[11px] font-medium text-slate-500">
                                            Jenis Kelamin *
                                        </span>
                                    </div>

                                    {{-- Tanggal & Jam Skrining (Real-Time WIB) --}}
                                    <div class="relative">
                                        <input type="datetime-local" id="screening_at" name="screening_at"
                                               x-model="screeningAt" @input="manualScreeningTime = true" required
                                               class="peer block w-full rounded-lg border border-slate-300 bg-white px-3.5 pt-3 pb-2.5 text-sm text-slate-900 focus:border-med-blue focus:ring-1 focus:ring-med-blue focus:outline-none transition-colors tabular-nums">
                                        <label for="screening_at"
                                               class="pointer-events-none absolute left-3 -top-2.5 bg-white px-1 text-[11px] font-medium text-slate-500 peer-focus:text-med-blue transition-colors">
                                            Tanggal & Jam Skrining (WIB) *
                                        </label>
                                    </div>

                                    {{-- Nama Nutrisionis --}}
                                    <div class="relative">
                                        <input type="text" id="nutritionist_name" name="nutritionist_name"
                                               value="{{ old('nutritionist_name', auth()->user()->name ?? '') }}" required placeholder=" "
                                               class="peer block w-full rounded-lg border border-slate-300 bg-white px-3.5 pt-3 pb-2.5 text-sm text-slate-900 focus:border-med-blue focus:ring-1 focus:ring-med-blue focus:outline-none transition-colors">
                                        <label for="nutritionist_name"
                                               class="pointer-events-none absolute left-3 -top-2.5 bg-white px-1 text-[11px] font-medium text-slate-500 transition-all
                                                      peer-placeholder-shown:top-2.5 peer-placeholder-shown:text-sm peer-placeholder-shown:font-normal peer-placeholder-shown:text-slate-400
                                                      peer-focus:-top-2.5 peer-focus:text-[11px] peer-focus:font-medium peer-focus:text-med-blue">
                                            Nama Nutrisionis *
                                        </label>
                                    </div>
                                </div>

                                <div x-show="jenisKelamin === 'L' && screeningType === 'obstetri'" x-cloak
                                     class="mt-4 rounded-lg bg-amber-50 border border-amber-200 px-3.5 py-2.5 text-xs text-amber-800 flex items-center gap-2">
                                    <svg class="w-4 h-4 text-amber-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                                    </svg>
                                    <span>Pasien dipilih <strong>Laki-Laki</strong>. Pastikan pemilihan jalur <strong>Obstetri / Kehamilan</strong> memang sesuai.</span>
                                </div>
                            </section>

                            {{-- 2. Pilih Jalur Skrining --}}
                            <section class="bg-white rounded-xl border border-slate-200 p-5">
                                <div class="flex items-center gap-2.5 pb-3.5 mb-4 border-b border-slate-100">
                                    <span class="w-6 h-6 rounded-md bg-slate-900 text-white text-xs font-semibold flex items-center justify-center">2</span>
                                    <h3 class="text-sm font-semibold text-slate-900">Pilih Salah Satu Skrining Sesuai Kondisi Pasien</h3>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <label class="flex items-start gap-3 cursor-pointer rounded-xl border p-4 transition-colors"
                                           :class="screeningType === 'obstetri' ? 'border-med-blue bg-med-blue-soft/60' : 'border-slate-200 hover:bg-slate-50'">
                                        <input type="radio" name="screening_type" value="obstetri" x-model="screeningType" class="mt-0.5 accent-med-blue">
                                        <div>
                                            <div class="text-sm font-semibold text-slate-900">A. Obstetri / Kehamilan / Nifas</div>
                                            <div class="text-xs text-slate-500 mt-0.5">4 parameter Ya/Tidak • Rujuk TTG jika Ya ≥ 1</div>
                                        </div>
                                    </label>

                                    <label class="flex items-start gap-3 cursor-pointer rounded-xl border p-4 transition-colors"
                                           :class="screeningType === 'ginekologi_onkologi' ? 'border-med-teal bg-med-teal-soft/70' : 'border-slate-200 hover:bg-slate-50'">
                                        <input type="radio" name="screening_type" value="ginekologi_onkologi" x-model="screeningType" class="mt-0.5 accent-med-teal">
                                        <div>
                                            <div class="text-sm font-semibold text-slate-900">B. Ginekologi / Onkologi</div>
                                            <div class="text-xs text-slate-500 mt-0.5">Skoring BB, asupan makan & diagnosis khusus</div>
                                        </div>
                                    </label>
                                </div>
                            </section>

                            {{-- Jalur A: Obstetri --}}
                            <section x-show="screeningType === 'obstetri'" x-cloak class="bg-white rounded-xl border border-slate-200 p-5">
                                <div class="flex items-center justify-between pb-3.5 mb-3 border-b border-slate-100">
                                    <h3 class="text-sm font-semibold text-slate-900">A. Parameter Obstetri / Kehamilan / Nifas</h3>
                                    <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-md bg-med-blue text-white">Jalur A</span>
                                </div>

                                @php
                                    $obstetriQuestions = [
                                        ['field' => 'obs_reduced_intake', 'model' => 'obsQ1', 'no' => 1, 'label' => 'Apakah asupan makan berkurang karena nafsu makan berkurang?'],
                                        ['field' => 'obs_metabolic_disorder', 'model' => 'obsQ2', 'no' => 2, 'label' => 'Ada gangguan metabolisme (DM, gangguan fungsi tiroid, infeksi kronis, lain-lain)?'],
                                        ['field' => 'obs_abnormal_weight_gain', 'model' => 'obsQ3', 'no' => 3, 'label' => 'Ada pertambahan berat badan yang kurang atau lebih sesuai usia kehamilan?'],
                                        ['field' => 'obs_low_hb_hct', 'model' => 'obsQ4', 'no' => 4, 'label' => 'Nilai Hb < 10 g/dl atau HCT < 30%?'],
                                    ];
                                @endphp

                                <div class="divide-y divide-slate-100">
                                    @foreach ($obstetriQuestions as $q)
                                        <div class="py-3.5 first:pt-1 last:pb-1">
                                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                                <p class="text-xs sm:text-sm text-slate-700 leading-relaxed">
                                                    <span class="font-semibold text-slate-900 mr-1">{{ $q['no'] }}.</span>{{ $q['label'] }}
                                                </p>
                                                <div class="inline-flex rounded-lg border border-slate-200 p-0.5 bg-slate-100 shrink-0 self-start sm:self-center">
                                                    <label class="px-3.5 py-1.5 rounded-md text-xs font-medium cursor-pointer transition-colors"
                                                           :class="{{ $q['model'] }} === '1' ? 'bg-med-blue text-white' : 'text-slate-600 hover:text-slate-900'">
                                                        <input type="radio" name="{{ $q['field'] }}" value="1" x-model="{{ $q['model'] }}"
                                                               :required="screeningType === 'obstetri'" class="sr-only">
                                                        Ya
                                                    </label>
                                                    <label class="px-3.5 py-1.5 rounded-md text-xs font-medium cursor-pointer transition-colors"
                                                           :class="{{ $q['model'] }} === '0' ? 'bg-white text-slate-900 border border-slate-200/80' : 'text-slate-600 hover:text-slate-900'">
                                                        <input type="radio" name="{{ $q['field'] }}" value="0" x-model="{{ $q['model'] }}"
                                                               :required="screeningType === 'obstetri'" class="sr-only">
                                                        Tidak
                                                    </label>
                                                </div>
                                            </div>

                                            @if ($q['field'] === 'obs_metabolic_disorder')
                                                <div x-show="obsQ2 === '1'" x-cloak class="mt-4 pl-4">
                                                    <div class="relative">
                                                        <input type="text" id="obs_metabolic_detail" name="obs_metabolic_detail"
                                                               value="{{ old('obs_metabolic_detail') }}" placeholder=" "
                                                               class="peer block w-full rounded-lg border border-slate-300 bg-white px-3.5 pt-3 pb-2.5 text-sm text-slate-900 focus:border-med-blue focus:ring-1 focus:ring-med-blue focus:outline-none transition-colors">
                                                        <label for="obs_metabolic_detail"
                                                               class="pointer-events-none absolute left-3 -top-2.5 bg-white px-1 text-[11px] font-medium text-slate-500 transition-all
                                                                      peer-placeholder-shown:top-2.5 peer-placeholder-shown:text-sm peer-placeholder-shown:font-normal peer-placeholder-shown:text-slate-400
                                                                      peer-focus:-top-2.5 peer-focus:text-[11px] peer-focus:font-medium peer-focus:text-med-blue">
                                                            Sebutkan gangguan metabolisme (DM, tiroid, infeksi kronis, dll.)
                                                        </label>
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            </section>

                            {{-- Jalur B: Ginekologi / Onkologi --}}
                            <section x-show="screeningType === 'ginekologi_onkologi'" x-cloak class="bg-white rounded-xl border border-slate-200 p-5 space-y-5">
                                <div class="flex items-center justify-between pb-3.5 border-b border-slate-100">
                                    <h3 class="text-sm font-semibold text-slate-900">B. Parameter Ginekologi / Onkologi</h3>
                                    <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-md bg-med-teal text-white">Jalur B</span>
                                </div>

                                {{-- Poin 1 --}}
                                <div>
                                    <p class="text-xs sm:text-sm font-medium text-slate-800 mb-2.5">
                                        1. Apakah pasien mengalami penurunan berat badan yang tidak diinginkan dalam 6 bulan terakhir?
                                    </p>
                                    <div class="space-y-2 text-xs sm:text-sm">
                                        @php
                                            $weightOptions = [
                                                ['code' => 'none',        'label' => 'a. Tidak ada penurunan berat badan', 'score' => 0, 'indent' => false],
                                                ['code' => 'unsure',      'label' => 'b. Tidak yakin / tidak tahu / terasa baju lebih longgar', 'score' => 2, 'indent' => false],
                                                ['code' => 'loss_1_5',    'label' => 'c. Ya, turun 1–5 kg', 'score' => 1, 'indent' => true],
                                                ['code' => 'loss_6_10',   'label' => 'c. Ya, turun 6–10 kg', 'score' => 2, 'indent' => true],
                                                ['code' => 'loss_11_15',  'label' => 'c. Ya, turun 11–15 kg', 'score' => 3, 'indent' => true],
                                                ['code' => 'loss_gt_15',  'label' => 'c. Ya, turun > 15 kg', 'score' => 4, 'indent' => true],
                                                ['code' => 'loss_unsure', 'label' => 'c. Ya, tidak yakin penurunannya', 'score' => 2, 'indent' => true],
                                            ];
                                        @endphp

                                        @foreach ($weightOptions as $opt)
                                            <label class="flex items-center justify-between rounded-lg border px-3.5 py-2 cursor-pointer transition-colors {{ $opt['indent'] ? 'sm:ml-5' : '' }}"
                                                   :class="gynWeightCode === '{{ $opt['code'] }}' ? 'border-med-teal bg-med-teal-soft/70 text-slate-900' : 'border-slate-200 text-slate-700 hover:bg-slate-50'">
                                                <span class="flex items-center gap-2.5">
                                                    <input type="radio" name="gyn_weight_loss_code" value="{{ $opt['code'] }}"
                                                           x-model="gynWeightCode"
                                                           :required="screeningType === 'ginekologi_onkologi'" class="accent-med-teal">
                                                    <span>{{ $opt['label'] }}</span>
                                                </span>
                                                <span class="text-xs font-semibold px-2 py-0.5 rounded-md tabular-nums"
                                                      :class="gynWeightCode === '{{ $opt['code'] }}' ? 'bg-med-teal text-white' : 'bg-slate-100 text-slate-600'">
                                                    Skor {{ $opt['score'] }}
                                                </span>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>

                                {{-- Poin 2 --}}
                                <div class="pt-4 border-t border-slate-100">
                                    <p class="text-xs sm:text-sm font-medium text-slate-800 mb-2.5">
                                        2. Apakah asupan makan berkurang karena berkurangnya nafsu makan?
                                    </p>
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 text-xs sm:text-sm">
                                        <label class="flex items-center justify-between rounded-lg border px-3.5 py-2 cursor-pointer transition-colors"
                                               :class="gynReducedIntake === '0' ? 'border-med-teal bg-med-teal-soft/70' : 'border-slate-200 hover:bg-slate-50'">
                                            <span class="flex items-center gap-2.5">
                                                <input type="radio" name="gyn_reduced_intake" value="0" x-model="gynReducedIntake"
                                                       :required="screeningType === 'ginekologi_onkologi'" class="accent-med-teal">
                                                a. Tidak
                                            </span>
                                            <span class="text-xs font-semibold px-2 py-0.5 rounded-md"
                                                  :class="gynReducedIntake === '0' ? 'bg-med-teal text-white' : 'bg-slate-100 text-slate-600'">Skor 0</span>
                                        </label>
                                        <label class="flex items-center justify-between rounded-lg border px-3.5 py-2 cursor-pointer transition-colors"
                                               :class="gynReducedIntake === '1' ? 'border-med-teal bg-med-teal-soft/70' : 'border-slate-200 hover:bg-slate-50'">
                                            <span class="flex items-center gap-2.5">
                                                <input type="radio" name="gyn_reduced_intake" value="1" x-model="gynReducedIntake"
                                                       :required="screeningType === 'ginekologi_onkologi'" class="accent-med-teal">
                                                b. Ya
                                            </span>
                                            <span class="text-xs font-semibold px-2 py-0.5 rounded-md"
                                                  :class="gynReducedIntake === '1' ? 'bg-med-teal text-white' : 'bg-slate-100 text-slate-600'">Skor 1</span>
                                        </label>
                                    </div>
                                </div>

                                {{-- Poin 3 --}}
                                <div class="pt-4 border-t border-slate-100">
                                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 mb-3">
                                        <p class="text-xs sm:text-sm font-medium text-slate-800">3. Pasien dengan diagnosis khusus?</p>
                                        <div class="inline-flex rounded-lg border border-slate-200 p-0.5 bg-slate-100 self-start sm:self-center">
                                            <label class="px-3.5 py-1.5 rounded-md text-xs font-medium cursor-pointer transition-colors"
                                                   :class="gynHasSpecialDiag === '1' ? 'bg-med-teal text-white' : 'text-slate-600'">
                                                <input type="radio" name="gyn_has_special_diagnosis" value="1" x-model="gynHasSpecialDiag"
                                                       :required="screeningType === 'ginekologi_onkologi'" class="sr-only">
                                                Ya
                                            </label>
                                            <label class="px-3.5 py-1.5 rounded-md text-xs font-medium cursor-pointer transition-colors"
                                                   :class="gynHasSpecialDiag === '0' ? 'bg-white text-slate-900 border border-slate-200/80' : 'text-slate-600'">
                                                <input type="radio" name="gyn_has_special_diagnosis" value="0" x-model="gynHasSpecialDiag"
                                                       :required="screeningType === 'ginekologi_onkologi'" class="sr-only">
                                                Tidak
                                            </label>
                                        </div>
                                    </div>

                                    <div x-show="gynHasSpecialDiag === '1'" x-cloak class="rounded-lg bg-white border border-dashed border-slate-300 p-4 space-y-4">
                                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5 text-xs sm:text-sm">
                                            @foreach ($specialDiagnosisOptions as $diag)
                                                <label class="inline-flex items-center gap-2 text-slate-700 cursor-pointer">
                                                    <input type="checkbox" name="gyn_special_diagnoses[]" value="{{ $diag }}"
                                                           @checked(in_array($diag, old('gyn_special_diagnoses', [])))
                                                           class="rounded border-slate-300 accent-med-teal">
                                                    <span>{{ $diag }}</span>
                                                </label>
                                            @endforeach
                                        </div>

                                        <div class="relative pt-1">
                                            <input type="text" id="gyn_special_diagnosis_other" name="gyn_special_diagnosis_other"
                                                   value="{{ old('gyn_special_diagnosis_other') }}" placeholder=" "
                                                   class="peer block w-full rounded-lg border border-slate-300 bg-white px-3.5 pt-3 pb-2.5 text-sm text-slate-900 focus:border-med-teal focus:ring-1 focus:ring-med-teal focus:outline-none transition-colors">
                                            <label for="gyn_special_diagnosis_other"
                                                   class="pointer-events-none absolute left-3 -top-1.5 bg-white px-1 text-[11px] font-medium text-slate-500 transition-all
                                                          peer-placeholder-shown:top-3.5 peer-placeholder-shown:text-sm peer-placeholder-shown:font-normal peer-placeholder-shown:text-slate-400
                                                          peer-focus:-top-1.5 peer-focus:text-[11px] peer-focus:font-medium peer-focus:text-med-teal">
                                                Diagnosis khusus lain-lain (opsional)
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </section>

                            {{-- 3. Pelaporan TTG --}}
                            <section class="bg-white rounded-xl border border-slate-200 p-5">
                                <div class="flex items-center gap-2.5 pb-3.5 mb-4 border-b border-slate-100">
                                    <span class="w-6 h-6 rounded-md bg-slate-900 text-white text-xs font-semibold flex items-center justify-center">3</span>
                                    <h3 class="text-sm font-semibold text-slate-900">Status Pelaporan ke Tim Terapi Gizi (TTG)</h3>
                                </div>

                                <div class="flex flex-col sm:flex-row sm:items-center gap-4">
                                    <div class="inline-flex rounded-lg border border-slate-200 p-0.5 bg-slate-100 self-start">
                                        <label class="px-3.5 py-1.5 rounded-md text-xs font-medium cursor-pointer transition-colors"
                                               :class="isReported === '0' ? 'bg-white text-slate-900 border border-slate-200/80' : 'text-slate-600'">
                                            <input type="radio" name="is_reported_to_ttg" value="0" x-model="isReported" class="sr-only">
                                            Belum / Tidak
                                        </label>
                                        <label class="px-3.5 py-1.5 rounded-md text-xs font-medium cursor-pointer transition-colors"
                                               :class="isReported === '1' ? 'bg-med-teal text-white' : 'text-slate-600'">
                                            <input type="radio" name="is_reported_to_ttg" value="1" x-model="isReported" class="sr-only">
                                            Ya, Sudah Dilaporkan
                                        </label>
                                    </div>

                                    <div x-show="isReported === '1'" x-cloak class="relative sm:ml-auto sm:w-64">
                                        <input type="datetime-local" id="reported_to_ttg_at" name="reported_to_ttg_at"
                                               x-model="reportedAt" @input="manualReportTime = true"
                                               class="peer block w-full rounded-lg border border-slate-300 bg-white px-3.5 pt-3 pb-2.5 text-sm text-slate-900 focus:border-med-teal focus:ring-1 focus:ring-med-teal focus:outline-none tabular-nums">
                                        <label for="reported_to_ttg_at"
                                               class="pointer-events-none absolute left-3 -top-2.5 bg-white px-1 text-[11px] font-medium text-slate-500 peer-focus:text-med-teal">
                                            Waktu Pelaporan (WIB)
                                        </label>
                                    </div>
                                </div>
                            </section>
                        </div>

                        {{-- Kolom Kanan: Ringkasan Klinis --}}
                        <aside class="lg:col-span-4 lg:sticky lg:top-6">
                            <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
                                <div class="h-1 w-full" :class="needsTtg ? 'bg-rose-600' : 'bg-med-blue'"></div>
                                <div class="p-5">
                                    <div class="flex items-center justify-between mb-4">
                                        <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Ringkasan Klinis</span>
                                        <span class="text-[11px] font-medium px-2 py-0.5 rounded bg-slate-100 text-slate-600">Otomatis</span>
                                    </div>

                                    <div class="flex items-baseline justify-between pb-4 mb-4 border-b border-slate-100">
                                        <div>
                                            <div class="text-xs font-medium text-slate-600"
                                                 x-text="screeningType === 'obstetri' ? 'Indikator Terpenuhi' : 'Total Skor'"></div>
                                            <div class="text-[11px] text-slate-400 mt-0.5"
                                                 x-text="screeningType === 'obstetri' ? 'Ambang TTG: ≥ 1 indikator' : 'Ambang TTG: ≥ 2 / Diag. Khusus'"></div>
                                        </div>
                                        <span class="text-4xl font-bold tabular-nums"
                                              :class="needsTtg ? 'text-rose-600' : 'text-med-blue'"
                                              x-text="computedScore"></span>
                                    </div>

                                    <div class="rounded-lg p-3.5 text-xs border"
                                         :class="needsTtg ? 'bg-rose-50 border-rose-200 text-rose-800' : 'bg-med-teal-soft border-med-teal/25 text-med-teal-dark'">
                                        <template x-if="needsTtg">
                                            <div>
                                                <div class="font-semibold mb-1">Rujuk Pengkajian Lanjut TTG</div>
                                                <p class="leading-relaxed opacity-90"
                                                   x-text="screeningType === 'obstetri'
                                                       ? 'Jawaban Ya ≥ 1 pada parameter Obstetri. Lakukan pengkajian lanjut dan laporkan ke TTG.'
                                                       : 'Total skor ≥ 2 dan/atau pasien memiliki diagnosis khusus. Lakukan pengkajian lanjut oleh TTG.'">
                                                </p>
                                            </div>
                                        </template>
                                        <template x-if="!needsTtg">
                                            <div>
                                                <div class="font-semibold mb-1">Risiko Gizi Rendah</div>
                                                <p class="leading-relaxed opacity-90">
                                                    Belum memenuhi ambang batas rujukan Tim Terapi Gizi (TTG).
                                                </p>
                                            </div>
                                        </template>
                                    </div>

                                    <dl class="mt-4 pt-4 border-t border-slate-100 space-y-2 text-xs">
                                        <div class="flex justify-between gap-2">
                                            <dt class="text-slate-400">Jalur Aktif</dt>
                                            <dd class="font-medium text-slate-700"
                                                x-text="screeningType === 'obstetri' ? 'A. Obstetri' : 'B. Ginekologi/Onkologi'"></dd>
                                        </div>
                                    </dl>
                                </div>
                            </div>
                        </aside>
                    </div>
                </form>

                {{-- Modal Footer --}}
                <div class="px-6 py-4 border-t border-slate-200 bg-white flex items-center justify-end gap-2.5 shrink-0">
                    <button type="button" @click="closeModal()"
                            class="px-4 py-2 rounded-lg border border-slate-200 text-sm font-medium text-slate-600 hover:bg-slate-50 transition-colors">
                        Batal
                    </button>
                    <button type="submit" form="screening-create-form"
                            class="px-5 py-2 rounded-lg bg-med-blue text-white text-sm font-medium hover:bg-med-blue-dark transition-colors">
                        Simpan Skrining Gizi
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function getWibDateTimeLocal() {
    const parts = new Intl.DateTimeFormat('en-CA', {
        timeZone: 'Asia/Jakarta',
        year: 'numeric',
        month: '2-digit',
        day: '2-digit',
        hour: '2-digit',
        minute: '2-digit',
        hourCycle: 'h23',
    }).formatToParts(new Date());

    const map = Object.fromEntries(parts.map(p => [p.type, p.value]));
    const hour = map.hour === '24' ? '00' : map.hour;
    return `${map.year}-${map.month}-${map.day}T${hour}:${map.minute}`;
}

function formatWibClock() {
    const now = new Date();
    const dateStr = new Intl.DateTimeFormat('id-ID', {
        timeZone: 'Asia/Jakarta',
        weekday: 'long',
        day: '2-digit',
        month: 'long',
        year: 'numeric',
    }).format(now);

    const timeStr = new Intl.DateTimeFormat('id-ID', {
        timeZone: 'Asia/Jakarta',
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit',
        hourCycle: 'h23',
    }).format(now).replaceAll('.', ':');

    return `${dateStr} • ${timeStr} WIB`;
}

function screeningDashboard() {
    const scoreMap = {
        none: 0, unsure: 2, loss_1_5: 1, loss_6_10: 2,
        loss_11_15: 3, loss_gt_15: 4, loss_unsure: 2
    };

    const oldScreeningAt = @json(old('screening_at'));
    const oldReportedAt  = @json(old('reported_to_ttg_at'));

    return {
        modalOpen: @json($errors->any()),
        liveClockWib: formatWibClock(),

        noRm: @json(old('no_rm', '')),
        nama: @json(old('nama', '')),
        tglLahir: @json(old('tgl_lahir', '')),
        jenisKelamin: @json(old('jenis_kelamin', 'P')),
        lookupStatus: '',

        screeningAt: oldScreeningAt || getWibDateTimeLocal(),
        reportedAt: oldReportedAt || getWibDateTimeLocal(),
        manualScreeningTime: Boolean(oldScreeningAt),
        manualReportTime: Boolean(oldReportedAt),

        screeningType: @json(old('screening_type', 'obstetri')),
        obsQ1: @json(old('obs_reduced_intake', '0')),
        obsQ2: @json(old('obs_metabolic_disorder', '0')),
        obsQ3: @json(old('obs_abnormal_weight_gain', '0')),
        obsQ4: @json(old('obs_low_hb_hct', '0')),

        gynWeightCode: @json(old('gyn_weight_loss_code', 'none')),
        gynReducedIntake: @json(old('gyn_reduced_intake', '0')),
        gynHasSpecialDiag: @json(old('gyn_has_special_diagnosis', '0')),
        isReported: @json(old('is_reported_to_ttg', '0')),

        initClock() {
            setInterval(() => {
                this.liveClockWib = formatWibClock();
                const currentWib = getWibDateTimeLocal();
                if (!this.manualScreeningTime) this.screeningAt = currentWib;
                if (!this.manualReportTime) this.reportedAt = currentWib;
            }, 1000);
        },

        openModal() {
            const currentWib = getWibDateTimeLocal();
            if (!this.manualScreeningTime) this.screeningAt = currentWib;
            if (!this.manualReportTime) this.reportedAt = currentWib;
            this.modalOpen = true;
        },

        closeModal() {
            this.modalOpen = false;
        },

        confirmReportTtg(formEl, patientName) {
            MedAlert.confirm(
                'Konfirmasi Pelaporan TTG',
                `Tandai pasien <strong>${patientName}</strong> sudah dilaporkan ke Tim Terapi Gizi (TTG) pada waktu sekarang (WIB)?`,
                'Ya, Tandai Dilaporkan'
            ).then((result) => {
                if (result.isConfirmed) {
                    formEl.submit();
                }
            });
        },

        handlePrint(event, needsTtg, isReported, patientName) {
            if (!needsTtg || isReported) {
                return;
            }

            event.preventDefault();
            const previewUrl = event.currentTarget.href;

            MedAlert.confirm(
                'Belum Dilaporkan ke TTG',
                `Pasien <strong>${patientName}</strong> memerlukan pengkajian lanjut TTG, namun status pelaporannya masih <strong>belum dilaporkan</strong>. Lanjutkan ke pratinjau cetak sekarang?`,
                'Tetap Buka Pratinjau'
            ).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = previewUrl;
                }
            });
        },

        get computedScore() {
            if (this.screeningType === 'obstetri') {
                return [this.obsQ1, this.obsQ2, this.obsQ3, this.obsQ4]
                    .filter(v => v === '1').length;
            }
            const wScore = scoreMap[this.gynWeightCode] ?? 0;
            const iScore = this.gynReducedIntake === '1' ? 1 : 0;
            return wScore + iScore;
        },

        get needsTtg() {
            if (this.screeningType === 'obstetri') {
                return this.computedScore >= 1;
            }
            return this.computedScore >= 2 || this.gynHasSpecialDiag === '1';
        },

        async lookupPatient() {
            if (!this.noRm.trim()) return;
            this.lookupStatus = 'Mencari RM...';
            try {
                const res = await fetch(`{{ route('patients.lookup') }}?no_rm=${encodeURIComponent(this.noRm.trim())}`);
                const data = await res.json();
                if (data.found) {
                    this.nama = data.nama;
                    this.tglLahir = data.tgl_lahir;
                    this.jenisKelamin = data.jenis_kelamin || 'P';
                    this.lookupStatus = 'Pasien ditemukan';
                } else {
                    this.lookupStatus = 'Pasien baru';
                }
            } catch {
                this.lookupStatus = '';
            }
        }
    };
}
</script>
@endpush