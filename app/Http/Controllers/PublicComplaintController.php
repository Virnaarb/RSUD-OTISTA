<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PublicComplaintController extends Controller
{
    public function index()
    {
        return view('public.index');
    }

    public function create()
    {
        return view('public.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'reporter_name' => 'required|string|max:255',
            'reporter_username' => 'nullable|string|max:255',
            'reporter_nik' => 'nullable|string|max:20',
            'reporter_birth_date' => 'nullable|date',
            'reporter_phone' => 'required|string|max:20',
            'reporter_address' => 'nullable|string',
            'patient_name' => 'nullable|string|max:255',
            'patient_medical_record' => 'nullable|string|max:50',
            'complaint_type' => 'required|in:pelayanan,fasilitas,administrasi,lainnya',
            'complaint_location' => 'nullable|string|max:255',
            'incident_date' => 'nullable|date',
            'complaint_description' => 'required|string',
            'attachments.*' => 'nullable|file|max:2048|mimes:jpg,jpeg,png,pdf,doc,docx',
        ]);

        // Handle file uploads
        $attachments = [];
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $path = $file->store('complaints', 'public');
                $attachments[] = $path;
            }
        }

        $validated['attachments'] = $attachments;
        $validated['status'] = 'pending';
        $validated['priority'] = 'medium';

        $complaint = Complaint::create($validated);

        return redirect()->route('complaint.success')
            ->with('complaint_number', $complaint->complaint_number);
    }

    public function success()
    {
        if (!session('complaint_number')) {
            return redirect()->route('home');
        }

        return view('public.success');
    }
}
