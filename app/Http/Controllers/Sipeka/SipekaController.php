<?php

namespace App\Http\Controllers\Sipeka;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use App\Models\ComplaintStatusHistory;
use App\Models\Department;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class SipekaController extends Controller
{
    // ==================== AUTH ====================

    public function loginForm()
    {
        if (Auth::check()) {
            return redirect()->route('sipeka.dashboard');
        }
        return view('sipeka.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->route('sipeka.dashboard');
        }

        return back()->withErrors(['email' => 'Email atau password salah.'])->withInput();
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('sipeka.login');
    }

    // ==================== PERIOD SELECT ====================

    public function periodSelect()
    {
        $currentYear   = date('Y');
        $years         = range($currentYear, $currentYear - 5);
        $activePeriod  = session('active_period', $currentYear);
        return view('sipeka.period-select', compact('years', 'activePeriod'));
    }

    public function periodSet(Request $request)
    {
        $request->validate(['period_year' => 'required|integer|min:2020|max:2099']);
        session(['active_period' => $request->period_year]);
        return redirect()->route('sipeka.dashboard');
    }

    // ==================== DASHBOARD ====================

    public function dashboard()
    {
        return view('sipeka.dashboard', $this->dashboardData());
    }

    /**
     * Cetak Dashboard sebagai PDF A4 portrait (dibuka di tab baru untuk dilihat/disimpan).
     */
    public function dashboardPrint()
    {
        $data = $this->dashboardData();
        $data['sourceOptions'] = Complaint::sourceOptions();
        $data['printedBy']     = Auth::user()->name;
        $data['logoKab']       = $this->getLogoBase64('logo-kabupaten-bandung.png');
        $data['logoRsud']      = $this->getLogoBase64('logo-rsud.png');

        $pdf = Pdf::loadView('pdf.dashboard', $data)
            ->setPaper('a4', 'portrait')
            ->setOption('isHtml5ParserEnabled', true)
            ->setOption('defaultFont', 'Arial');

        return $pdf->stream('Dashboard-SIPEKA-' . $data['period'] . '-' . now()->format('Ymd-His') . '.pdf');
    }

    private function dashboardData(): array
    {
        $user        = Auth::user();
        $period      = session('active_period', date('Y'));
        $query       = $this->getComplaintQuery($user)->where('period_year', $period);

        $stats = [
            'total'         => (clone $query)->count(),
            'pending'       => (clone $query)->where('status', 'pending')->count(),
            'in_progress'   => (clone $query)->where('status', 'in_progress')->count(),
            'resolved'      => (clone $query)->where('status', 'resolved')->count(),
            'rejected'      => (clone $query)->where('status', 'rejected')->count(),
            // Sumber
            'direct'         => (clone $query)->where('source', 'direct')->count(),
            'google_review'  => (clone $query)->where('source', 'google_review')->count(),
            'instagram_dm'   => (clone $query)->where('source', 'instagram_dm')->count(),
            'call_center'    => (clone $query)->where('source', 'call_center')->count(),
            'google_form'    => (clone $query)->where('source', 'google_form')->count(),
            'sosmed_comment' => (clone $query)->where('source', 'sosmed_comment')->count(),
            'mobile_jkn'     => (clone $query)->where('source', 'mobile_jkn')->count(),
            'elapor'         => (clone $query)->where('source', 'elapor')->count(),
            'kotak_saran'    => (clone $query)->where('source', 'kotak_saran')->count(),
            'lainnya'        => (clone $query)->where('source', 'lainnya')->count(),
        ];

        // Keluhan bulan ini
        $stats['this_month'] = (clone $query)->whereMonth('created_at', now()->month)->count();

        // Belum diteruskan ke bidang
        $stats['not_forwarded'] = (clone $query)->whereNull('assigned_to_department_id')->count();

        // Sudah diteruskan tapi belum ada tanggapan
        $stats['waiting_response'] = (clone $query)
            ->whereNotNull('assigned_to_department_id')
            ->whereDoesntHave('responses')
            ->count();

        // Notifikasi: keluhan baru yang belum ditangani milik user ini
        $newComplaints = (clone $query)->where('status', 'pending')
            ->whereDate('created_at', today())
            ->count();

        // Monitoring per bidang: hanya bidang yang menerima ≥1 keluhan di periode ini
        $allDepts = \App\Models\Department::where('is_active', true)->get();
        $departmentStats = $allDepts->map(function($dept) use ($period) {
            $total     = \App\Models\Complaint::where('assigned_to_department_id', $dept->id)
                            ->where('period_year', $period)->count();
            if ($total === 0) return null;
            $responded = \App\Models\Complaint::where('assigned_to_department_id', $dept->id)
                            ->where('period_year', $period)->whereHas('responses')->count();
            return [
                'name'      => $dept->name,
                'total'     => $total,
                'responded' => $responded,
                'pending'   => $total - $responded,
            ];
        })->filter()->values();

        $recentComplaints = (clone $query)
            ->with(['assignedToDepartment'])
            ->latest()
            ->limit(5)
            ->get();

        // Data trend per bulan untuk tahun aktif
        $monthlyData = [];
        for ($m = 1; $m <= 12; $m++) {
            $monthlyData[$m] = (clone $query)->whereMonth('created_at', $m)->count();
        }

        return compact('stats', 'recentComplaints', 'period', 'newComplaints', 'monthlyData', 'departmentStats');
    }

    // ==================== COMPLAINTS ====================

    public function index(Request $request)
    {
        $user   = Auth::user();
        $period = session('active_period', date('Y'));

        $query = $this->getComplaintQuery($user)
            ->where('period_year', $period)
            ->with(['assignedToDepartment', 'ccDepartments']);

        // Filter
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('reporter_name', 'like', '%' . $request->search . '%')
                  ->orWhere('complaint_number', 'like', '%' . $request->search . '%')
                  ->orWhere('complaint_description', 'like', '%' . $request->search . '%');
            });
        }
        if ($request->filled('source'))    $query->fromSource($request->source);
        if ($request->filled('status'))    $query->where('status', $request->status);
        if ($request->filled('type'))      $query->where('complaint_type', $request->type);
        if ($request->filled('date_from')) $query->whereDate('created_at', '>=', $request->date_from);
        if ($request->filled('date_to'))   $query->whereDate('created_at', '<=', $request->date_to);

        // Stats untuk kolom "belum selesai" & "sudah selesai"
        $statsQuery = $this->getComplaintQuery($user)->where('period_year', $period);
        $statsCount = [
            'total'       => (clone $statsQuery)->count(),
            'pending'     => (clone $statsQuery)->whereIn('status', ['pending', 'in_progress'])->count(),
            'resolved'    => (clone $statsQuery)->where('status', 'resolved')->count(),
            'new_today'   => (clone $statsQuery)->whereDate('created_at', today())->count(),
        ];

        $complaints = $query->latest()->paginate(15);

        return view('sipeka.complaints.index', compact('complaints', 'statsCount', 'period'));
    }

    public function create()
    {
        $departments = Department::where('is_active', true)->get();
        $period      = session('active_period', date('Y'));
        return view('sipeka.complaints.create', compact('departments', 'period'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'source'                    => 'nullable|string',
            'source_details'            => 'nullable|string',
            'laporan_via'               => 'nullable|array',
            'laporan_via.*'             => 'string',
            'reporter_name'             => 'required|string|max:255',
            'reporter_phone'            => 'nullable|string|max:20',
            'reporter_username'         => 'nullable|string|max:255',
            'reporter_nik'              => 'nullable|string|max:20',
            'reporter_birth_date'       => 'nullable|date',
            'reporter_address'          => 'nullable|string',
            'patient_name'              => 'nullable|string|max:255',
            'patient_medical_record'    => 'nullable|string|max:50',
            'complaint_type'            => 'required|string',
            'profesi'                   => 'nullable|array',
            'petugas_matrix'            => 'nullable|array',
            'fasilitas_matrix'          => 'nullable|array',
            'sistem_masalah'            => 'nullable|array',
            'sistem_masalah_lainnya'    => 'nullable|string|max:255',
            'complaint_location'        => 'nullable|string|max:255',
            'incident_date'             => 'nullable|date',
            'complaint_description'     => 'required|string',
            'assigned_to_department_id' => 'nullable|exists:departments,id',
            'priority'                  => 'nullable|in:low,medium,high,urgent',
            'internal_notes'            => 'nullable|string',
            'cc_department_ids'         => 'nullable|array',
            'cc_department_ids.*'       => 'exists:departments,id',
        ]);

        // Map laporan_via to source and sumber_laporan
        if (!empty($validated['laporan_via'])) {
            $validated['source']         = $validated['laporan_via'][0];
            $validated['sumber_laporan'] = $validated['laporan_via'];
        }
        unset($validated['laporan_via']);

        $validated['status']      = 'pending';
        $validated['priority']    = $validated['priority'] ?? 'medium';
        $validated['created_by']  = Auth::id();
        $validated['period_year'] = session('active_period', date('Y'));

        // Remove cc_department_ids — not a DB column
        $ccDepartmentIds = $validated['cc_department_ids'] ?? [];
        unset($validated['cc_department_ids']);

        $complaint = Complaint::create($validated);

        if (!empty($ccDepartmentIds)) {
            $complaint->ccDepartments()->sync($ccDepartmentIds);
        }

        return redirect()->route('sipeka.complaints.show', $complaint)
            ->with('success', '✅ Keluhan berhasil diinput! Nomor: ' . $complaint->complaint_number);
    }

    public function show(Complaint $complaint)
    {
        $this->authorizeComplaint($complaint);
        $complaint->load([
            'assignedToDepartment',
            'assignedToUser',
            'creator',
            'responses.user.department',
            'ccDepartments',
            'statusHistories.user',
        ]);
        $departments = Department::where('is_active', true)->get();
        return view('sipeka.complaints.show', compact('complaint', 'departments'));
    }

    public function edit(Complaint $complaint)
    {
        $this->authorizeComplaint($complaint);
        $departments = Department::where('is_active', true)->get();
        return view('sipeka.complaints.edit', compact('complaint', 'departments'));
    }

    public function update(Request $request, Complaint $complaint)
    {
        $this->authorizeComplaint($complaint);

        $validated = $request->validate([
            'assigned_to_department_id' => 'nullable|exists:departments,id',
            'status'                    => 'required|in:pending,in_progress,resolved,rejected',
            'priority'                  => 'required|in:low,medium,high,urgent',
            'internal_notes'            => 'nullable|string',
            'cc_department_ids'         => 'nullable|array',
            'cc_department_ids.*'       => 'exists:departments,id',
        ]);

        if ($validated['status'] === 'resolved' && !$complaint->resolved_at) {
            $validated['resolved_at'] = now();
        }

        // Record status history before updating
        if (isset($validated['status']) && $complaint->status !== $validated['status']) {
            ComplaintStatusHistory::record($complaint, $validated['status'], Auth::id());
        }

        // Handle CC departments separately
        if ($request->has('cc_department_ids')) {
            $complaint->ccDepartments()->sync($request->cc_department_ids ?? []);
        }
        unset($validated['cc_department_ids']);

        $complaint->update($validated);

        return redirect()->route('sipeka.complaints.show', $complaint)
            ->with('success', 'Keluhan berhasil diperbarui!');
    }

    public function updateFull(Request $request, Complaint $complaint)
    {
        $this->authorizeComplaint($complaint);

        $validated = $request->validate([
            'source'                    => 'nullable|string',
            'source_details'            => 'nullable|string',
            'laporan_via'               => 'nullable|array',
            'reporter_name'             => 'required|string|max:255',
            'reporter_phone'            => 'nullable|string|max:20',
            'reporter_username'         => 'nullable|string|max:255',
            'reporter_nik'              => 'nullable|string|max:20',
            'reporter_birth_date'       => 'nullable|date',
            'reporter_address'          => 'nullable|string',
            'patient_name'              => 'nullable|string|max:255',
            'complaint_type'            => 'nullable|string',
            'petugas_matrix'            => 'nullable|array',
            'fasilitas_matrix'          => 'nullable|array',
            'sistem_masalah'            => 'nullable|array',
            'sistem_masalah_lainnya'    => 'nullable|string|max:255',
            'complaint_location'        => 'nullable|string|max:255',
            'incident_date'             => 'nullable|date',
            'complaint_description'     => 'required|string',
            'assigned_to_department_id' => 'nullable|exists:departments,id',
            'status'                    => 'nullable|in:pending,in_progress,resolved,rejected',
            'priority'                  => 'nullable|in:low,medium,high,urgent',
            'internal_notes'            => 'nullable|string',
            'cc_department_ids'         => 'nullable|array',
            'cc_department_ids.*'       => 'exists:departments,id',
        ]);

        // Update source dari laporan_via jika ada
        if (!empty($request->laporan_via)) {
            $validated['source']         = $request->laporan_via[0];
            $validated['sumber_laporan'] = $request->laporan_via;
        }
        unset($validated['laporan_via']);

        if (isset($validated['status']) && $validated['status'] === 'resolved' && !$complaint->resolved_at) {
            $validated['resolved_at'] = now();
        }

        // Record status history
        if (isset($validated['status']) && $complaint->status !== $validated['status']) {
            ComplaintStatusHistory::record($complaint, $validated['status'], Auth::id());
        }

        // Handle CC departments separately
        if ($request->has('cc_department_ids')) {
            $complaint->ccDepartments()->sync($request->cc_department_ids ?? []);
        }
        unset($validated['cc_department_ids']);

        $complaint->update($validated);

        return redirect()->route('sipeka.complaints.show', $complaint)
            ->with('success', '✅ Keluhan berhasil diupdate!');
    }

    public function respond(Request $request, Complaint $complaint)
    {
        $request->validate([
            'response_text'           => 'nullable|string',
            'response_type'           => 'required|in:comment,status_update,resolution',
            'followup_action'         => 'nullable|string',
            'followup_result'         => 'nullable|string',
            'followup_by'             => 'nullable|string',
            'followup_date'           => 'nullable|date',
            'followup_status'         => 'nullable|in:belum,proses,selesai',
            'documentation_files'     => 'nullable|array',
            'documentation_files.*'   => 'file|max:5120|mimes:jpg,jpeg,png,pdf,doc,docx',
        ]);

        DB::transaction(function () use ($request, $complaint) {
            // Handle file upload dokumentasi
            $docFiles = [];
            if ($request->hasFile('documentation_files')) {
                foreach ($request->file('documentation_files') as $file) {
                    $path       = $file->store('documentation', 'public');
                    $docFiles[] = [
                        'path'          => $path,
                        'original_name' => $file->getClientOriginalName(),
                    ];
                }
            }

            $complaint->responses()->create([
                'user_id'             => Auth::id(),
                'response_text'       => $request->response_text ?? '',
                'response_type'       => $request->response_type,
                'followup_action'     => $request->followup_action,
                'followup_result'     => $request->followup_result,
                'documentation_files' => $docFiles ?: null,
                'followup_by'         => $request->followup_by,
                'followup_date'       => $request->followup_date,
                'followup_status'     => $request->followup_status ?? 'belum',
            ]);

            $newStatus = null;
            if ($request->response_type === 'resolution' || $request->followup_status === 'selesai') {
                $newStatus = 'resolved';
            } elseif ($request->followup_status === 'proses' && $complaint->status === 'pending') {
                $newStatus = 'in_progress';
            }

            if ($newStatus && $complaint->status !== $newStatus) {
                ComplaintStatusHistory::record($complaint, $newStatus, Auth::id());
                $updates = ['status' => $newStatus];
                if ($newStatus === 'resolved' && !$complaint->resolved_at) {
                    $updates['resolved_at'] = now();
                }
                $complaint->update($updates);
            }
        });

        return back()->with('success', '✅ Tindak lanjut berhasil disimpan!');
    }

    public function quickStatus(Request $request, Complaint $complaint)
    {
        $this->authorizeComplaint($complaint);
        if (!Auth::user()->hasAnyPermission(['*', 'view_all_complaints'])) {
            abort(403);
        }

        $request->validate(['status' => 'required|in:pending,in_progress,resolved,rejected']);

        $newStatus = $request->status;
        if ($complaint->status !== $newStatus) {
            ComplaintStatusHistory::record($complaint, $newStatus, Auth::id());
            $updates = ['status' => $newStatus];
            if ($newStatus === 'resolved' && !$complaint->resolved_at) {
                $updates['resolved_at'] = now();
            }
            $complaint->update($updates);
        }

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'status' => $newStatus]);
        }
        return back()->with('success', 'Status berhasil diubah.');
    }

    public function manual()
    {
        return view('sipeka.manual');
    }

    public function followupIndex(Request $request)
    {
        $user   = Auth::user();
        $period = session('active_period', date('Y'));

        $query = \App\Models\Complaint::with(['assignedToDepartment', 'creator'])
            ->whereNotNull('assigned_to_department_id')
            ->whereDoesntHave('responses')
            ->where('period_year', $period);

        // Kepala Bidang: hanya dept-nya
        if (!$user->hasAnyPermission(['*', 'view_all_complaints', 'receive_complaints'])) {
            $query->where('assigned_to_department_id', $user->department_id);
        }

        $query->orderByRaw("CASE priority
            WHEN 'urgent' THEN 1
            WHEN 'high'   THEN 2
            WHEN 'medium' THEN 3
            WHEN 'low'    THEN 4
            ELSE 5 END")
            ->orderBy('created_at', 'asc');

        $complaints    = $query->get();
        $followupCount = $complaints->count();

        return view('sipeka.followup.index', compact('complaints', 'followupCount', 'period'));
    }

    // ==================== HELPERS ====================

    /**
     * Ambil logo dari public/images sebagai base64 (untuk DomPDF).
     */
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

    private function getComplaintQuery($user)
    {
        $query = Complaint::query();
        if ($user->hasPermission('*') || $user->hasPermission('view_all_complaints')) {
            return $query;
        }
        if ($user->hasPermission('view_reports')) {
            return $query->whereHas('assignedToDepartment', fn ($q) => $q
                ->where('parent_id', $user->department_id)
                ->orWhere('id', $user->department_id));
        }
        if ($user->hasPermission('view_department_complaints')) {
            return $query->where(function ($q) use ($user) {
                $q->where('assigned_to_department_id', $user->department_id)
                  ->orWhereHas('ccDepartments', fn ($q2) => $q2->where('departments.id', $user->department_id));
            });
        }
        return $query->where('assigned_to_user_id', $user->id);
    }

    private function authorizeComplaint(Complaint $complaint)
    {
        $user = Auth::user();
        if ($user->hasPermission('*') || $user->hasPermission('view_all_complaints')) return;

        if ($user->hasPermission('view_department_complaints')) {
            // Ensure ccDepartments is loaded
            $complaint->loadMissing('ccDepartments');
            if ($complaint->assigned_to_department_id === $user->department_id) return;
            if ($complaint->ccDepartments->contains('id', $user->department_id)) return;
        }

        if ($complaint->assigned_to_user_id === $user->id) return;
        abort(403, 'Anda tidak memiliki akses ke keluhan ini.');
    }
}
