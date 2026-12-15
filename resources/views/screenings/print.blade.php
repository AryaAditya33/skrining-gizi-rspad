@extends('layouts.app')

@section('title', 'Pratinjau Dokumen — ' . $screening->patient->no_rm)

@section('navbar-actions')
    <a href="{{ route('screenings.index') }}"
       class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg text-sm font-medium border border-slate-200 bg-white text-slate-700 hover:bg-slate-50 transition-colors">
        <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
        </svg>
        <span>Kembali</span>
    </a>

    <button type="button"
            onclick="window.print()"
            class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-medium bg-med-blue text-white hover:bg-med-blue-dark transition-colors">
        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0l.229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-1.913-.247M6.34 18H5.25A2.25 2.25 0 013 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 011.913-.247m10.5 0a48.536 48.536 0 00-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5z" />
        </svg>
        <span>Cetak / Simpan PDF</span>
    </button>
@endsection

@push('styles')
<style>
    @page {
        size: A4 portrait;
        margin: 14mm 15mm;
    }

    .rm-paper {
        font-family: Arial, Helvetica, sans-serif;
        font-size: 11px;
        line-height: 1.4;
        color: #000000;
        background: #ffffff;
        width: 210mm;
        min-width: 210mm;
        min-height: 297mm;
        padding: 15mm 16mm;
        box-sizing: border-box;
    }

    .rm-kop {
        font-size: 10px;
        font-weight: 700;
        line-height: 1.35;
        margin-bottom: 6px;
        display: inline-block;
        text-align: center;
    }

    .rm-table {
        width: 100%;
        border-collapse: collapse;
        table-layout: fixed;
    }

    .rm-table th,
    .rm-table td {
        border: 1px solid #000000;
        padding: 4.5px 7px;
        vertical-align: top;
        color: #000000;
    }

    .rm-table thead th {
        font-weight: 700;
        text-align: center;
        background: #ffffff;
    }

    .rm-title-cell {
        text-align: center;
        vertical-align: middle !important;
        width: 42%;
    }

    .rm-title-main {
        font-size: 13px;
        font-weight: 700;
        letter-spacing: 0.2px;
    }

    .rm-title-sub {
        font-size: 11px;
        font-weight: 400;
        margin-top: 2px;
    }

    .rm-meta-table {
        width: 100%;
        border-collapse: collapse;
    }

    .rm-meta-table td {
        border: none !important;
        padding: 2px 0 !important;
        vertical-align: middle;
        line-height: 1.35;
    }

    .rm-meta-label {
        width: 58px;
        white-space: nowrap;
    }

    .rm-meta-colon {
        width: 10px;
        text-align: center;
    }

    .rm-datetime-table {
        width: 100%;
        border-collapse: collapse;
    }

    .rm-datetime-table td {
        border: none !important;
        padding: 0 !important;
        vertical-align: middle;
    }

    .rm-box {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 11px;
        height: 11px;
        border: 1px solid #000000;
        font-size: 9px;
        font-weight: 700;
        line-height: 1;
        margin-right: 3px;
        vertical-align: middle;
        position: relative;
        top: -0.5px;
    }

    .rm-circle {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 18px;
        height: 18px;
        border: 1.5px solid #000000;
        border-radius: 9999px;
        font-weight: 700;
        line-height: 1;
    }

    .rm-section-title {
        font-weight: 700;
        margin: 12px 0 3px;
    }

    .rm-sign-wrap {
        margin-top: 30px;
        display: flex;
        justify-content: flex-end;
    }

    .rm-sign-box {
        width: 205px;
        text-align: center;
    }

    .rm-sign-space {
        height: 54px;
    }

    @media print {
        html,
        body {
            background: #ffffff !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        .rm-paper {
            width: 100% !important;
            min-width: 0 !important;
            min-height: auto !important;
            padding: 0 !important;
            margin: 0 !important;
            border: none !important;
            box-shadow: none !important;
        }
    }
