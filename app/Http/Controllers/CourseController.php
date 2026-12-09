<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCourseRequest;
use App\Http\Requests\UpdateCourseRequest;
use App\Models\Course;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\View\View;

class CourseController extends Controller
{
    private function courseQuery(Request $request): Builder
    {
        $search = trim((string) $request->query('q'));
        $status = trim((string) $request->query('status'));

        return Course::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('code', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%");
                });
            })
            ->when(
                in_array($status, ['open', 'closed', 'draft'], true),
                fn ($query) => $query->where('status', $status)
            )
            ->orderBy('name');
    }

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q'));
        $status = trim((string) $request->query('status'));

        $courses = $this->courseQuery($request)
            ->paginate(10)
            ->withQueryString();

        if ($request->boolean('partial')) {
            return view('courses._results', compact('courses'));
        }

        return view('courses.index', compact('courses', 'search', 'status'));
    }

    public function exportCsv(Request $request)
    {
        $courses = $this->courseQuery($request)->get();

        return response()->streamDownload(function () use ($courses) {
            $file = fopen('php://output', 'w');

            // BOM agar karakter UTF-8 terbaca baik di Excel
            fwrite($file, "\xEF\xBB\xBF");

            fputcsv($file, [
                'Kode',
                'Nama Course',
                'Deskripsi',
                'Biaya',
                'Kuota',
                'Tanggal Mulai',
                'Status',
            ]);

            foreach ($courses as $course) {
                fputcsv($file, [
                    $course->code,
                    $course->name,
                    $course->description,
                    $course->fee,
                    $course->quota,
                    $course->start_date?->format('Y-m-d'),
                    $course->status,
                ]);
            }

            fclose($file);
        }, 'data-course-' . date('Y-m-d') . '.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function exportPdf(Request $request)
    {
        $courses = $this->courseQuery($request)->get();

        $pdf = Pdf::loadView('courses.export-pdf', compact('courses'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('data-course-' . date('Y-m-d') . '.pdf');
    }

    public function create(): View
    {
        return view('courses.create');
    }

    public function store(StoreCourseRequest $request): RedirectResponse
    {
        Course::create($request->validated());

        return to_route('courses.index')
            ->with('success', 'Kursus berhasil ditambahkan.');
    }

    public function show(Course $course): View
    {
        $course->loadCount('enrollments');

        return view('courses.show', compact('course'));
    }

    public function edit(Course $course): View
    {
        return view('courses.edit', compact('course'));
    }

    public function update(UpdateCourseRequest $request, Course $course): RedirectResponse
    {
        $course->update($request->validated());

        return to_route('courses.show', $course)
            ->with('success', 'Kursus berhasil diperbarui.');
    }

    public function destroy(Course $course): RedirectResponse
    {
        $course->delete();

        return to_route('courses.index')
            ->with('success', 'Kursus berhasil dihapus. Enrollment terkait ikut dihapus oleh foreign key cascade.');
    }

    public function availability(Course $course): JsonResponse
    {
        $registered = $course->enrollments()->count();
        $remaining = max(0, $course->quota - $registered);

        return response()->json([
            'course' => $course->name,
            'remaining' => $remaining,
            'quota' => $course->quota,
            'registered' => $registered,
            'status' => $course->status,
        ]);
    }
}
