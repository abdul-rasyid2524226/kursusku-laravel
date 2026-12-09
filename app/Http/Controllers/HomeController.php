<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Participant;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $featured = Course::query()
            ->where('status', 'open')
            ->orderBy('start_date')
            ->limit(6)
            ->get();

        // KPI Dashboard
        $stats = [
            'courses' => Course::count(),
            'open_courses' => Course::where('status', 'open')->count(),
            'participants' => Participant::count(),
            'enrollments' => Enrollment::count(),
        ];

        // Grafik jumlah enrollment per course
        $courseStats = Course::withCount('enrollments')
            ->orderByDesc('enrollments_count')
            ->get();

        $courseLabels = $courseStats->pluck('name');
        $courseData = $courseStats->pluck('enrollments_count');

        // Grafik tren enrollment selama 6 bulan terakhir
        $trendLabels = [];
        $trendData = [];

        for ($i = 5; $i >= 0; $i--) {
            $month = now()->startOfMonth()->subMonths($i);

            $trendLabels[] = $month->format('M Y');

            $trendData[] = Enrollment::whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->count();
        }

        return view('home', compact(
            'featured',
            'stats',
            'courseLabels',
            'courseData',
            'trendLabels',
            'trendData'
        ));
    }
}
