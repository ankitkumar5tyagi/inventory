<x-Layout>
    <div class="auth-card">
        <section class="auth-aside">
            <a class="brand" href="/">
                <span class="brand-mark"><svg viewBox="0 0 24 24"><path d="M4 7.5 12 3l8 4.5v9L12 21l-8-4.5v-9Z"/><path d="m4.5 7.5 7.5 4 7.5-4M12 20v-8.5"/></svg></span>
                <span>Inventory<span>Manager</span></span>
            </a>
            <div class="auth-aside-copy"><h2>Start your inventory workspace.</h2><p>Create an account and bring items, stock movements and parties together.</p></div>
            <div class="auth-aside-footer">© {{ date('Y') }} Inventory Manager</div>
        </section>
        <section class="auth-form-wrap">
            <h1>Create account</h1>
            <p class="auth-subtitle">Set up your Inventory Manager profile.</p>
            <form method="POST" action="{{ route('register.submit') }}">
                @csrf
                <div class="inputdiv">
                    <label for="name">Full name</label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" placeholder="Your name" autocomplete="name" @error('name') style="border-color: red;"@enderror>
                    @error('name')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
                </div>
                <div class="inputdiv">
                    <label for="email">Email address</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" placeholder="you@example.com" autocomplete="email" @error('email') style="border-color: red;"@enderror>
                    @error('email')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
                </div>
                <div class="inputdiv">
                    <label for="password">Password</label>
                    <input type="password" name="password" id="password" placeholder="Minimum 8 characters" autocomplete="new-password" @error('password') style="border-color: red;"@enderror>
                    @error('password')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
                </div>
                <div class="inputdiv">
                    <label for="password_confirmation">Confirm password</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" placeholder="Re-enter password" autocomplete="new-password">
                </div>
                <button class="btn" type="submit">Create account</button>
            </form>
            <p class="auth-switch">Already have an account? <a href="{{ route('login') }}">Sign in</a></p>
        </section>
    </div>
</x-Layout>