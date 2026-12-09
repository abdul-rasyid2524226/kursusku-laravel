<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Participant;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class EnrollmentController extends Controller
{
    public function index(): View
    {
        $enrollments = Enrollment::with(['participant', 'course'])
            ->latest()
            ->get();

        return view('enrollments.index', compact('enrollments'));
    }

    public function create(): View
    {
        $participants = Participant::orderBy('name')->get();

        $courses = Course::where('status', 'open')
            ->orderBy('name')
            ->get();

        return view('enrollments.create', compact('participants', 'courses'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'participant_id' => ['required', 'exists:participants,id'],
            'course_id' => [
                'required',
                'exists:courses,id',
                Rule::unique('enrollments')->where(
                    fn ($query) => $query->where(
                        'participant_id',
                        $request->participant_id
                    )
                ),
            ],
        ]);

        $data['status'] = 'registered';
        Enrollment::create($data);

        return redirect()->route('enrollments.index')
            ->with('success', 'Enrollment berhasil disimpan.');
    }

    public function exportCsv()
    {
        $enrollments = Enrollment::with(['participant', 'course'])
            ->latest()
            ->get();

        return response()->streamDownload(function () use ($enrollments) {
            $file = fopen('php://output', 'w');
            fwrite($file, "\xEF\xBB\xBF");

            fputcsv($file, [
                'ID',
                'Nama Participant',
                'Email',
                'Nama Course',
                'Kode Course',
                'Tanggal Mulai',
                'Status',
            ]);

            foreach ($enrollments as $enrollment) {
                fputcsv($file, [
                    $enrollment->id,
                    $enrollment->participant?->name,
                    $enrollment->participant?->email,
                    $enrollment->course?->name,
                    $enrollment->course?->code,
                    $enrollment->course?->start_date?->format('Y-m-d'),
                    $enrollment->status,
                ]);
            }

            fclose($file);
        }, 'data-enrollment-' . date('Y-m-d') . '.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function exportPdf()
    {
        $enrollments = Enrollment::with(['participant', 'course'])
            ->latest()
            ->get();

        $pdf = Pdf::loadView(
            'enrollments.export-pdf',
            compact('enrollments')
        )->setPaper('a4', 'landscape');

        return $pdf->download(
            'data-enrollment-' . date('Y-m-d') . '.pdf'
        );
    }
}
