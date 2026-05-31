<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\ActivityUpdate;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ActivityUpdateController extends Controller
{
    public function store(Request $request, Activity $activity): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:done,pending'],
            'remark' => ['nullable', 'string', 'max:2000'],
            'performed_at' => ['nullable', 'date'],
        ]);

        $user = $request->user();

        ActivityUpdate::query()->create([
            'activity_id' => $activity->id,
            'user_id' => $user->id,
            'status' => $data['status'],
            'remark' => $data['remark'] ?? null,
            'performed_at' => $data['performed_at'] ?? now(),
            'updater_name' => $user->name,
            'updater_email' => $user->email,
            'updater_phone' => $user->phone,
            'updater_role' => $user->role,
            'updater_team' => $user->team,
        ]);

        return back()->with('status', 'Activity update recorded.');
    }
}
