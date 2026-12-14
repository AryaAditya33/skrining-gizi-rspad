<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreNutritionScreeningRequest;
use App\Models\NutritionScreening;
use App\Models\Patient;
use App\Services\NutritionScreeningService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class NutritionScreeningController extends Controller
{
    public function __construct(
        protected NutritionScreeningService $service
    ) {}

    public function index(Request $request): View
    {
        $query = NutritionScreening::with('patient')->latest('screening_at');

        if ($request->filled('search')) {
            $search = $request->string('search');
            $query->whereHas('patient', function ($q) use ($search) {
                $q->where('no_rm', 'like', "%{$search}%")
                  ->orWhere('nama', 'like', "%{$search}%");
            });
        }

        if ($request->filter === 'pending_ttg') {
            $query->where('needs_ttg_followup', true)->where('is_reported_to_ttg', false);
        } elseif ($request->filter === 'needs_ttg') {
            $query->where('needs_ttg_followup', true);
        }

        $stats = [
            'today'       => NutritionScreening::whereDate('screening_at', today())->count(),
            'needs_ttg'   => NutritionScreening::where('needs_ttg_followup', true)->count(),
            'pending_ttg' => NutritionScreening::where('needs_ttg_followup', true)
                                ->where('is_reported_to_ttg', false)->count(),
        ];

        return view('screenings.index', [
            'screenings'              => $query->paginate(10)->appends($request->query()),
            'stats'                   => $stats,
            'specialDiagnosisOptions' => NutritionScreeningService::SPECIAL_DIAGNOSIS_OPTIONS,
        ]);
    }

    public function create(): View
    {
        return view('screenings.create', [
            'specialDiagnosisOptions' => NutritionScreeningService::SPECIAL_DIAGNOSIS_OPTIONS,
        ]);
    }

    public function store(StoreNutritionScreeningRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $screening = DB::transaction(function () use ($validated) {
            $patient = Patient::updateOrCreate(
                ['no_rm' => $validated['no_rm']],
                [
                    'nama'          => $validated['nama'],
                    'tgl_lahir'     => $validated['tgl_lahir'],
                    'jenis_kelamin' => $validated['jenis_kelamin'],
                ]
            );

            $payload = $this->service->preparePayload(array_merge($validated, [
                'patient_id'      => $patient->id,
                'nutritionist_id' => auth()->id(),
            ]));

            return NutritionScreening::create($payload);
        });

        return redirect()
            ->route('screenings.index')
            ->with('success', "Skrining gizi pasien {$screening->patient->nama} ({$screening->patient->no_rm}) berhasil disimpan.");
    }

    public function markReported(NutritionScreening $screening): RedirectResponse
    {
        $screening->update([
            'is_reported_to_ttg' => true,
            'reported_to_ttg_at' => now(),
        ]);

        return back()->with('success', 'Status pelaporan ke Tim Terapi Gizi (TTG) berhasil diperbarui.');
    }

    public function print(NutritionScreening $screening): View
    {
        $screening->load('patient');

        return view('screenings.print', [
            'screening'               => $screening,
            'specialDiagnosisOptions' => NutritionScreeningService::SPECIAL_DIAGNOSIS_OPTIONS,
        ]);
    }

    public function lookupPatient(Request $request): JsonResponse
    {
        $patient = Patient::where('no_rm', $request->query('no_rm'))->first();

        if (! $patient) {
            return response()->json(['found' => false]);
        }

        return response()->json([
            'found'         => true,
            'nama'          => $patient->nama,
            'tgl_lahir'     => $patient->tgl_lahir->format('Y-m-d'),
            'jenis_kelamin' => $patient->jenis_kelamin,
        ]);
    }
}