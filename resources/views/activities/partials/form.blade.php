<section class="panel form-panel">
    <form method="post" action="{{ $action }}" class="form-stack">
        @csrf
        @if ($method === 'put')
            @method('put')
        @endif

        <label>
            Title
            <input name="title" value="{{ old('title', $activity?->title) }}" required>
        </label>
        <label>
            Category
            <input name="category" value="{{ old('category', $activity?->category ?? 'Daily Operations') }}" required>
        </label>
        <label>
            Description
            <textarea name="description" rows="5">{{ old('description', $activity?->description) }}</textarea>
        </label>
        <label class="check-row">
            <input name="is_active" type="checkbox" value="1" @checked(old('is_active', $activity?->is_active ?? true))>
            Active
        </label>
        <button class="primary" type="submit">Save activity</button>
    </form>
</section>
