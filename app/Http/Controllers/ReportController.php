<?php

namespace App\Http\Controllers;

use App\Models\ActivityUpdate;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function __invoke(Request $request): View
    {
        $data = $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);

        $from = $data['from'] ?? now()->subDays(7)->toDateString();
        $to = $data['to'] ?? now()->toDateString();

        $updates = ActivityUpdate::query()
            ->with('activity')
            ->whereBetween('performed_at', [
                $from.' 00:00:00',
                $to.' 23:59:59',
            ])
            ->latest('performed_at')
            ->get();

        return view('reports.index', [
            'from' => $from,
            'to' => $to,
            'updates' => $updates,
            'groupedByDay' => $updates->groupBy(fn (ActivityUpdate $update): string => $update->performed_at->toDateString()),
        ]);
    }
}
