<x-layouts.app>
    <header class="page-head split">
        <div>
            <p>Activity register</p>
            <h1>Activities</h1>
        </div>
        <a class="button primary" href="{{ route('activities.create') }}">New activity</a>
    </header>

    <section class="activity-list">
        @foreach ($activities as $activity)
            <article class="panel activity-row" id="activity-{{ $activity->id }}">
                <div class="activity-main">
                    <div>
                        <p>{{ $activity->category }}</p>
                        <h2>{{ $activity->title }}</h2>
                        <span>{{ $activity->description }}</span>
                    </div>
                    <div class="activity-actions">
                        <span class="status {{ $activity->is_active ? 'done' : 'pending' }}">{{ $activity->is_active ? 'Active' : 'Inactive' }}</span>
                        <a href="{{ route('activities.edit', $activity) }}">Edit</a>
                    </div>
                </div>

                <form method="post" action="{{ route('activities.updates.store', $activity) }}" class="update-form">
                    @csrf
                    <label>
                        Status
                        <select name="status" required>
                            <option value="done">Done</option>
                            <option value="pending">Pending</option>
                        </select>
                    </label>
                    <label>
                        Time done
                        <input name="performed_at" type="datetime-local" value="{{ now()->format('Y-m-d\\TH:i') }}">
                    </label>
                    <label class="wide">
                        Remark
                        <input name="remark" placeholder="Variance, blocker, next action, or handover note">
                    </label>
                    <button type="submit">Record update</button>
                </form>
            </article>
        @endforeach
    </section>
</x-layouts.app>
