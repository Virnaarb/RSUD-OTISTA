<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\Department;
use App\Services\ReportService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ReportController extends Controller
{
    protected ReportService $reportService;

    public function __construct(ReportService $reportService)
    {
        $this->reportService = $reportService;
    }

    // ==================== LAPORAN TERPADU ====================

    public function unifiedIndex(Request $request)
    {
        $user   = Auth::user();
        $period = session('active_period', now()->year);

        $isBidang = $user->hasPermission('view_department_complaints')
                    && !$user->hasAnyPermission(['*', 'view_all_complaints', 'receive_complaints']);

        $filters = $request->only(['date_from', 'date_to', 'year', 'source', 'department_id', 'status', 'complaint_type']);

        // Kepala Bidang: paksa filter ke dept-nya sendiri
        if ($isBidang) {
            $filters['department_id'] = $user->department_id;
        }

        $query = Complaint::query()->with(['assignedToDepartment', 'creator']);

        // Scope untuk Kepala Bidang
        if ($isBidang) {
            $query->where(function ($q) use ($user) {
                $q->where('assigned_to_department_id', $user->department_id)
                  ->orWhereHas('ccDepartments', fn($q2) => $q2->where('departments.id', $user->department_id));
            });
        }

        // Terapkan filter
        if (!empty($filters['date_from'])) {
            $query->whereDate('created_at', '>=', $filters['date_from']);
        }
        if (!empty($filters['date_to'])) {
            $query->whereDate('created_at', '<=', $filters['date_to']);
        }
        if (!empty($filters['year'])) {
            $query->where('period_year', $filters['year']);
        } elseif (empty($filters['date_from']) && empty($filters['date_to'])) {
            $query->where('period_year', $period);
        }
        if (!empty($filters['source'])) {
            $query->fromSource($filters['source']);
        }
        if (!empty($filters['department_id'])) {
            $query->where('assigned_to_department_id', $filters['department_id']);
        }
        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }
        if (!empty($filters['complaint_type'])) {
            $query->where('complaint_type', $filters['complaint_type']);
        }

        $complaints = $query->orderBy('created_at', 'desc')->get();

        // ID keluhan yang sudah ada tindak lanjut — konsisten dengan definisi dashboard
        $respondedIds = \App\Models\ComplaintResponse::whereIn('complaint_id', $complaints->pluck('id'))
            ->pluck('complaint_id')->unique()->toArray();

        $statistics = [
            'total'          => $complaints->count(),
            // Menunggu Tanggapan = sudah diteruskan tapi belum ada response (sama dengan dashboard)
            'pending'        => $complaints->filter(fn($c) =>
                $c->assigned_to_department_id !== null && !in_array($c->id, $respondedIds)
            )->count(),
            // Diproses = sudah ada response tapi belum resolved/rejected
            'in_progress'    => $complaints->filter(fn($c) =>
                in_array($c->id, $respondedIds) && !in_array($c->status, ['resolved', 'rejected'])
            )->count(),
            'resolved'       => $complaints->where('status', 'resolved')->count(),
            'rejected'       => $complaints->where('status', 'rejected')->count(),
            'completion_pct' => $complaints->count() > 0
                ? round(($complaints->where('status', 'resolved')->count() / $complaints->count()) * 100)
                : 0,
        ];

        $departments    = Department::where('is_active', true)->orderBy('name')->get();
        $sourceOptions  = Complaint::sourceOptions();
        $complaintTypes = Complaint::whereNotNull('complaint_type')->distinct()->orderBy('complaint_type')->pluck('complaint_type');
        $yearRange      = range(now()->year, now()->year - 5);

        // Cek apakah filter sudah diterapkan (untuk tampilkan tabel atau tidak)
        $hasFilter = collect($filters)->filter()->isNotEmpty();

        return view('sipeka.reports.index', compact(
            'complaints', 'statistics', 'departments', 'sourceOptions',
            'complaintTypes', 'filters', 'yearRange', 'period', 'isBidang', 'hasFilter'
        ));
    }

    public function exportUnifiedPdf(Request $request)
    {
        $user     = Auth::user();
        $period   = session('active_period', now()->year);
        $isBidang = $user->hasPermission('view_department_complaints')
                    && !$user->hasAnyPermission(['*', 'view_all_complaints', 'receive_complaints']);

        $filters = $request->only(['date_from', 'date_to', 'year', 'source', 'department_id', 'status', 'complaint_type']);
        if ($isBidang) {
            $filters['department_id'] = $user->department_id;
        }

        $query = Complaint::query()->with(['assignedToDepartment', 'creator']);
        if ($isBidang) {
            $query->where(function ($q) use ($user) {
                $q->where('assigned_to_department_id', $user->department_id)
                  ->orWhereHas('ccDepartments', fn($q2) => $q2->where('departments.id', $user->department_id));
            });
        }
        if (!empty($filters['date_from'])) $query->whereDate('created_at', '>=', $filters['date_from']);
        if (!empty($filters['date_to']))   $query->whereDate('created_at', '<=', $filters['date_to']);
        if (!empty($filters['year']))      $query->where('period_year', $filters['year']);
        elseif (empty($filters['date_from']) && empty($filters['date_to'])) $query->where('period_year', $period);
        if (!empty($filters['source']))         $query->fromSource($filters['source']);
        if (!empty($filters['department_id']))  $query->where('assigned_to_department_id', $filters['department_id']);
        if (!empty($filters['status']))         $query->where('status', $filters['status']);
        if (!empty($filters['complaint_type'])) $query->where('complaint_type', $filters['complaint_type']);

        $complaints = $query->orderBy('created_at', 'desc')->get();
        $statistics = [
            'total'          => $complaints->count(),
            'pending'        => $complaints->where('status', 'pending')->count(),
            'in_progress'    => $complaints->where('status', 'in_progress')->count(),
            'resolved'       => $complaints->where('status', 'resolved')->count(),
            'rejected'       => $complaints->where('status', 'rejected')->count(),
            'completion_pct' => $complaints->count() > 0
                ? round(($complaints->where('status', 'resolved')->count() / $complaints->count()) * 100)
                : 0,
        ];

        $logoKab  = $this->getLogoBase64('logo-kabupaten-bandung.png');
        $logoRsud = $this->getLogoBase64('logo-rsud.png');
        $sourceOptions = Complaint::sourceOptions();

        $pdf = Pdf::loadView('pdf.unified-report', compact(
            'complaints', 'statistics', 'filters', 'logoKab', 'logoRsud', 'sourceOptions'
        ))
            ->setPaper('a4', 'portrait')
            ->setOption('isRemoteEnabled', true)
            ->setOption('isHtml5ParserEnabled', true);

        $filename = 'Laporan-Keluhan-' . now()->format('Ymd-His') . '.pdf';

        // ?preview=1 (tombol "Cetak") → tampil di browser; tanpa itu → langsung unduh
        return $request->boolean('preview') ? $pdf->stream($filename) : $pdf->download($filename);
    }

    public function exportUnifiedExcel(Request $request)
    {
        $user     = Auth::user();
        $period   = session('active_period', now()->year);
        $isBidang = $user->hasPermission('view_department_complaints')
                    && !$user->hasAnyPermission(['*', 'view_all_complaints', 'receive_complaints']);

        $filters = $request->only(['date_from', 'date_to', 'year', 'source', 'department_id', 'status', 'complaint_type']);
        if ($isBidang) {
            $filters['department_id'] = $user->department_id;
        }

        $query = Complaint::query()->with(['assignedToDepartment']);
        if ($isBidang) {
            $query->where(function ($q) use ($user) {
                $q->where('assigned_to_department_id', $user->department_id)
                  ->orWhereHas('ccDepartments', fn($q2) => $q2->where('departments.id', $user->department_id));
            });
        }
        if (!empty($filters['date_from'])) $query->whereDate('created_at', '>=', $filters['date_from']);
        if (!empty($filters['date_to']))   $query->whereDate('created_at', '<=', $filters['date_to']);
        if (!empty($filters['year']))      $query->where('period_year', $filters['year']);
        elseif (empty($filters['date_from']) && empty($filters['date_to'])) $query->where('period_year', $period);
        if (!empty($filters['source']))         $query->fromSource($filters['source']);
        if (!empty($filters['department_id']))  $query->where('assigned_to_department_id', $filters['department_id']);
        if (!empty($filters['status']))         $query->where('status', $filters['status']);
        if (!empty($filters['complaint_type'])) $query->where('complaint_type', $filters['complaint_type']);

        $complaints = $query->orderBy('created_at', 'desc')->get();

        $statistics = [
            'total'          => $complaints->count(),
            'pending'        => $complaints->where('status', 'pending')->count(),
            'in_progress'    => $complaints->where('status', 'in_progress')->count(),
            'resolved'       => $complaints->where('status', 'resolved')->count(),
            'rejected'       => $complaints->where('status', 'rejected')->count(),
            'completion_pct' => $complaints->count() > 0
                ? round(($complaints->where('status', 'resolved')->count() / $complaints->count()) * 100)
                : 0,
        ];

        $sourceOptions = Complaint::sourceOptions();

        $filterLabels = [];
        if (!empty($filters['date_from']) || !empty($filters['date_to'])) {
            $filterLabels[] = 'Periode: ' . ($filters['date_from'] ?? '...') . ' s/d ' . ($filters['date_to'] ?? '...');
        }
        if (!empty($filters['year'])) $filterLabels[] = 'Tahun: ' . $filters['year'];
        if (!empty($filters['source'])) $filterLabels[] = 'Sumber: ' . ($sourceOptions[$filters['source']] ?? $filters['source']);
        if (!empty($filters['status'])) {
            $statusMap = ['pending' => 'Menunggu', 'in_progress' => 'Diproses', 'resolved' => 'Selesai', 'rejected' => 'Ditolak'];
            $filterLabels[] = 'Status: ' . ($statusMap[$filters['status']] ?? $filters['status']);
        }
        if (!empty($filters['complaint_type'])) $filterLabels[] = 'Kategori: ' . ucfirst($filters['complaint_type']);

        $filename = 'Laporan-Keluhan-' . now()->format('Ymd-His') . '.xls';
        $headers  = [
            'Content-Type'        => 'application/vnd.ms-excel; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control'       => 'max-age=0',
            'Pragma'              => 'public',
        ];

        $html = view('excel.unified-report', compact(
            'complaints', 'statistics', 'filters', 'filterLabels', 'sourceOptions', 'period'
        ))->render();

        return response($html, 200, $headers);
    }

    // ==================== LAPORAN BULANAN (halaman web) ====================

    public function monthlyPage(Request $request)
    {
        $user        = Auth::user();
        $period      = session('active_period', now()->year);
        $month       = $request->get('month', now()->month);
        $year        = $request->get('year', $period);
        $sourceOptions = Complaint::sourceOptions();
        $validated = $request->validate([
            'source' => ['nullable', Rule::in(array_keys($sourceOptions))],
        ]);
        $source = $validated['source'] ?? null;

        $start = $year . '-' . str_pad($month, 2, '0', STR_PAD_LEFT) . '-01';
        $end   = date('Y-m-t', strtotime($start));

        $complaintQuery = Complaint::whereBetween('created_at', [$start, $end]);
        if ($source) {
            $complaintQuery->fromSource($source);
        }

        // Keluhan yang sudah diinput DAN sudah ada minimal 1 response (jawaban dari unit)
        $complaints = (clone $complaintQuery)
            ->whereHas('responses')
            ->with(['assignedToDepartment', 'creator', 'responses.user.department'])
            ->orderBy('created_at', 'desc')
            ->get();

        // Semua keluhan bulan ini (termasuk belum ada jawaban) untuk statistik
        $allComplaints = (clone $complaintQuery)->get();

        $statistics = [
            'total'       => $allComplaints->count(),
            'answered'    => $complaints->count(),
            'pending'     => $allComplaints->where('status', 'pending')->count(),
            'in_progress' => $allComplaints->where('status', 'in_progress')->count(),
            'resolved'    => $allComplaints->where('status', 'resolved')->count(),
            'rejected'    => $allComplaints->where('status', 'rejected')->count(),
            'by_type'     => $allComplaints->groupBy('complaint_type')->map->count(),
            'by_source'   => $allComplaints->groupBy('source')->map->count(),
            'by_dept'     => $complaints->groupBy('assignedToDepartment.name')->map->count(),
        ];

        $months = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];

        $periodLabel = ($months[$month] ?? $month) . ' ' . $year;
        $sourceLabel = $source ? $sourceOptions[$source] : null;

        return view('sipeka.reports.monthly', compact(
            'complaints', 'statistics', 'month', 'year', 'periodLabel', 'months', 'period',
            'source', 'sourceLabel', 'sourceOptions'
        ));
    }

    public function exportMonthlyPdf(Request $request)
    {
        $month = $request->get('month', now()->month);
        $year  = $request->get('year', session('active_period', now()->year));
        $sourceOptions = Complaint::sourceOptions();
        $validated = $request->validate([
            'source' => ['nullable', Rule::in(array_keys($sourceOptions))],
        ]);
        $source = $validated['source'] ?? null;
        $start = $year . '-' . str_pad($month, 2, '0', STR_PAD_LEFT) . '-01';
        $end   = date('Y-m-t', strtotime($start));

        $complaintQuery = Complaint::whereBetween('created_at', [$start, $end]);
        if ($source) {
            $complaintQuery->fromSource($source);
        }

        $complaints = (clone $complaintQuery)
            ->whereHas('responses')
            ->with(['assignedToDepartment', 'creator', 'responses.user.department'])
            ->orderBy('created_at', 'desc')
            ->get();

        $allComplaints = (clone $complaintQuery)->get();

        $months = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];

        $statistics = [
            'total'       => $allComplaints->count(),
            'answered'    => $complaints->count(),
            'pending'     => $allComplaints->where('status', 'pending')->count(),
            'in_progress' => $allComplaints->where('status', 'in_progress')->count(),
            'resolved'    => $allComplaints->where('status', 'resolved')->count(),
            'rejected'    => $allComplaints->where('status', 'rejected')->count(),
            'by_type'     => $allComplaints->groupBy('complaint_type')->map->count(),
            'by_source'   => $allComplaints->groupBy('source')->map->count(),
        ];

        $periodLabel = ($months[$month] ?? $month) . ' ' . $year;
        $sourceLabel = $source ? $sourceOptions[$source] : null;

        $logoKab  = $this->getLogoBase64('logo-kabupaten-bandung.png');
        $logoRsud = $this->getLogoBase64('logo-rsud.png');

        $pdf = Pdf::loadView('pdf.monthly-report', compact(
            'complaints', 'statistics', 'periodLabel', 'month', 'year', 'logoKab', 'logoRsud', 'sourceLabel'
        ))
            ->setPaper('a4', 'portrait')
            ->setOption('isRemoteEnabled', true)
            ->setOption('isHtml5ParserEnabled', true);

        return $pdf->download('Laporan-Bulanan-' . $year . '-' . str_pad($month, 2, '0', STR_PAD_LEFT) . '.pdf');
    }

    // ==================== LAPORAN DEPARTEMEN (halaman web) ====================

    public function departmentPage(Request $request, Department $department)
    {
        $user   = Auth::user();
        $period = session('active_period', now()->year);
        $month  = $request->get('month', now()->month);
        $year   = $request->get('year', $period);

        // Validasi akses
        if (!$user->hasAnyPermission(['*', 'view_all_complaints', 'view_reports']) &&
            $user->department_id !== $department->id) {
            abort(403, 'Anda tidak memiliki akses ke laporan ini.');
        }

        $start = $year . '-' . str_pad($month, 2, '0', STR_PAD_LEFT) . '-01';
        $end   = date('Y-m-t', strtotime($start));

        // Semua keluhan yang dikirim ke departemen ini (beserta semua responnya)
        $complaints = Complaint::where('assigned_to_department_id', $department->id)
            ->whereBetween('created_at', [$start, $end])
            ->with(['creator', 'responses.user.department'])
            ->orderBy('created_at', 'desc')
            ->get();

        $statistics = [
            'total'       => $complaints->count(),
            'pending'     => $complaints->where('status', 'pending')->count(),
            'in_progress' => $complaints->where('status', 'in_progress')->count(),
            'resolved'    => $complaints->where('status', 'resolved')->count(),
            'rejected'    => $complaints->where('status', 'rejected')->count(),
            'answered'    => $complaints->filter(fn($c) => $c->responses->count() > 0)->count(),
            'by_type'     => $complaints->groupBy('complaint_type')->map->count(),
            'by_source'   => $complaints->groupBy('source')->map->count(),
        ];

        $months = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];

        $periodLabel = ($months[$month] ?? $month) . ' ' . $year;

        return view('sipeka.reports.department', compact(
            'department', 'complaints', 'statistics', 'month', 'year', 'periodLabel', 'months', 'period'
        ));
    }

    public function exportDepartmentPdf(Request $request, Department $department)
    {
        $user   = Auth::user();
        $month  = $request->get('month', now()->month);
        $year   = $request->get('year', session('active_period', now()->year));

        if (!$user->hasAnyPermission(['*', 'view_all_complaints', 'view_reports']) &&
            $user->department_id !== $department->id) {
            abort(403);
        }

        $start = $year . '-' . str_pad($month, 2, '0', STR_PAD_LEFT) . '-01';
        $end   = date('Y-m-t', strtotime($start));

        $complaints = Complaint::where('assigned_to_department_id', $department->id)
            ->whereBetween('created_at', [$start, $end])
            ->with(['creator', 'responses.user.department'])
            ->orderBy('created_at', 'desc')
            ->get();

        $statistics = [
            'total'       => $complaints->count(),
            'pending'     => $complaints->where('status', 'pending')->count(),
            'in_progress' => $complaints->where('status', 'in_progress')->count(),
            'resolved'    => $complaints->where('status', 'resolved')->count(),
            'rejected'    => $complaints->where('status', 'rejected')->count(),
            'answered'    => $complaints->filter(fn($c) => $c->responses->count() > 0)->count(),
            'by_type'     => $complaints->groupBy('complaint_type')->map->count(),
        ];

        $months = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];

        $periodLabel = ($months[$month] ?? $month) . ' ' . $year;

        $logoKab  = $this->getLogoBase64('logo-kabupaten-bandung.png');
        $logoRsud = $this->getLogoBase64('logo-rsud.png');

        $pdf = Pdf::loadView('pdf.department-report', compact(
            'department', 'complaints', 'statistics', 'periodLabel', 'month', 'year', 'logoKab', 'logoRsud'
        ))
            ->setPaper('a4', 'portrait')
            ->setOption('isRemoteEnabled', true)
            ->setOption('isHtml5ParserEnabled', true);

        return $pdf->download('Laporan-' . $department->code . '-' . $year . '-' . str_pad($month, 2, '0', STR_PAD_LEFT) . '.pdf');
    }

    // ==================== HELPER ====================

    private function getLogoBase64(string $filename): ?string
    {
        $path = public_path('images/' . $filename);
        if (file_exists($path) && filesize($path) > 100) {
            $ext  = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
            $mime = $ext === 'png' ? 'image/png' : 'image/jpeg';
            return 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($path));
        }
        return null;
    }
}
