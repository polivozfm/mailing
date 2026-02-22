<?php

namespace App\Http\Controllers;

use App\Models\Newsletter;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

final class ReportsController extends Controller
{
    public function dashboard()
    {
        $userId = Auth::id();

        $totals = Newsletter::query()
            ->where('created_by', $userId)
            ->selectRaw("
                SUM(CASE WHEN status='sent' THEN 1 ELSE 0 END) AS sent_newsletters,
                SUM(CASE WHEN status='failed' THEN 1 ELSE 0 END) AS failed_newsletters,
                SUM(CASE WHEN status='pending' THEN 1 ELSE 0 END) AS pending_newsletters,
                SUM(sent_count) AS total_sent_emails,
                SUM(failed_count) AS total_failed_emails
            ")
            ->first();

        // enviados por fecha (últimos 14 días)
        $series = Newsletter::query()
            ->where('created_by', $userId)
            ->whereNotNull('completed_at')
            ->where('completed_at', '>=', now()->subDays(14))
            ->selectRaw("DATE(completed_at) as day, SUM(sent_count) as sent_emails, SUM(failed_count) as failed_emails")
            ->groupBy(DB::raw("DATE(completed_at)"))
            ->orderBy('day')
            ->get();

        return view('reports.dashboard', compact('totals','series'));
    }
}

