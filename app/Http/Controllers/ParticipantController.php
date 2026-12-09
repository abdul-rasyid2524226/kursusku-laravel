<?php

namespace App\Http\Controllers;

use App\Models\Participant;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ParticipantController extends Controller
{
    public function index(): View
    {
        $participants = Participant::withCount('enrollments')
            ->orderBy('name')
            ->get();

        return view('participants.index', compact('participants'));
    }

    public function exportCsv()
    {
        $participants = Participant::withCount('enrollments')
            ->orderBy('name')
            ->get();

        return response()->streamDownload(function () use ($participants) {
            $file = fopen('php://output', 'w');
            fwrite($file, "\xEF\xBB\xBF");

            fputcsv($file, [
                'ID',
                'Nama Peserta',
                'Email',
                'Nomor Telepon',
                'Jumlah Enrollment',
            ]);

            foreach ($participants as $participant) {
                fputcsv($file, [
                    $participant->id,
                    $participant->name,
                    $participant->email,
                    $participant->phone,
                    $participant->enrollments_count,
                ]);
            }

            fclose($file);
        }, 'data-participant-' . date('Y-m-d') . '.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function exportPdf()
    {
        $participants = Participant::withCount('enrollments')
            ->orderBy('name')
            ->get();

        $pdf = Pdf::loadView(
            'participants.export-pdf',
            compact('participants')
        )->setPaper('a4', 'landscape');

        return $pdf->download(
            'data-participant-' . date('Y-m-d') . '.pdf'
        );
    }
}
