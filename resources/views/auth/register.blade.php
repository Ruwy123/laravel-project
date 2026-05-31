<x-auth-card>
    <header class="page-head">
        <p>Personnel profile</p>
        <h1>Create account</h1>
    </header>

    <form method="post" action="{{ route('register') }}" class="form-stack">
        @csrf
        <div class="grid two">
            <label>
                Full name
                <input name="name" value="{{ old('name') }}" required>
            </label>
            <label>
                Email
                <input name="email" type="email" value="{{ old('email') }}" required>
            </label>
            <label>
                Phone
                <input name="phone" value="{{ old('phone') }}">
            </label>
            <label>
                Role
                <input name="role" value="{{ old('role', 'Support Analyst') }}" required>
            </label>
            <label>
                Team
                <input name="team" value="{{ old('team', 'Applications Support') }}" required>
            </label>
            <span></span>
            <label>
                Password
                <input name="password" type="password" required>
            </label>
            <label>
                Confirm password
                <input name="password_confirmation" type="password" required>
            </label>
        </div>
        <button class="primary" type="submit">Create account</button>
    </form>

    <p class="muted"><a href="{{ route('login') }}">Back to sign in</a></p>
</x-auth-card>
