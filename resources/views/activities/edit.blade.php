<x-layouts.app>
    <header class="page-head">
        <p>Activity register</p>
        <h1>Edit activity</h1>
    </header>

    @include('activities.partials.form', [
        'action' => route('activities.update', $activity),
        'method' => 'put',
        'activity' => $activity,
    ])
</x-layouts.app>
