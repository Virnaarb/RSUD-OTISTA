<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ComplaintPdfController extends Controller
{
    /**
     * Ambil logo sebagai base64 (untuk DomPDF)
     */
    private function getLogoBase64(string $filename): ?string
    {
        $path = public_path('images/' . $filename);
        if (file_exists($path) && filesize($path) > 100) {
            $ext  = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
            $mime = $ext === 'png' ? 'image/png' : ($ext === 'jpg' || $ext === 'jpeg' ? 'image/jpeg' : 'image/png');
            return 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($path));
        }
        return null;
    }

    public function download(Complaint $complaint)
    {
        $complaint->load([
            'assignedToDepartment',
            'assignedToUser',
            'creator',
            'responses.user.department',
        ]);

        $logoKab  = $this->getLogoBase64('logo-kabupaten-bandung.png');
        $logoRsud = $this->getLogoBase64('logo-rsud.png');

        $pdf = Pdf::loadView('pdf.complaint', compact('complaint', 'logoKab', 'logoRsud'))
            ->setPaper('a4', 'portrait')
            ->setOption('isRemoteEnabled', true)
            ->setOption('isHtml5ParserEnabled', true)
            ->setOption('defaultFont', 'Arial');

        return $pdf->download('Laporan-' . $complaint->complaint_number . '.pdf');
    }

    public function downloadFollowup(Complaint $complaint)
    {
        $complaint->load([
            'assignedToDepartment',
            'assignedToUser',
            'creator',
            'responses.user.department',
        ]);

        $logoKab  = $this->getLogoBase64('logo-kabupaten-bandung.png');
        $logoRsud = $this->getLogoBase64('logo-rsud.png');

        $pdf = Pdf::loadView('pdf.followup', compact('complaint', 'logoKab', 'logoRsud'))
            ->setPaper('a4', 'portrait')
            ->setOption('isRemoteEnabled', true)
            ->setOption('isHtml5ParserEnabled', true)
            ->setOption('defaultFont', 'Arial');

        return $pdf->download('TindakLanjut-' . $complaint->complaint_number . '.pdf');
    }

    public function exportAll(Request $request)
    {
        $query = Complaint::with(['assignedToDepartment', 'assignedToUser']);

        if ($request->filled('status'))        $query->where('status', $request->status);
        if ($request->filled('department_id')) $query->where('assigned_to_department_id', $request->department_id);
        if ($request->filled('date_from'))     $query->whereDate('created_at', '>=', $request->date_from);
        if ($request->filled('date_to'))       $query->whereDate('created_at', '<=', $request->date_to);

        $complaints = $query->orderBy('created_at', 'desc')->get();

        $logoKab  = $this->getLogoBase64('logo-kabupaten-bandung.png');
        $logoRsud = $this->getLogoBase64('logo-rsud.png');

        $pdf = Pdf::loadView('pdf.complaints-list', compact('complaints', 'logoKab', 'logoRsud'))
            ->setPaper('a4', 'landscape')
            ->setOption('isRemoteEnabled', true)
            ->setOption('isHtml5ParserEnabled', true);

        return $pdf->download('Laporan-Keluhan-' . date('Y-m-d') . '.pdf');
    }

    public function generateMonthlyReport(Request $request)
    {
        $year  = $request->get('year', now()->year);
        $month = $request->get('month', now()->month);
        $start = $year . '-' . str_pad($month, 2, '0', STR_PAD_LEFT) . '-01';
        $end   = date('Y-m-t', strtotime($start));

        $complaints = Complaint::whereBetween('created_at', [$start, $end])
            ->with(['assignedToDepartment', 'assignedToUser'])
            ->orderBy('created_at', 'desc')
            ->get();

        $statistics = [
            'total_complaints'   => $complaints->count(),
            'source_breakdown'   => $complaints->groupBy('source')->map->count()->toArray(),
            'location_breakdown' => $complaints->whereNotNull('complaint_location')
                ->groupBy('complaint_location')->map->count()->sortDesc()->take(10)->toArray(),
            'type_breakdown'     => $complaints->groupBy('complaint_type')->map->count()->toArray(),
            'status_breakdown'   => $complaints->groupBy('status')->map->count()->toArray(),
        ];

        $logoKab  = $this->getLogoBase64('logo-kabupaten-bandung.png');
        $logoRsud = $this->getLogoBase64('logo-rsud.png');

        $data = [
            'period'       => date('F Y', strtotime($start)),
            'month_year'   => $year . '-' . str_pad($month, 2, '0', STR_PAD_LEFT),
            'statistics'   => $statistics,
            'complaints'   => $complaints,
            'generated_at' => now(),
            'logoKab'      => $logoKab,
            'logoRsud'     => $logoRsud,
        ];

        $pdf = Pdf::loadView('pdf.monthly-report', $data)
            ->setPaper('a4', 'portrait')
            ->setOption('isRemoteEnabled', true)
            ->setOption('isHtml5ParserEnabled', true);

        return $pdf->download('Laporan-' . $data['month_year'] . '.pdf');
    }
}
