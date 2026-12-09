
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Data Peserta</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        h2 { text-align: center; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #333; padding: 7px; text-align: left; }
        th { background: #eeeeee; }
    </style>
</head>
<body>
    <h2>Laporan Data Peserta KursusKu</h2>
    <p>Tanggal: {{ date('d-m-Y') }}</p>

    <table>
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
                    <td colspan="5">Belum ada data peserta.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
