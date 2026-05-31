<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\ActivityUpdate;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $data = $request->validate([
            'date' => ['nullable', 'date'],
        ]);

        $date = $data['date'] ?? now()->toDateString();

        $updates = ActivityUpdate::query()
            ->with(['activity', 'user'])
            ->whereDate('performed_at', $date)
            ->latest('performed_at')
            ->get();

        $activityIdsUpdatedToday = $updates->pluck('activity_id')->unique();

        $pendingActivities = Activity::query()
            ->where('is_active', true)
            ->whereNotIn('id', $activityIdsUpdatedToday)
            ->orderBy('category')
            ->orderBy('title')
            ->get();

        return view('dashboard', [
            'date' => $date,
            'updates' => $updates,
            'pendingActivities' => $pendingActivities,
            'doneCount' => $updates->where('status', ActivityUpdate::STATUS_DONE)->count(),
            'pendingCount' => $updates->where('status', ActivityUpdate::STATUS_PENDING)->count() + $pendingActivities->count(),
            'totalActivities' => Activity::query()->where('is_active', true)->count(),
        ]);
    }
}
