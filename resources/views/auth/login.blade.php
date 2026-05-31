<x-auth-card>
    <header class="page-head">
        <p>Secure access</p>
        <h1>Sign in</h1>
    </header>

    <form method="post" action="{{ route('login') }}" class="form-stack">
        @csrf
        <label>
            Email
            <input name="email" type="email" value="{{ old('email', 'support@example.com') }}" required autofocus>
        </label>
        <label>
            Password
            <input name="password" type="password" required>
        </label>
        <label class="check-row">
            <input name="remember" type="checkbox" value="1">
            Remember me
        </label>
        <button class="primary" type="submit">Sign in</button>
    </form>

    <p class="muted">Seed login: support@example.com / password</p>
    <p class="muted"><a href="{{ route('register') }}">Create personnel profile</a></p>
</x-auth-card>
