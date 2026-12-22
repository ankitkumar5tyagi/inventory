<x-Layout>
    <div class="auth-card">
        <section class="auth-aside">
            <a class="brand" href="/">
                <span class="brand-mark"><svg viewBox="0 0 24 24"><path d="M4 7.5 12 3l8 4.5v9L12 21l-8-4.5v-9Z"/><path d="m4.5 7.5 7.5 4 7.5-4M12 20v-8.5"/></svg></span>
                <span>Inventory<span>Manager</span></span>
            </a>
            <div class="auth-aside-copy"><h2>Manage inventory with confidence.</h2><p>Fast, accurate control over every stock movement and master record.</p></div>
            <div class="auth-aside-footer">© {{ date('Y') }} Inventory Manager</div>
        </section>
        <section class="auth-form-wrap">
            <h1>Welcome back</h1>
            <p class="auth-subtitle">Sign in to continue to your workspace.</p>
            <form method="POST" action="{{ route('login.submit') }}">
                @csrf
                <div class="inputdiv">
                    <label for="email">Email address</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" placeholder="you@example.com" autocomplete="email" @error('email') style="border-color: red;"@enderror>
                    @error('email')<span class="text-red-600">{{ $message }}</span>@enderror
                </div>
                <div class="inputdiv">
                    <label for="password">Password</label>
                    <input type="password" name="password" id="password" placeholder="Enter your password" autocomplete="current-password" @error('password') style="border-color: red;"@enderror>
                    @error('password')<span class="text-red-600">{{ $message }}</span>@enderror
                </div>
                <label class="remember-row" for="remember"><input type="checkbox" name="remember" id="remember"> Remember me</label>
                @session('error')<p class="text-red-600">{{ session('error') }}</p>@endsession
                <button class="btn" type="submit">Sign in</button>
            </form>
            @if ($registrationOpen)
                <p class="auth-switch">New to Inventory Manager? <a href="{{ route('register') }}">Create account</a></p>
            @else
                <p class="auth-switch">Ask your administrator to create an account for you.</p>
            @endif
        </section>
    </div>
</x-Layout>