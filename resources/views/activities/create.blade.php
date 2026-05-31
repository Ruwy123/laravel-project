<x-layouts.app>
    <header class="page-head">
        <p>Activity register</p>
        <h1>New activity</h1>
    </header>

    @include('activities.partials.form', [
        'action' => route('activities.store'),
        'method' => 'post',
        'activity' => null,
    ])
</x-layouts.app>
