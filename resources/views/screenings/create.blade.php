@extends('layouts.app')

@section('title', 'Input Skrining Gizi Lanjut')

@section('content')
<div class="mb-7">
    <a href="{{ route('screenings.index') }}" class="inline-flex items-center gap-1.5 text-xs font-medium text-slate-500 hover:text-med-blue transition mb-2">
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
        </svg>
        Kembali ke Riwayat
    </a>
    <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Formulir Skrining Gizi Lanjut</h1>
    <p class="text-sm text-slate-500 mt-1">Lengkapi identitas pasien dan pilih jalur skrining sesuai kondisi klinis.</p>
</div>

<div x-data="screeningForm()" class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
    <form method="POST" action="{{ route('screenings.store') }}" class="lg:col-span-8 space-y-6">
        @csrf

        @if ($errors->any())
            <div class="rounded-2xl border border-rose-200 bg-rose-50/80 p-4 text-sm text-rose-800">
                <p class="font-semibold mb-1.5">Mohon periksa kembali isian berikut:</p>
                <ul class="list-disc pl-5 space-y-0.5 text-xs">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- SECTION 1: IDENTITAS PASIEN --}}
        <section class="bg-white rounded-2xl border border-slate-200/80 shadow-card p-6">
            <div class="flex items-center justify-between gap-2 pb-4 mb-5 border-b border-slate-100">
                <div class="flex items-center gap-2.5">
                    <span class="w-6 h-6 rounded-lg bg-med-blue-soft text-med-blue text-xs font-bold flex items-center justify-center">1</span>
                    <h2 class="text-sm font-semibold text-slate-900">Identitas Pasien & Waktu Skrining</h2>
                </div>
                <span x-show="lookupStatus" x-text="lookupStatus" x-cloak
                      class="text-[11px] font-semibold px-2.5 py-1 rounded-full bg-med-teal-soft text-med-teal-dark"></span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1.5">No. Rekam Medis *</label>
                    <input type="text" name="no_rm" x-model="noRm" @blur="lookupPatient()" required
                           placeholder="Contoh: 01234567"
                           class="w-full rounded-xl border border-slate-200 bg-slate-50/40 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:bg-white focus:border-med-blue focus:ring-2 focus:ring-med-blue/15 focus:outline-none transition">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1.5">Nama Lengkap Pasien *</label>
                    <input type="text" name="nama" x-model="nama" required
                           placeholder="Nama sesuai identitas RM"
                           class="w-full rounded-xl border border-slate-200 bg-slate-50/40 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:bg-white focus:border-med-blue focus:ring-2 focus:ring-med-blue/15 focus:outline-none transition">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1.5">Tanggal Lahir *</label>
                    <input type="date" name="tgl_lahir" x-model="tglLahir" required
                           class="w-full rounded-xl border border-slate-200 bg-slate-50/40 px-3.5 py-2.5 text-sm text-slate-900 focus:bg-white focus:border-med-blue focus:ring-2 focus:ring-med-blue/15 focus:outline-none transition">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1.5">Jenis Kelamin *</label>
                    <div class="grid grid-cols-2 gap-2.5">
                        <label class="flex items-center justify-center gap-2 rounded-xl border py-2.5 px-3 text-sm font-medium cursor-pointer transition"
                               :class="jenisKelamin === 'P' ? 'border-med-blue bg-med-blue-soft text-med-blue' : 'border-slate-200 text-slate-600 hover:bg-slate-50'">
                            <input type="radio" name="jenis_kelamin" value="P" x-model="jenisKelamin" class="accent-med-blue">
                            Perempuan
                        </label>
                        <label class="flex items-center justify-center gap-2 rounded-xl border py-2.5 px-3 text-sm font-medium cursor-pointer transition"
                               :class="jenisKelamin === 'L' ? 'border-med-blue bg-med-blue-soft text-med-blue' : 'border-slate-200 text-slate-600 hover:bg-slate-50'">
                            <input type="radio" name="jenis_kelamin" value="L" x-model="jenisKelamin" class="accent-med-blue">
                            Laki-Laki
                        </label>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1.5">Tanggal & Jam Skrining *</label>
                    <input type="datetime-local" name="screening_at"
                           value="{{ old('screening_at', now()->format('Y-m-d\TH:i')) }}" required
                           class="w-full rounded-xl border border-slate-200 bg-slate-50/40 px-3.5 py-2.5 text-sm text-slate-900 focus:bg-white focus:border-med-blue focus:ring-2 focus:ring-med-blue/15 focus:outline-none transition">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1.5">Nama Nutrisionis *</label>
                    <input type="text" name="nutritionist_name"
                           value="{{ old('nutritionist_name', auth()->user()->name ?? '') }}" required
                           placeholder="Nama terang petugas"
                           class="w-full rounded-xl border border-slate-200 bg-slate-50/40 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:bg-white focus:border-med-blue focus:ring-2 focus:ring-med-blue/15 focus:outline-none transition">
                </div>
            </div>

            <div x-show="jenisKelamin === 'L' && screeningType === 'obstetri'" x-cloak
                 class="mt-4 rounded-xl bg-amber-50 border border-amber-200/80 px-3.5 py-2.5 text-xs text-amber-800 flex items-center gap-2">
                <svg class="w-4 h-4 text-amber-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126z" />
                </svg>
                <span>Jenis kelamin tercatat <strong>Laki-Laki</strong>. Pastikan pemilihan jalur <strong>Obstetri / Kehamilan</strong> sudah benar.</span>
            </div>
        </section>

        {{-- SECTION 2: PILIH JALUR SKRINING --}}
        <section class="bg-white rounded-2xl border border-slate-200/80 shadow-card p-6">
            <div class="flex items-center gap-2.5 pb-4 mb-5 border-b border-slate-100">
                <span class="w-6 h-6 rounded-lg bg-med-blue-soft text-med-blue text-xs font-bold flex items-center justify-center">2</span>
                <div>
                    <h2 class="text-sm font-semibold text-slate-900">Pilih Salah Satu Jalur Skrining</h2>
                    <p class="text-xs text-slate-400">Menyesuaikan parameter klinis pada formulir RM-006n.3</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <label class="relative flex items-start gap-3 cursor-pointer rounded-xl border p-4 transition"
                       :class="screeningType === 'obstetri' ? 'border-med-blue bg-med-blue-soft/60 ring-1 ring-med-blue' : 'border-slate-200 hover:border-slate-300 hover:bg-slate-50/50'">
                    <input type="radio" name="screening_type" value="obstetri" x-model="screeningType" class="mt-0.5 accent-med-blue">
                    <div>
                        <div class="text-sm font-semibold text-slate-900">A. Obstetri / Kehamilan / Nifas</div>
                        <div class="text-xs text-slate-500 mt-1">4 parameter klinis Ya/Tidak • TTG bila Ya ≥ 1</div>
                    </div>
                </label>

                <label class="relative flex items-start gap-3 cursor-pointer rounded-xl border p-4 transition"
                       :class="screeningType === 'ginekologi_onkologi' ? 'border-med-teal bg-med-teal-soft/70 ring-1 ring-med-teal' : 'border-slate-200 hover:border-slate-300 hover:bg-slate-50/50'">
                    <input type="radio" name="screening_type" value="ginekologi_onkologi" x-model="screeningType" class="mt-0.5 accent-med-teal">
                    <div>
                        <div class="text-sm font-semibold text-slate-900">B. Ginekologi / Onkologi</div>
                        <div class="text-xs text-slate-500 mt-1">Skoring BB, asupan makan & diagnosis khusus</div>
                    </div>
                </label>
            </div>
        </section>

        {{-- JALUR A: OBSTETRI --}}
        <section x-show="screeningType === 'obstetri'" x-cloak class="bg-white rounded-2xl border border-slate-200/80 shadow-card p-6">
            <div class="flex items-center justify-between pb-4 mb-4 border-b border-slate-100">
                <h2 class="text-sm font-semibold text-slate-900">A. Parameter Obstetri / Kehamilan / Nifas</h2>
                <span class="text-[11px] font-medium px-2.5 py-1 rounded-full bg-med-blue-soft text-med-blue">Jalur A</span>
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
                    <div class="py-4 first:pt-1 last:pb-1">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <p class="text-sm text-slate-700 leading-relaxed">
                                <span class="font-semibold text-med-blue mr-1.5">{{ $q['no'] }}.</span>{{ $q['label'] }}
                            </p>
                            <div class="inline-flex rounded-xl border border-slate-200 p-1 bg-slate-50/70 shrink-0 self-start sm:self-center">
                                <label class="px-3.5 py-1.5 rounded-lg text-xs font-semibold cursor-pointer transition flex items-center gap-1.5"
                                       :class="{{ $q['model'] }} === '1' ? 'bg-med-blue text-white shadow-sm' : 'text-slate-600 hover:text-slate-900'">
                                    <input type="radio" name="{{ $q['field'] }}" value="1" x-model="{{ $q['model'] }}"
                                           :required="screeningType === 'obstetri'" class="sr-only">
                                    Ya
                                </label>
                                <label class="px-3.5 py-1.5 rounded-lg text-xs font-semibold cursor-pointer transition flex items-center gap-1.5"
                                       :class="{{ $q['model'] }} === '0' ? 'bg-white text-slate-800 shadow-sm ring-1 ring-slate-200' : 'text-slate-600 hover:text-slate-900'">
                                    <input type="radio" name="{{ $q['field'] }}" value="0" x-model="{{ $q['model'] }}"
                                           :required="screeningType === 'obstetri'" class="sr-only">
                                    Tidak
                                </label>
                            </div>
                        </div>

                        @if ($q['field'] === 'obs_metabolic_disorder')
                            <div x-show="obsQ2 === '1'" x-cloak class="mt-3 pl-5">
                                <label class="block text-xs font-medium text-slate-500 mb-1.5">Sebutkan jenis gangguan metabolisme:</label>
                                <input type="text" name="obs_metabolic_detail" value="{{ old('obs_metabolic_detail') }}"
                                       placeholder="Misal: DM Gestasional, Hipertiroid, Infeksi kronis..."
                                       class="w-full rounded-xl border border-slate-200 bg-slate-50/40 px-3.5 py-2 text-sm focus:bg-white focus:border-med-blue focus:ring-2 focus:ring-med-blue/15 focus:outline-none transition">
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </section>

        {{-- JALUR B: GINEKOLOGI / ONKOLOGI --}}
        <section x-show="screeningType === 'ginekologi_onkologi'" x-cloak class="bg-white rounded-2xl border border-slate-200/80 shadow-card p-6 space-y-6">
            <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                <h2 class="text-sm font-semibold text-slate-900">B. Parameter Ginekologi / Onkologi</h2>
                <span class="text-[11px] font-medium px-2.5 py-1 rounded-full bg-med-teal-soft text-med-teal-dark">Jalur B</span>
            </div>

            {{-- Poin 1 --}}
            <div>
                <p class="text-sm font-medium text-slate-800 mb-3">
                    <span class="font-semibold text-med-teal mr-1">1.</span> Apakah pasien mengalami penurunan berat badan yang tidak diinginkan dalam 6 bulan terakhir?
                </p>
                <div class="space-y-2 text-sm">
                    @php
                        $weightOptions = [
                            ['code' => 'none',        'label' => 'a. Tidak ada penurunan berat badan', 'score' => 0, 'indent' => false],
                            ['code' => 'unsure',      'label' => 'b. Tidak yakin / tidak tahu / terasa baju lebih longgar', 'score' => 2, 'indent' => false],
                            ['code' => 'loss_1_5',    'label' => 'c. Ya, turun 1–5 kg', 'score' => 1, 'indent' => true],
                            ['code' => 'loss_6_10',   'label' => 'c. Ya, turun 6–10 kg', 'score' => 2, 'indent' => true],
                            ['code' => 'loss_11_15',  'label' => 'c. Ya, turun 11–15 kg', 'score' => 3, 'indent' => true],
                            ['code' => 'loss_gt_15',  'label' => 'c. Ya, turun > 15 kg', 'score' => 4, 'indent' => true],
                            ['code' => 'loss_unsure', 'label' => 'c. Ya, tetapi tidak yakin penurunannya', 'score' => 2, 'indent' => true],
                        ];
                    @endphp

                    @foreach ($weightOptions as $opt)
                        <label class="flex items-center justify-between rounded-xl border px-4 py-2.5 cursor-pointer transition {{ $opt['indent'] ? 'sm:ml-5' : '' }}"
                               :class="gynWeightCode === '{{ $opt['code'] }}' ? 'border-med-teal bg-med-teal-soft/60 text-slate-900' : 'border-slate-200/90 text-slate-700 hover:bg-slate-50/70'">
                            <span class="flex items-center gap-2.5">
                                <input type="radio" name="gyn_weight_loss_code" value="{{ $opt['code'] }}"
                                       x-model="gynWeightCode"
                                       :required="screeningType === 'ginekologi_onkologi'" class="accent-med-teal">
                                <span>{{ $opt['label'] }}</span>
                            </span>
                            <span class="text-xs font-semibold px-2.5 py-0.5 rounded-lg tabular-nums"
                                  :class="gynWeightCode === '{{ $opt['code'] }}' ? 'bg-med-teal text-white' : 'bg-slate-100 text-slate-600'">
                                Skor {{ $opt['score'] }}
                            </span>
                        </label>
                    @endforeach
                </div>
            </div>

            {{-- Poin 2 --}}
            <div class="pt-5 border-t border-slate-100">
                <p class="text-sm font-medium text-slate-800 mb-3">
                    <span class="font-semibold text-med-teal mr-1">2.</span> Apakah asupan makan berkurang karena berkurangnya nafsu makan?
                </p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm">
                    <label class="flex items-center justify-between rounded-xl border px-4 py-2.5 cursor-pointer transition"
                           :class="gynReducedIntake === '0' ? 'border-med-teal bg-med-teal-soft/60' : 'border-slate-200 hover:bg-slate-50/70'">
                        <span class="flex items-center gap-2.5">
                            <input type="radio" name="gyn_reduced_intake" value="0" x-model="gynReducedIntake"
                                   :required="screeningType === 'ginekologi_onkologi'" class="accent-med-teal">
                            a. Tidak
                        </span>
                        <span class="text-xs font-semibold px-2.5 py-0.5 rounded-lg"
                              :class="gynReducedIntake === '0' ? 'bg-med-teal text-white' : 'bg-slate-100 text-slate-600'">Skor 0</span>
                    </label>
                    <label class="flex items-center justify-between rounded-xl border px-4 py-2.5 cursor-pointer transition"
                           :class="gynReducedIntake === '1' ? 'border-med-teal bg-med-teal-soft/60' : 'border-slate-200 hover:bg-slate-50/70'">
                        <span class="flex items-center gap-2.5">
                            <input type="radio" name="gyn_reduced_intake" value="1" x-model="gynReducedIntake"
                                   :required="screeningType === 'ginekologi_onkologi'" class="accent-med-teal">
                            b. Ya
                        </span>
                        <span class="text-xs font-semibold px-2.5 py-0.5 rounded-lg"
                              :class="gynReducedIntake === '1' ? 'bg-med-teal text-white' : 'bg-slate-100 text-slate-600'">Skor 1</span>
                    </label>
                </div>
            </div>

            {{-- Poin 3 --}}
            <div class="pt-5 border-t border-slate-100">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-3">
                    <p class="text-sm font-medium text-slate-800">
                        <span class="font-semibold text-med-teal mr-1">3.</span> Pasien dengan diagnosis khusus?
                    </p>
                    <div class="inline-flex rounded-xl border border-slate-200 p-1 bg-slate-50/70 self-start sm:self-center">
                        <label class="px-3.5 py-1.5 rounded-lg text-xs font-semibold cursor-pointer transition"
                               :class="gynHasSpecialDiag === '1' ? 'bg-med-teal text-white shadow-sm' : 'text-slate-600 hover:text-slate-900'">
                            <input type="radio" name="gyn_has_special_diagnosis" value="1" x-model="gynHasSpecialDiag"
                                   :required="screeningType === 'ginekologi_onkologi'" class="sr-only">
                            Ya
                        </label>
                        <label class="px-3.5 py-1.5 rounded-lg text-xs font-semibold cursor-pointer transition"
                               :class="gynHasSpecialDiag === '0' ? 'bg-white text-slate-800 shadow-sm ring-1 ring-slate-200' : 'text-slate-600 hover:text-slate-900'">
                            <input type="radio" name="gyn_has_special_diagnosis" value="0" x-model="gynHasSpecialDiag"
                                   :required="screeningType === 'ginekologi_onkologi'" class="sr-only">
                            Tidak
                        </label>
                    </div>
                </div>

                <div x-show="gynHasSpecialDiag === '1'" x-cloak class="rounded-xl bg-slate-50/80 border border-slate-200/80 p-4 space-y-3.5">
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5 text-sm">
                        @foreach ($specialDiagnosisOptions as $diag)
                            <label class="inline-flex items-center gap-2 text-slate-700 cursor-pointer hover:text-slate-900">
                                <input type="checkbox" name="gyn_special_diagnoses[]" value="{{ $diag }}"
                                       @checked(in_array($diag, old('gyn_special_diagnoses', [])))
                                       class="rounded border-slate-300 accent-med-teal">
                                <span>{{ $diag }}</span>
                            </label>
                        @endforeach
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-500 mb-1.5">Diagnosis khusus lain-lain (opsional):</label>
                        <input type="text" name="gyn_special_diagnosis_other" value="{{ old('gyn_special_diagnosis_other') }}"
                               placeholder="Sebutkan kondisi khusus lainnya..."
                               class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm focus:border-med-teal focus:ring-2 focus:ring-med-teal/15 focus:outline-none transition">
                    </div>
                </div>
            </div>
        </section>

        {{-- SECTION 3: STATUS PELAPORAN TTG --}}
        <section class="bg-white rounded-2xl border border-slate-200/80 shadow-card p-6">
            <div class="flex items-center gap-2.5 pb-4 mb-4 border-b border-slate-100">
                <span class="w-6 h-6 rounded-lg bg-med-blue-soft text-med-blue text-xs font-bold flex items-center justify-center">3</span>
                <h2 class="text-sm font-semibold text-slate-900">Status Pelaporan ke Tim Terapi Gizi (TTG)</h2>
            </div>

            <div class="flex flex-col sm:flex-row sm:items-center gap-4">
                <div class="inline-flex rounded-xl border border-slate-200 p-1 bg-slate-50/70 self-start">
                    <label class="px-3.5 py-1.5 rounded-lg text-xs font-semibold cursor-pointer transition"
                           :class="isReported === '0' ? 'bg-white text-slate-800 shadow-sm ring-1 ring-slate-200' : 'text-slate-600'">
                        <input type="radio" name="is_reported_to_ttg" value="0" x-model="isReported" class="sr-only">
                        Belum / Tidak
                    </label>
                    <label class="px-3.5 py-1.5 rounded-lg text-xs font-semibold cursor-pointer transition"
                           :class="isReported === '1' ? 'bg-med-teal text-white shadow-sm' : 'text-slate-600'">
                        <input type="radio" name="is_reported_to_ttg" value="1" x-model="isReported" class="sr-only">
                        Ya, Sudah Dilaporkan
                    </label>
                </div>

                <div x-show="isReported === '1'" x-cloak class="sm:ml-auto">
                    <input type="datetime-local" name="reported_to_ttg_at"
                           value="{{ old('reported_to_ttg_at', now()->format('Y-m-d\TH:i')) }}"
                           class="rounded-xl border border-slate-200 bg-slate-50/40 px-3.5 py-2 text-sm focus:bg-white focus:border-med-teal focus:ring-2 focus:ring-med-teal/15 focus:outline-none">
                </div>
            </div>
        </section>

        <div class="flex items-center justify-end gap-3 pt-1">
            <a href="{{ route('screenings.index') }}"
               class="px-5 py-2.5 rounded-xl border border-slate-200 bg-white text-sm font-medium text-slate-600 hover:bg-slate-50 transition">
                Batal
            </a>
            <button type="submit"
                    class="px-6 py-2.5 rounded-xl bg-med-blue text-white text-sm font-semibold hover:bg-med-blue-dark shadow-sm transition">
                Simpan Skrining Gizi
            </button>
        </div>
    </form>

    {{-- SIDEBAR RINGKASAN KLINIS REAL-TIME --}}
    <aside class="lg:col-span-4 lg:sticky lg:top-24">
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-card overflow-hidden">
            <div class="h-1.5 w-full" :class="needsTtg ? 'bg-rose-500' : 'bg-gradient-to-r from-med-blue to-med-teal'"></div>

            <div class="p-6">
                <div class="flex items-center justify-between mb-5">
                    <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Kesimpulan Klinis</span>
                    <span class="text-[11px] font-semibold px-2 py-0.5 rounded-md bg-slate-100 text-slate-600">Real-Time</span>
                </div>

                <div class="flex items-baseline justify-between mb-5 pb-5 border-b border-slate-100">
                    <div>
                        <div class="text-sm font-medium text-slate-600"
                             x-text="screeningType === 'obstetri' ? 'Total Jawaban Ya' : 'Total Skor'"></div>
                        <div class="text-xs text-slate-400 mt-0.5"
                             x-text="screeningType === 'obstetri' ? 'Ambang batas: ≥ 1' : 'Ambang batas: ≥ 2 atau Diag. Khusus'"></div>
                    </div>
                    <span class="text-4xl font-bold tabular-nums tracking-tight"
                          :class="needsTtg ? 'text-rose-600' : 'text-med-blue'"
                          x-text="computedScore"></span>
                </div>

                <div class="rounded-xl p-4 text-sm transition"
                     :class="needsTtg ? 'bg-rose-50/90 border border-rose-200/80 text-rose-800' : 'bg-med-teal-soft/80 border border-med-teal/25 text-med-teal-dark'">
                    <template x-if="needsTtg">
                        <div>
                            <div class="font-semibold flex items-center gap-1.5 mb-1">
                                <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                                Perlu Pengkajian Lanjut TTG
                            </div>
                            <p class="text-xs leading-relaxed opacity-90"
                               x-text="screeningType === 'obstetri'
                                   ? 'Terdeteksi ≥ 1 jawaban Ya pada parameter Obstetri. Lakukan pengkajian lanjut dan laporkan ke Tim Terapi Gizi.'
                                   : 'Total skor ≥ 2 dan/atau pasien memiliki diagnosis khusus. Lakukan pengkajian lanjut oleh Tim Terapi Gizi.'">
                            </p>
                        </div>
                    </template>
                    <template x-if="!needsTtg">
                        <div>
                            <div class="font-semibold flex items-center gap-1.5 mb-1">
                                <span class="w-2 h-2 rounded-full bg-med-teal"></span>
                                Risiko Gizi Rendah
                            </div>
                            <p class="text-xs leading-relaxed opacity-90">
                                Belum memenuhi kriteria rujukan Tim Terapi Gizi (TTG). Lanjutkan pemantauan gizi rutin.
                            </p>
                        </div>
                    </template>
                </div>

                <dl class="mt-5 pt-4 border-t border-slate-100 space-y-2 text-xs">
                    <div class="flex justify-between">
                        <dt class="text-slate-400">Kode Formulir</dt>
                        <dd class="font-medium text-slate-700">Rev.III/IX/2016/RM-006n.3</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-slate-400">Jalur Aktif</dt>
                        <dd class="font-medium text-slate-700"
                            x-text="screeningType === 'obstetri' ? 'A. Obstetri / Kehamilan' : 'B. Ginekologi / Onkologi'"></dd>
                    </div>
                </dl>
            </div>
        </div>
    </aside>
