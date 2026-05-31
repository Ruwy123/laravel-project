<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActivityController extends Controller
{
    public function index(): View
    {
        return view('activities.index', [
            'activities' => Activity::query()
                ->withCount('updates')
                ->orderByDesc('is_active')
                ->orderBy('category')
                ->orderBy('title')
                ->get(),
        ]);
    }

    public function create(): View
    {
        return view('activities.create');
    }

    public function store(Request $request): RedirectResponse
    {
        Activity::query()->create($this->validated($request));

        return redirect()->route('activities.index')->with('status', 'Activity created.');
    }

    public function edit(Activity $activity): View
    {
        return view('activities.edit', ['activity' => $activity]);
    }

    public function update(Request $request, Activity $activity): RedirectResponse
    {
        $activity->update($this->validated($request));

        return redirect()->route('activities.index')->with('status', 'Activity updated.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'category' => ['required', 'string', 'max:120'],
            'is_active' => ['sometimes', 'boolean'],
        ]) + ['is_active' => false];
    }
}
