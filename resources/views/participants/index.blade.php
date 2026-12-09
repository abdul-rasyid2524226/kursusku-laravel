
@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Data Peserta</h2>

    <div style="margin-bottom: 20px;">
        <a href="{{ route('participants.export.csv') }}" class="btn btn-success">
            Export CSV
        </a>

        <a href="{{ route('participants.export.pdf') }}" class="btn btn-danger">
            Export PDF
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Peserta</th>
                    <th>Email</th>
                    <th>Telepon</th>
                    <th>Jumlah Enrollment</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($participants as $participant)
                    <tr>
                        <td>{{ $participant->id }}</td>
                        <td>{{ $participant->name }}</td>
                        <td>{{ $participant->email }}</td>
                        <td>{{ $participant->phone ?? '-' }}</td>
                        <td>{{ $participant->enrollments_count }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">
                            Belum ada data peserta.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
