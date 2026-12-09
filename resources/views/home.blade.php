
@extends('layouts.app')

@section('title', 'Beranda - KursusKu')

@section('content')
<section class="hero-panel mb-4 overflow-hidden">
    <div class="row align-items-center g-0">
        <div class="col-lg-7 p-4 p-lg-5">
            <span class="eyebrow">PROJECT PEMROGRAMAN WEB III</span>
            <h1 class="display-5 fw-bold mt-2">Kelola kursus, peserta, dan pendaftaran dalam satu aplikasi.</h1>
            <p class="lead text-secondary mt-3">
                KursusKu mengintegrasikan Laravel, MySQL, Eloquent CRUD,
                relasi database, pencarian, filter, dan analisis data.
            </p>
            <div class="d-flex flex-wrap gap-2 mt-4">
                <a class="btn btn-primary btn-lg" href="{{ route('courses.index') }}">Lihat Course</a>
                <a class="btn btn-outline-primary btn-lg" href="{{ route('enrollments.create') }}">Buat Enrollment</a>
            </div>
        </div>
        <div class="col-lg-5 p-4">
            <div class="rounded-4 p-4 p-lg-5 text-center bg-primary-subtle h-100 d-flex flex-column justify-content-center">
                <div class="display-1 mb-3" aria-hidden="true">📚</div>
                <div class="h2 fw-bold text-primary">KursusKu</div>
                <p class="text-secondary mb-0">Belajar terstruktur, kelola kursus, dan pantau pendaftaran dalam satu tempat.</p>
                <div class="d-flex justify-content-center flex-wrap gap-2 mt-4">
                    <span class="badge text-bg-primary">Laravel 12</span>
                    <span class="badge text-bg-dark">MySQL</span>
                    <span class="badge text-bg-success">Analytics</span>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="mb-5">
    <div class="row g-3">
        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <span>Total Course</span>
                <strong>{{ $stats['courses'] }}</strong>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <span>Course Open</span>
                <strong>{{ $stats['open_courses'] }}</strong>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <span>Total Participant</span>
                <strong>{{ $stats['participants'] }}</strong>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <span>Total Enrollment</span>
                <strong>{{ $stats['enrollments'] }}</strong>
            </div>
        </div>
    </div>
</section>

<section class="mb-5">
    <div class="mb-3">
        <span class="eyebrow">ADVANCED ANALYTICS</span>
        <h2 class="h3 mb-0">Analisis Pendaftaran</h2>
        <p class="text-secondary">Visualisasi berdasarkan data aktual database KursusKu.</p>
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h3 class="h5 mb-3">Enrollment per Course</h3>
                    <canvas id="courseChart"></canvas>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h3 class="h5 mb-3">Tren Enrollment per Bulan</h3>
                    <canvas id="trendChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</section>

<section>
    <div class="d-flex justify-content-between align-items-end mb-3">
        <div>
            <span class="eyebrow">DATA DARI ELOQUENT</span>
            <h2 class="h3 mb-0">Course yang sedang dibuka</h2>
        </div>
        <a href="{{ route('courses.index') }}" class="btn btn-sm btn-outline-secondary">Semua course</a>
    </div>

    <div class="row g-3">
        @forelse ($featured as $course)
            <div class="col-md-6 col-xl-4">
                <article class="card h-100 shadow-sm border-0">
                    <div class="card-body">
                        <div class="d-flex justify-content-between gap-2">
                            <span class="badge text-bg-success">{{ $course->status }}</span>
                            <span class="text-secondary small">{{ $course->code }}</span>
                        </div>
                        <h3 class="h5 mt-3">{{ $course->name }}</h3>
                        <p class="text-secondary">{{ $course->description }}</p>
                        <div class="small d-flex justify-content-between border-top pt-3">
                            <span>Rp {{ number_format($course->fee, 0, ',', '.') }}</span>
                            <span>{{ $course->start_date->format('d/m/Y') }}</span>
                        </div>
                    </div>
                </article>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-secondary">Belum ada course berstatus open.</div>
            </div>
        @endforelse
    </div>
</section>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const courseLabels = @json($courseLabels);
    const courseData = @json($courseData);

    const trendLabels = @json($trendLabels);
    const trendData = @json($trendData);

    new Chart(document.getElementById('courseChart'), {
        type: 'bar',
        data: {
            labels: courseLabels,
            datasets: [{
                label: 'Jumlah Enrollment',
                data: courseData,
                backgroundColor: '#4f46e5',
                borderRadius: 6
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { precision: 0 }
                }
            }
        }
    });

    new Chart(document.getElementById('trendChart'), {
        type: 'line',
        data: {
            labels: trendLabels,
            datasets: [{
                label: 'Jumlah Enrollment',
                data: trendData,
                borderColor: '#16a34a',
                backgroundColor: 'rgba(22, 163, 74, 0.12)',
                fill: true,
                tension: 0.35
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { precision: 0 }
                }
            }
        }
    });
});
</script>
@endpush
