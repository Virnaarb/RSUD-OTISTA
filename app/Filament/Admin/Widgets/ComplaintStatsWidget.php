<?php

namespace App\Filament\Admin\Widgets;

use App\Models\Complaint;
use App\Services\ReportService;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Auth;

class ComplaintStatsWidget extends BaseWidget
{
    protected function getStats(): array
    {
        $user = Auth::user();
        $reportService = new ReportService();
        
        // Filter berdasarkan permission user
        if ($user->hasPermission('*') || $user->hasPermission('view_all_complaints')) {
            $query = Complaint::query();
        } elseif ($user->hasPermission('view_department_complaints')) {
            $query = Complaint::where('assigned_to_department_id', $user->department_id);
        } else {
            $query = Complaint::where('assigned_to_user_id', $user->id);
        }

        $totalComplaints = $query->count();
        $pendingComplaints = $query->where('status', 'pending')->count();
        $inProgressComplaints = $query->where('status', 'in_progress')->count();
        $resolvedComplaints = $query->where('status', 'resolved')->count();
        
        // Keluhan bulan ini
        $thisMonthComplaints = (clone $query)->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();
        
        // Keluhan bulan lalu untuk perbandingan
        $lastMonthComplaints = (clone $query)->whereMonth('created_at', now()->subMonth()->month)
            ->whereYear('created_at', now()->subMonth()->year)
            ->count();
        
        $monthlyChange = $lastMonthComplaints > 0 
            ? (($thisMonthComplaints - $lastMonthComplaints) / $lastMonthComplaints) * 100 
            : 0;

        return [
            Stat::make('Total Keluhan', $totalComplaints)
                ->description('Semua keluhan yang masuk')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('primary'),
            
            Stat::make('Keluhan Bulan Ini', $thisMonthComplaints)
                ->description($monthlyChange >= 0 ? "+{$monthlyChange}% dari bulan lalu" : "{$monthlyChange}% dari bulan lalu")
                ->descriptionIcon($monthlyChange >= 0 ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-arrow-trending-down')
                ->color($monthlyChange >= 0 ? 'warning' : 'success'),
            
            Stat::make('Menunggu Tindakan', $pendingComplaints)
                ->description('Keluhan yang belum ditangani')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning'),
            
            Stat::make('Sedang Diproses', $inProgressComplaints)
                ->description('Keluhan dalam penanganan')
                ->descriptionIcon('heroicon-m-cog-6-tooth')
                ->color('info'),
            
            Stat::make('Selesai', $resolvedComplaints)
                ->description('Keluhan yang sudah diselesaikan')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success'),
            
            Stat::make('Tingkat Penyelesaian', $totalComplaints > 0 ? round(($resolvedComplaints / $totalComplaints) * 100, 1) . '%' : '0%')
                ->description('Persentase keluhan yang selesai')
                ->descriptionIcon('heroicon-m-chart-bar')
                ->color('success'),
        ];
    }
}