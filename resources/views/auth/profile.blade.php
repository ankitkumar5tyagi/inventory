<x-layout title="Edit Profile">
    <div class="page-header">
        <div>
            <h1>My profile</h1>
            <p>Update your account details and password.</p>
        </div>
    </div>

    <section class="form-card profile-card">
        <div class="form-card-header profile-header">
            <span class="profile-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
            <div>
                <h1>Profile settings</h1>
                <p>{{ Auth::user()->email }}</p>
            </div>
        </div>

        <form method="POST" action="{{ route('profile.update') }}">
            @csrf
            @method('PUT')

            <div class="inputdiv">
                <label for="name">Full name</label>
                <input id="name" name="name" type="text" value="{{ old('name', Auth::user()->name) }}" maxlength="20" required>
                @error('name') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="inputdiv">
                <label for="email">Email address</label>
                <input id="email" name="email" type="email" value="{{ old('email', Auth::user()->email) }}" required>
                @error('email') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="inputdiv">
                <label for="password">New password <span class="optional-label">(optional)</span></label>
                <input id="password" name="password" type="password" autocomplete="new-password" minlength="8">
                @error('password') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="inputdiv">
                <label for="password_confirmation">Confirm new password</label>
                <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" minlength="8">
            </div>

            <div class="form-actions">
                <a class="btn btn-secondary" href="{{ route('logout') }}">Sign out</a>
                <button class="btn" type="submit">Save changes</button>
            </div>
        </form>
    </section>
</x-layout>
