
@extends('layouts.app')

@section('title', 'Audit Log - KursusKu')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">Audit Log Aktivitas</h2>
            <p class="text-secondary mb-0">
                Riwayat aktivitas pengguna dalam sistem KursusKu.
            </p>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>Waktu</th>
                            <th>Pengguna</th>
                            <th>Role</th>
                            <th>Aksi</th>
                            <th>Modul</th>
                            <th>ID Data</th>
                            <th>Deskripsi</th>
                            <th>IP Address</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($logs as $log)
                            <tr>
                                <td>{{ $log->created_at->format('d/m/Y H:i:s') }}</td>
                                <td>{{ $log->user_name }}</td>
                                <td>{{ ucfirst($log->user_role ?? '-') }}</td>
                                <td>
                                    <span class="badge
                                        {{ $log->action === 'CREATE' ? 'bg-success' :
                                           ($log->action === 'UPDATE' ? 'bg-warning text-dark' : 'bg-danger') }}">
                                        {{ $log->action }}
                                    </span>
                                </td>
                                <td>{{ $log->module }}</td>
                                <td>{{ $log->record_id }}</td>
                                <td>{{ $log->description }}</td>
                                <td>{{ $log->ip_address }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-secondary py-4">
                                    Belum ada aktivitas yang tercatat.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $logs->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