</style>
@endpush

@section('content')
@php
    $isA = $screening->screening_type === 'obstetri';
    $isB = $screening->screening_type === 'ginekologi_onkologi';
    $diagList = $screening->gyn_special_diagnoses ?? [];
    $screeningAtWib = $screening->screening_at->timezone('Asia/Jakarta');
    $reportedAtWib = optional($screening->reported_to_ttg_at)->timezone('Asia/Jakarta');
@endphp

<div class="flex flex-col 2xl:flex-row gap-6 items-start print:block">

    <aside class="w-full 2xl:w-[310px] 2xl:shrink-0 2xl:sticky 2xl:top-24 print:hidden">
        <div class="grid grid-cols-1 md:grid-cols-12 2xl:grid-cols-1 gap-4">

            <div class="md:col-span-8 2xl:col-span-1 bg-white rounded-xl border border-slate-200 overflow-hidden flex flex-col">
                <div class="px-5 py-3.5 border-b border-slate-200 bg-white flex items-center justify-between gap-3">
                    <div class="flex items-center gap-2 min-w-0">
                        <svg class="w-4 h-4 text-med-blue shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                        </svg>
                        <h2 class="text-xs font-semibold text-slate-800 truncate">Data Skrining Gizi Lanjut</h2>
                    </div>
                    <span class="text-[11px] font-medium text-slate-400 shrink-0">Format A4</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-12 2xl:grid-cols-1 flex-1">
                    <div class="sm:col-span-5 2xl:col-span-1 p-5 bg-slate-50/70 border-b sm:border-b-0 sm:border-r 2xl:border-r-0 2xl:border-b border-slate-200 flex flex-col justify-center">
                        <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">No. Rekam Medis</span>
                        <div class="mt-1 text-xl font-bold text-med-blue tracking-tight tabular-nums">
                            {{ $screening->patient->no_rm }}
                        </div>

                        <div class="mt-3 pt-3 border-t border-slate-200/80">
                            <div class="text-sm font-semibold text-slate-900 leading-snug">
                                {{ $screening->patient->nama }}
                            </div>
                            <div class="mt-1 text-xs text-slate-500 tabular-nums">
                                {{ $screening->patient->jenis_kelamin === 'L' ? 'Laki-Laki' : 'Perempuan' }}
                                <span class="mx-1.5 text-slate-300">•</span>
                                Lahir {{ $screening->patient->tgl_lahir->format('d/m/Y') }}
                            </div>
                        </div>
                    </div>

                    <dl class="sm:col-span-7 2xl:col-span-1 px-5 py-2 divide-y divide-slate-100 text-xs flex flex-col justify-center">
                        <div class="py-3 flex items-baseline justify-between gap-3">
                            <dt class="text-slate-500 shrink-0">Jalur Skrining</dt>
                            <dd class="text-right font-semibold {{ $isA ? 'text-med-blue' : 'text-med-teal-dark' }}">
                                {{ $isA ? 'Obstetri / Kehamilan' : 'Ginekologi / Onkologi' }}
                            </dd>
                        </div>

                        <div class="py-3 flex items-baseline justify-between gap-3">
                            <dt class="text-slate-500 shrink-0">Hasil Evaluasi</dt>
                            <dd class="text-right">
                                <span class="font-semibold {{ $screening->needs_ttg_followup ? 'text-rose-600' : 'text-med-teal-dark' }}">
                                    {{ $screening->needs_ttg_followup ? 'Rujuk TTG' : 'Risiko Rendah' }}
                                </span>
                                <span class="text-slate-400 font-medium tabular-nums ml-1">
                                    ({{ $isA ? $screening->total_score . '/4' : 'Skor ' . $screening->total_score }})
                                </span>
                            </dd>
                        </div>

                        <div class="py-3 flex items-baseline justify-between gap-3">
                            <dt class="text-slate-500 shrink-0">Nutrisionis</dt>
                            <dd class="text-right font-medium text-slate-800">
                                {{ $screening->nutritionist_name }}
                            </dd>
                        </div>

                        <div class="py-3 flex items-baseline justify-between gap-3">
                            <dt class="text-slate-500 shrink-0">Waktu Skrining</dt>
                            <dd class="text-right font-medium text-slate-800 tabular-nums">
                                {{ $screeningAtWib->format('d/m/Y, H:i') }} WIB
                            </dd>
                        </div>
                    </dl>
                </div>
            </div>

            <div class="md:col-span-4 2xl:col-span-1 flex flex-col gap-4">
                <div class="bg-white rounded-xl border border-slate-200 p-5 flex-1 flex flex-col justify-between">
                    <div>
                        <h2 class="text-[11px] font-semibold uppercase tracking-wider text-slate-400 mb-2.5">Status Pelaporan TTG</h2>

                        @if ($screening->is_reported_to_ttg)
                            <div class="text-xs font-semibold text-med-teal-dark">Sudah Dilaporkan</div>
                            <div class="mt-0.5 text-xs text-slate-500 tabular-nums">
                                {{ $reportedAtWib?->format('d/m/Y, H:i') }} WIB
                            </div>
                        @elseif ($screening->needs_ttg_followup)
                            <div class="text-xs font-semibold text-rose-600">Belum Dilaporkan</div>
                            <p class="mt-1 text-xs text-slate-500 leading-relaxed">
                                Dokumen tetap dapat dicetak, atau tandai sudah dilaporkan agar centang "Ya" langsung terisi di surat.
                            </p>
                        @else
                            <div class="text-xs font-medium text-slate-600">Tidak Memerlukan Rujukan TTG</div>
                        @endif
                    </div>

                    @if ($screening->needs_ttg_followup && ! $screening->is_reported_to_ttg)
                        <form method="POST"
                              action="{{ route('screenings.report-ttg', $screening) }}"
                              onsubmit="event.preventDefault(); confirmPreviewReport(this, @js($screening->patient->nama));"
                              class="mt-4">
                            @csrf
                            @method('PATCH')
                            <button type="submit"
                                    class="w-full px-4 py-2 rounded-lg bg-med-teal text-white text-xs font-medium hover:bg-med-teal-dark transition-colors">
                                Tandai Sudah Dilaporkan
                            </button>
                        </form>
                    @endif
                </div>

                <div class="bg-white rounded-xl border border-slate-200 px-4 py-3 text-xs text-slate-500 leading-relaxed">
                    <span class="font-semibold text-slate-700">Tips Cetak:</span> Gunakan ukuran <strong>A4 Portrait</strong> dan matikan <em>Headers and Footers</em> pada dialog cetak browser.
                </div>
            </div>

        </div>
    </aside>

    <section class="w-full flex-1 min-w-0 print:w-full">
        <div class="bg-slate-200/70 rounded-2xl border border-slate-200 p-4 sm:p-6 overflow-x-auto custom-scrollbar print:bg-transparent print:border-0 print:p-0 print:overflow-visible">
            <div class="rm-paper mx-auto border border-slate-300 shadow-sm print:border-0 print:shadow-none">

                <div class="rm-kop">
                    MARKAS BESAR TNI ANGKATAN DARAT<br>
                    RSPAD GATOT SOEBROTO
                </div>

                <table class="rm-table">
                    <tr>
                        <td class="rm-title-cell">
                            <div class="rm-title-main">SKRINING GIZI LANJUT</div>
                            <div class="rm-title-sub">(PASIEN DENGAN KEHAMILAN)</div>
                        </td>
                        <td style="padding: 5px 8px;">
                            <table class="rm-meta-table">
                                <tr>
                                    <td class="rm-meta-label">Nama</td>
                                    <td class="rm-meta-colon">:</td>
                                    <td><strong>{{ $screening->patient->nama }}</strong></td>
                                </tr>
                                <tr>
                                    <td class="rm-meta-label">No. RM</td>
                                    <td class="rm-meta-colon">:</td>
                                    <td><strong>{{ $screening->patient->no_rm }}</strong></td>
                                </tr>
                                <tr>
                                    <td class="rm-meta-label">Tgl. Lahir</td>
                                    <td class="rm-meta-colon">:</td>
                                    <td>
                                        <span style="display:inline-block; min-width:74px;">{{ $screening->patient->tgl_lahir->format('d/m/Y') }}</span>
                                        <span style="white-space:nowrap; margin-left:6px;">
                                            <span class="rm-box">{{ $screening->patient->jenis_kelamin === 'L' ? '✓' : '' }}</span>Laki-Laki
                                        </span>
                                        <span style="white-space:nowrap; margin-left:8px;">
                                            <span class="rm-box">{{ $screening->patient->jenis_kelamin === 'P' ? '✓' : '' }}</span>Perempuan
                                        </span>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2" style="padding: 4px 8px;">
                            <table class="rm-datetime-table">
                                <tr>
                                    <td style="width: 34%;">Tgl : <strong>{{ $screeningAtWib->format('d/m/Y') }}</strong></td>
                                    <td>Jam : <strong>{{ $screeningAtWib->format('H:i') }} WIB</strong></td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>

                <p style="font-weight:700; margin: 11px 0 4px;">
                    Pilih Salah Satu Skrining gizi sesuai kondisi pasien
                </p>

                <div class="rm-section-title">
                    A. <span class="rm-box">{{ $isA ? '✓' : '' }}</span> Skrining gizi untuk pasien dengan masalah obstetri/ Kehamilan/Nifas :
                </div>
                <div style="margin-bottom: 5px; font-weight:700;">
                    Beri tanda ceklist (√) sesuai dengan jawaban
                </div>

                <table class="rm-table">
                    <thead>
                        <tr>
                            <th style="width: 6%;">No</th>
                            <th style="width: 70%;">Parameter</th>
                            <th style="width: 24%;">Penilaian</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td style="text-align:center;">1.</td>
                            <td>Apakah asupan makan berkurang karena nafsu makan berkurang ?</td>
                            <td style="white-space:nowrap;">
                                <span class="rm-box">{{ $isA && $screening->obs_reduced_intake ? '✓' : '' }}</span>Ya
                                <span style="margin-left:16px;"><span class="rm-box">{{ $isA && !$screening->obs_reduced_intake ? '✓' : '' }}</span>Tidak</span>
                            </td>
                        </tr>
                        <tr>
                            <td style="text-align:center;">2.</td>
                            <td>
                                Ada gangguan metabolisme<br>
                                (DM, gangguan fungsi tiroid, infeksi kronis, lain-lain (sebutkan))
                                <u>{{ $isA && $screening->obs_metabolic_detail ? $screening->obs_metabolic_detail : '..........................' }}</u>
                            </td>
                            <td style="white-space:nowrap;">
                                <span class="rm-box">{{ $isA && $screening->obs_metabolic_disorder ? '✓' : '' }}</span>Ya
                                <span style="margin-left:16px;"><span class="rm-box">{{ $isA && !$screening->obs_metabolic_disorder ? '✓' : '' }}</span>Tidak</span>
                            </td>
                        </tr>
                        <tr>
                            <td style="text-align:center;">3.</td>
                            <td>Ada pertambahan berat badan yang kurang atau lebih sesuai usia kehamilan</td>
                            <td style="white-space:nowrap;">
                                <span class="rm-box">{{ $isA && $screening->obs_abnormal_weight_gain ? '✓' : '' }}</span>Ya
                                <span style="margin-left:16px;"><span class="rm-box">{{ $isA && !$screening->obs_abnormal_weight_gain ? '✓' : '' }}</span>Tidak</span>
                            </td>
                        </tr>
                        <tr>
                            <td style="text-align:center;">4.</td>
                            <td>Nilai Hb &lt; 10 g/dl atau HCT &lt; 30%</td>
                            <td style="white-space:nowrap;">
                                <span class="rm-box">{{ $isA && $screening->obs_low_hb_hct ? '✓' : '' }}</span>Ya
                                <span style="margin-left:16px;"><span class="rm-box">{{ $isA && !$screening->obs_low_hb_hct ? '✓' : '' }}</span>Tidak</span>
                            </td>
                        </tr>
                    </tbody>
                </table>

                <div style="margin-top: 5px; line-height: 1.55;">
                    <strong>Bila jawaban ya ≥ 1 dilakukan pengkajian lanjut oleh Tim Terapi Gizi (TTG) .</strong><br>
                    Sudah dilaporkan ke Tim Terapi Gizi :
                    <span style="margin-left:4px;"><span class="rm-box">{{ $isA && !$screening->is_reported_to_ttg ? '✓' : '' }}</span>Tidak</span>
                    <span style="margin-left:10px;"><span class="rm-box">{{ $isA && $screening->is_reported_to_ttg ? '✓' : '' }}</span>Ya</span>,
                    tanggal &amp; jam :
                    <u>{{ $isA && $reportedAtWib ? $reportedAtWib->format('d/m/Y H:i') . ' WIB' : '..........................' }}</u>
                </div>

                <div class="rm-section-title" style="margin-top: 15px;">
                    B. <span class="rm-box">{{ $isB ? '✓' : '' }}</span> Skrining gizi untuk pasien dengan masalah Ginekologi/Onkologi:
                </div>
                <div style="margin-bottom: 5px; font-weight:700;">
                    (Lingkari skor sesuai dengan jawaban, total skor adalah jumlah skor yang dilingkari)
                </div>

                <table class="rm-table">
                    <thead>
                        <tr>
                            <th style="width: 6%;">No</th>
                            <th style="width: 78%;">Parameter</th>
                            <th style="width: 16%;">Skor</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td rowspan="9" style="text-align:center;">1.</td>
                            <td colspan="2">Apakah pasien mengalami penurunan berat badan yang tidak diinginkan dalam 6 bulan terakhir ?</td>
                        </tr>
                        <tr>
                            <td>a. Tidak ada penurunan berat badan</td>
                            <td style="text-align:center;"><span class="{{ $isB && $screening->gyn_weight_loss_code === 'none' ? 'rm-circle' : '' }}">0</span></td>
                        </tr>
                        <tr>
                            <td>b. Tidak yakin / tidak tahu / terasa baju lebih longgar</td>
                            <td style="text-align:center;"><span class="{{ $isB && $screening->gyn_weight_loss_code === 'unsure' ? 'rm-circle' : '' }}">2</span></td>
                        </tr>
                        <tr>
                            <td>c. Jika ya, berapa penurunan berat badan tersebut</td>
                            <td></td>
                        </tr>
                        @php
                            $subWeightRows = [
                                ['code' => 'loss_1_5', 'label' => '1-5 kg', 'score' => 1],
                                ['code' => 'loss_6_10', 'label' => '6-10 kg', 'score' => 2],
                                ['code' => 'loss_11_15', 'label' => '11-15 kg', 'score' => 3],
                                ['code' => 'loss_gt_15', 'label' => '>15 kg', 'score' => 4],
                                ['code' => 'loss_unsure', 'label' => 'Tidak yakin penurunannya', 'score' => 2],
                            ];
                        @endphp
                        @foreach ($subWeightRows as $row)
                            <tr>
                                <td style="padding-left: 22px;">{{ $row['label'] }}</td>
                                <td style="text-align:center;">
                                    <span class="{{ $isB && $screening->gyn_weight_loss_code === $row['code'] ? 'rm-circle' : '' }}">{{ $row['score'] }}</span>
                                </td>
                            </tr>
                        @endforeach

                        <tr>
                            <td rowspan="3" style="text-align:center;">2.</td>
                            <td colspan="2">Apakah asupan makan berkurang karena berkurangnya nafsu makan?</td>
                        </tr>
                        <tr>
                            <td>a. Tidak</td>
                            <td style="text-align:center;"><span class="{{ $isB && !$screening->gyn_reduced_intake ? 'rm-circle' : '' }}">0</span></td>
                        </tr>
                        <tr>
                            <td>b. Ya</td>
                            <td style="text-align:center;"><span class="{{ $isB && $screening->gyn_reduced_intake ? 'rm-circle' : '' }}">1</span></td>
                        </tr>
                        <tr>
                            <td colspan="2" style="text-align:right; font-weight:700;">Total skor</td>
                            <td style="text-align:center; font-weight:700;">{{ $isB ? $screening->total_score : '' }}</td>
                        </tr>
                        <tr>
                            <td colspan="3" style="line-height: 1.65;">
                                3. Pasien dengan diagnosis khusus :
                                <span style="margin-left:4px;"><span class="rm-box">{{ $isB && !$screening->gyn_has_special_diagnosis ? '✓' : '' }}</span>Tidak</span>
                                <span style="margin-left:10px;"><span class="rm-box">{{ $isB && $screening->gyn_has_special_diagnosis ? '✓' : '' }}</span>Ya</span>
                                (
                                @foreach ($specialDiagnosisOptions as $opt)
                                    <span style="white-space:nowrap; margin-right:6px;">
                                        <span class="rm-box">{{ $isB && in_array($opt, $diagList) ? '✓' : '' }}</span>{{ $opt }}
                                    </span>
                                @endforeach
                                <span style="white-space:nowrap;">
                                    <span class="rm-box">{{ $isB && $screening->gyn_special_diagnosis_other ? '✓' : '' }}</span>Lain-lain:
                                    <u>{{ $isB && $screening->gyn_special_diagnosis_other ? $screening->gyn_special_diagnosis_other : '................' }}</u>
                                </span>
                                )
                            </td>
                        </tr>
                    </tbody>
                </table>

                <div style="margin-top: 6px; line-height: 1.55;">
                    <strong>Bila skor ≥ 2 dan atau pasien dengan diagnosis / kondisi khusus dilakukan pengkajian lanjut oleh Tim Terapi Gizi (TTG).</strong><br>
                    Sudah dilaporkan ke Tim Terapi Gizi :
                    <span style="margin-left:4px;"><span class="rm-box">{{ $isB && !$screening->is_reported_to_ttg ? '✓' : '' }}</span>Tidak</span>
                    <span style="margin-left:10px;"><span class="rm-box">{{ $isB && $screening->is_reported_to_ttg ? '✓' : '' }}</span>Ya</span>,
                    tanggal &amp; jam :
                    <u>{{ $isB && $reportedAtWib ? $reportedAtWib->format('d/m/Y H:i') . ' WIB' : '..........................' }}</u>
                </div>

                <div class="rm-sign-wrap">
                    <div class="rm-sign-box">
                        <div>Nutrisionis</div>
                        <div class="rm-sign-space"></div>
                        <div>( <strong>{{ $screening->nutritionist_name }}</strong> )</div>
                    </div>
                </div>

            </div>
        </div>
    </section>

</div>
@endsection

@push('scripts')
<script>
function confirmPreviewReport(formEl, patientName) {
    MedAlert.confirm(
        'Konfirmasi Pelaporan TTG',
        `Tandai pasien <strong>${patientName}</strong> sudah dilaporkan ke Tim Terapi Gizi (TTG) pada waktu sekarang (WIB)? Status di lembar pratinjau akan langsung diperbarui.`,
        'Ya, Tandai Dilaporkan'
    ).then((result) => {
        if (result.isConfirmed) {
            formEl.submit();
        }
    });
}
</script>
@endpush