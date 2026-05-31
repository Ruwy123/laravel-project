<x-layouts.app>
    <header class="page-head split">
        <div>
            <p>Daily activity view</p>
            <h1>{{ \Illuminate\Support\Carbon::parse($date)->format('l, M j, Y') }}</h1>
        </div>
        <form class="inline-filter" method="get" action="{{ route('dashboard') }}">
            <input name="date" type="date" value="{{ $date }}">
            <button type="submit">View day</button>
        </form>
    </header>

    <section class="metrics">
        <article>
            <span>{{ $totalActivities }}</span>
            <p>Active activities</p>
        </article>
        <article>
            <span>{{ $doneCount }}</span>
            <p>Done updates</p>
        </article>
        <article>
            <span>{{ $pendingCount }}</span>
            <p>Pending or untouched</p>
        </article>
    </section>

    <section class="panel">
        <div class="section-head">
            <div>
                <p>Handover board</p>
                <h2>Updates recorded for the selected day</h2>
            </div>
            <a class="button" href="{{ route('activities.index') }}">Update activity</a>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Time</th>
                        <th>Activity</th>
                        <th>Status</th>
                        <th>Remark</th>
                        <th>Updated by</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($updates as $update)
                        <tr>
                            <td>{{ $update->performed_at->format('H:i') }}</td>
                            <td>
                                <strong>{{ $update->activity->title }}</strong>
                                <small>{{ $update->activity->category }}</small>
                            </td>
                            <td><span class="status {{ $update->status }}">{{ ucfirst($update->status) }}</span></td>
                            <td>{{ $update->remark ?: 'No remark supplied.' }}</td>
                            <td>
                                <strong>{{ $update->updater_name }}</strong>
                                <small>{{ $update->updater_role }} | {{ $update->updater_team }}</small>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="empty">No updates recorded for this day.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    @if ($pendingActivities->isNotEmpty())
        <section class="panel warning">
            <div class="section-head">
                <div>
                    <p>Needs attention</p>
                    <h2>Active activities without updates</h2>
                </div>
            </div>
            <div class="cards">
                @foreach ($pendingActivities as $activity)
                    <article class="activity-card">
                        <div>
                            <strong>{{ $activity->title }}</strong>
                            <small>{{ $activity->category }}</small>
                        </div>
                        <a href="{{ route('activities.index') }}#activity-{{ $activity->id }}">Record update</a>
                    </article>
                @endforeach
            </div>
        </section>
    @endif
</x-layouts.app>
