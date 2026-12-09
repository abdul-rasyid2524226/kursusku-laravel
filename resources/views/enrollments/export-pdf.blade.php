
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Enrollment KursusKu</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 10px;
            color: #222;
        }
        h2 {
            text-align: center;
            margin-bottom: 5px;
        }
        p {
            text-align: center;
            color: #666;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #17365d;
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f2f5f9;
        }
    </style>
</head>
<body>
    <h2>LAPORAN DATA ENROLLMENT KURSUSKU</h2>
    <p>Dicetak pada: {{ now()->format('d-m-Y H:i') }}</p>

    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Nama Peserta</th>
                <th>Email</th>
                <th>Course</th>
                <th>Kode Course</th>
                <th>Tanggal Mulai</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($enrollments as $index => $enrollment)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $enrollment->participant?->name }}</td>
                    <td>{{ $enrollment->participant?->email }}</td>
                    <td>{{ $enrollment->course?->name }}</td>
                    <td>{{ $enrollment->course?->code }}</td>
                    <td>{{ $enrollment->course?->start_date?->format('d-m-Y') }}</td>
                    <td>{{ strtoupper($enrollment->status) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align:center">
                        Belum ada data enrollment.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
