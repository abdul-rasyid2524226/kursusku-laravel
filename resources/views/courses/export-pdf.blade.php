
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Course KursusKu</title>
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
            padding: 7px;
            text-align: left;
        }

        th {
            background: #17365d;
            color: white;
        }

        tr:nth-child(even) {
            background: #f2f5f9;
        }
    </style>
</head>
<body>
    <h2>LAPORAN DATA COURSE KURSUSKU</h2>
    <p>Dicetak pada: {{ now()->format('d-m-Y H:i') }}</p>

    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Kode</th>
                <th>Nama Course</th>
                <th>Biaya</th>
                <th>Kuota</th>
                <th>Tanggal Mulai</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($courses as $index => $course)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $course->code }}</td>
                    <td>{{ $course->name }}</td>
                    <td>Rp {{ number_format($course->fee, 0, ',', '.') }}</td>
                    <td>{{ $course->quota }}</td>
                    <td>{{ $course->start_date?->format('d-m-Y') }}</td>
                    <td>{{ strtoupper($course->status) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align:center">
                        Tidak ada data Course.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