</div>

<script>
function screeningForm() {
    const scoreMap = {
        none: 0, unsure: 2, loss_1_5: 1, loss_6_10: 2,
        loss_11_15: 3, loss_gt_15: 4, loss_unsure: 2
    };

    return {
        noRm: @json(old('no_rm', '')),
        nama: @json(old('nama', '')),
        tglLahir: @json(old('tgl_lahir', '')),
        jenisKelamin: @json(old('jenis_kelamin', 'P')),
        lookupStatus: '',

        screeningType: @json(old('screening_type', 'obstetri')),
        obsQ1: @json(old('obs_reduced_intake', '0')),
        obsQ2: @json(old('obs_metabolic_disorder', '0')),
        obsQ3: @json(old('obs_abnormal_weight_gain', '0')),
        obsQ4: @json(old('obs_low_hb_hct', '0')),

        gynWeightCode: @json(old('gyn_weight_loss_code', 'none')),
        gynReducedIntake: @json(old('gyn_reduced_intake', '0')),
        gynHasSpecialDiag: @json(old('gyn_has_special_diagnosis', '0')),
        isReported: @json(old('is_reported_to_ttg', '0')),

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
                    this.jenisKelamin = data.jenis_kelamin;
                    this.lookupStatus = 'Data pasien ditemukan';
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
@endsection