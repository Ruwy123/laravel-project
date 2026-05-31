<x-layouts.app>
    <header class="page-head split">
        <div>
            <p>Activity history</p>
            <h1>Reports</h1>
        </div>
        <form class="inline-filter" method="get" action="{{ route('reports.index') }}">
            <input name="from" type="date" value="{{ $from }}">
            <input name="to" type="date" value="{{ $to }}">
            <button type="submit">Run report</button>
        </form>
    </header>

    <section class="metrics">
        <article>
            <span>{{ $updates->count() }}</span>
            <p>Total updates</p>
        </article>
        <article>
            <span>{{ $updates->where('status', 'done')->count() }}</span>
            <p>Done</p>
        </article>
        <article>
            <span>{{ $updates->where('status', 'pending')->count() }}</span>
            <p>Pending</p>
        </article>
    </section>

    @forelse ($groupedByDay as $day => $dayUpdates)
        <section class="panel">
            <div class="section-head">
                <div>
                    <p>{{ \Illuminate\Support\Carbon::parse($day)->format('l') }}</p>
                    <h2>{{ \Illuminate\Support\Carbon::parse($day)->format('M j, Y') }}</h2>
                </div>
                <span class="count">{{ $dayUpdates->count() }} updates</span>
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Time</th>
                            <th>Activity</th>
                            <th>Status</th>
                            <th>Remark</th>
                            <th>Personnel bio</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($dayUpdates as $update)
                            <tr>
                                <td>{{ $update->performed_at->format('H:i') }}</td>
                                <td>{{ $update->activity->title }}</td>
                                <td><span class="status {{ $update->status }}">{{ ucfirst($update->status) }}</span></td>
                                <td>{{ $update->remark ?: 'No remark supplied.' }}</td>
                                <td>
                                    <strong>{{ $update->updater_name }}</strong>
                                    <small>{{ $update->updater_email }} | {{ $update->updater_phone ?: 'No phone' }} | {{ $update->updater_role }}</small>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    @empty
        <section class="panel empty">No activity history found for the selected duration.</section>
    @endforelse
</x-layouts.app>
