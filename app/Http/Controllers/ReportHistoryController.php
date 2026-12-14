<?php

namespace App\Http\Controllers;

use App\Models\PatientVisit;
use App\Models\Setting;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ReportHistoryController extends Controller
{
    /**
     * Get laboratory settings for reports.
     */
    private function getReportSettings(): array
    {
        $settings = Setting::pluck('value', 'key')->toArray();

        // Existing installations ke liye default header ON.
        $settings['report_header_enabled'] =
            $settings['report_header_enabled'] ?? '1';

        return $settings;
    }

    /**
     * Display report history with search and filters.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $dateFrom = $request->input('date_from');
        $dateTo = $request->input('date_to');
        $status = $request->input('status');

        // Records per page.
        $perPage = (int) $request->input('per_page', 10);

        // Allow only valid pagination values.
        if (!in_array($perPage, [10, 25, 50, 100], true)) {
            $perPage = 10;
        }

        $visits = PatientVisit::query()
            ->with([
                'patient',
                'doctor',
                'visitTests.test',
                'payments',
            ])
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {

                    $q->where('visit_code', 'like', "%{$search}%")

                        ->orWhereHas('patient', function ($patientQuery) use ($search) {
                            $patientQuery
                                ->where('patient_code', 'like', "%{$search}%")
                                ->orWhere('name', 'like', "%{$search}%")
                                ->orWhere('phone', 'like', "%{$search}%");
                        })

                        ->orWhereHas('doctor', function ($doctorQuery) use ($search) {
                            $doctorQuery->where('name', 'like', "%{$search}%");
                        })

                        ->orWhereHas('visitTests.test', function ($testQuery) use ($search) {
                            $testQuery
                                ->where('name', 'like', "%{$search}%")
                                ->orWhere('test_code', 'like', "%{$search}%");
                        });
                });
            })
            ->when($dateFrom, function ($query, $dateFrom) {
                $query->whereDate('registration_date', '>=', $dateFrom);
            })
            ->when($dateTo, function ($query, $dateTo) {
                $query->whereDate('registration_date', '<=', $dateTo);
            })
            ->when($status, function ($query, $status) {
                $query->where('visit_status', $status);
            })
            ->latest('registration_date')
            ->paginate($perPage)
            ->withQueryString();

        return view('reports.history', compact(
            'visits',
            'search',
            'dateFrom',
            'dateTo',
            'status',
            'perPage'
        ));
    }

    /**
     * Check whether the given tests and their results are completed.
     */
    private function isReportReady($visitTests): bool
    {
        return $visitTests->isNotEmpty()
            && $visitTests->every(function ($visitTest) {

                return $visitTest->status === 'completed'
                    && $visitTest->results->isNotEmpty()
                    && $visitTest->results->every(function ($result) {

                        return $result->result_status === 'verified'
                            && $result->verified_at !== null;
                    });
            });
    }

    /**
     * Tests selected for printing (?tests=1,2,3), or all visit tests
     * when no selection was made. Only tests of this visit can match.
     */
    private function selectedVisitTests($visit, Request $request)
    {
        $selected = $request->input('tests');

        if ($selected === null || $selected === '') {
            return $visit->visitTests;
        }

        $ids = collect(explode(',', $selected))
            ->map(fn ($id) => (int) trim($id))
            ->filter()
            ->unique();

        return $visit->visitTests
            ->whereIn('id', $ids)
            ->values();
    }

    /**
     * Display a complete patient report.
     */
    public function show(Request $request, $visitId)
    {
        $visit = PatientVisit::with([
            'patient',
            'doctor',
            'visitTests.test',
            'visitTests.test.subTests.parameters',
            'visitTests.results.verifier',
        ])->findOrFail($visitId);

        $selectedTests = $this->selectedVisitTests($visit, $request);

        if (!$this->isReportReady($selectedTests)) {
            return back()->withErrors([
                'report' => 'Report is not ready. All tests and results must be completed first.',
            ]);
        }

        $visit->setRelation('visitTests', $selectedTests);

        $settings = $this->getReportSettings();

        return view('reports.show', [
            'visit' => $visit,
            'settings' => $settings,
            'selectedTests' => $request->input('tests'),
        ]);
    }

    /**
     * Download complete patient report as PDF.
     */
    public function download(Request $request, $visitId)
    {
        $visit = PatientVisit::with([
            'patient',
            'doctor',
            'visitTests.test',
            'visitTests.test.subTests.parameters',
            'visitTests.results.verifier',
        ])->findOrFail($visitId);

        $selectedTests = $this->selectedVisitTests($visit, $request);

        if (!$this->isReportReady($selectedTests)) {
            return back()->withErrors([
                'report' => 'Report is not ready. All tests and results must be completed first.',
            ]);
        }

        $visit->setRelation('visitTests', $selectedTests);

        $settings = $this->getReportSettings();

        $pdf = Pdf::loadView('reports.pdf', compact('visit', 'settings'))
            ->setPaper('a4', 'portrait');

        return $pdf->download(
            'MedLab-Report-' . $visit->visit_code . '.pdf'
        );
    }
}
