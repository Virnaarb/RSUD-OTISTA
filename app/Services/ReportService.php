<?php

namespace App\Services;

use App\Models\Complaint;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class ReportService
{
    public function getComplaintStatistics(string $period = 'month', ?string $startDate = null, ?string $endDate = null): array
    {
        $query = Complaint::query();

        // Filter berdasarkan periode
        if ($startDate && $endDate) {
            $query->whereBetween('created_at', [$startDate, $endDate]);
        } else {
            // Default bulan ini
            $query->whereMonth('created_at', now()->month)
                  ->whereYear('created_at', now()->year);
        }

        $complaints = $query->get();

        return [
            'total_complaints' => $complaints->count(),
            'source_breakdown' => $this->getSourceBreakdown($complaints),
            'location_breakdown' => $this->getLocationBreakdown($complaints),
            'type_breakdown' => $this->getTypeBreakdown($complaints),
            'status_breakdown' => $this->getStatusBreakdown($complaints),
            'department_breakdown' => $this->getDepartmentBreakdown($complaints),
            'daily_trend' => $this->getDailyTrend($complaints),
            'weekly_trend' => $this->getWeeklyTrend($complaints),
        ];
    }

    private function getSourceBreakdown(Collection $complaints): array
    {
        $breakdown = $complaints->groupBy('source')->map(function ($group) {
            return $group->count();
        });

        $total = $complaints->count();
        
        return [
            'google_review' => [
                'count' => $breakdown->get('google_review', 0),
                'percentage' => $total > 0 ? round(($breakdown->get('google_review', 0) / $total) * 100) : 0,
                'label' => 'Google Review'
            ],
            'instagram_dm' => [
                'count' => $breakdown->get('instagram_dm', 0),
                'percentage' => $total > 0 ? round(($breakdown->get('instagram_dm', 0) / $total) * 100) : 0,
                'label' => 'Instagram DM'
            ],
            'call_center' => [
                'count' => $breakdown->get('call_center', 0),
                'percentage' => $total > 0 ? round(($breakdown->get('call_center', 0) / $total) * 100) : 0,
                'label' => 'Call Center'
            ],
        ];
    }

    private function getLocationBreakdown(Collection $complaints): array
    {
        return $complaints->whereNotNull('complaint_location')
            ->groupBy('complaint_location')
            ->map(function ($group) {
                return $group->count();
            })
            ->sortDesc()
            ->take(10)
            ->toArray();
    }

    private function getTypeBreakdown(Collection $complaints): array
    {
        $breakdown = $complaints->groupBy('complaint_type')->map(function ($group) {
            return $group->count();
        });

        return [
            'pelayanan' => $breakdown->get('pelayanan', 0),
            'fasilitas' => $breakdown->get('fasilitas', 0),
            'administrasi' => $breakdown->get('administrasi', 0),
            'lainnya' => $breakdown->get('lainnya', 0),
        ];
    }

    private function getStatusBreakdown(Collection $complaints): array
    {
        return $complaints->groupBy('status')->map(function ($group) {
            return $group->count();
        })->toArray();
    }

    private function getDepartmentBreakdown(Collection $complaints): array
    {
        return $complaints->whereNotNull('assigned_to_department_id')
            ->load('assignedToDepartment')
            ->groupBy('assignedToDepartment.name')
            ->map(function ($group) {
                return $group->count();
            })
            ->sortDesc()
            ->toArray();
    }

    private function getDailyTrend(Collection $complaints): array
    {
        return $complaints->groupBy(function ($complaint) {
            return $complaint->created_at->format('Y-m-d');
        })->map(function ($group) {
            return $group->count();
        })->toArray();
    }

    private function getWeeklyTrend(Collection $complaints): array
    {
        return $complaints->groupBy(function ($complaint) {
            return $complaint->created_at->format('Y-W');
        })->map(function ($group) {
            return $group->count();
        })->toArray();
    }

    public function getComplaintsByDepartment(int $departmentId, ?string $startDate = null, ?string $endDate = null): Collection
    {
        $query = Complaint::where('assigned_to_department_id', $departmentId)
            ->with(['assignedToDepartment', 'assignedToUser', 'creator', 'responses']);

        if ($startDate && $endDate) {
            $query->whereBetween('created_at', [$startDate, $endDate]);
        }

        return $query->orderBy('created_at', 'desc')->get();
    }

    public function generateQRCode(string $url): string
    {
        // Untuk sementara return placeholder, nanti bisa pakai library QR Code
        return "data:image/svg+xml;base64," . base64_encode('
            <svg width="100" height="100" xmlns="http://www.w3.org/2000/svg">
                <rect width="100" height="100" fill="white"/>
                <text x="50" y="50" text-anchor="middle" fill="black">QR</text>
            </svg>
        ');
    }

    public function getComplaintSamples(int $limit = 3): Collection
    {
        return Complaint::with(['assignedToDepartment'])
            ->latest()
            ->limit($limit)
            ->get();
    }
}