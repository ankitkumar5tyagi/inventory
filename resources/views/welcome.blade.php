<x-Layout>
    @guest
        <div class="auth-card">
            <section class="auth-aside">
                <a class="brand" href="/">
                    <span class="brand-mark">
                        <svg viewBox="0 0 24 24"><path d="M4 7.5 12 3l8 4.5v9L12 21l-8-4.5v-9Z"/><path d="m4.5 7.5 7.5 4 7.5-4M12 20v-8.5"/></svg>
                    </span>
                    <span>Inventory<span>Manager</span></span>
                </a>
                <div class="auth-aside-copy">
                    <h2>Everything you need, in one place.</h2>
                    <p>Manage stock, warehouses, parties and vouchers from a clean, focused workspace.</p>
                </div>
                <div class="auth-aside-footer">© {{ date('Y') }} Inventory Manager</div>
            </section>
            <section class="auth-form-wrap">
                <h1>Welcome back</h1>
                <p class="auth-subtitle">Sign in to continue to your inventory workspace.</p>
                <a class="btn" href="{{ route('login') }}">Sign in to your account</a>
                @if ($registrationOpen)
                    <p class="auth-switch">New to Inventory Manager? <a href="{{ route('register') }}">Create an account</a></p>
                @endif
            </section>
        </div>
    @endguest

    @auth
        <section class="dashboard-hero">
            <div>
                <h1>Welcome back, {{ Auth::user()->name }}</h1>
                <p>Here is what is happening in your inventory today.</p>
            </div>
            <div class="hero-icon">
                <svg viewBox="0 0 24 24"><path d="M4 7.5 12 3l8 4.5v9L12 21l-8-4.5v-9Z"/><path d="m4.5 7.5 7.5 4 7.5-4M12 20v-8.5"/></svg>
            </div>
        </section>

        <section class="metric-grid" aria-label="Inventory summary">
            @can('items.view')
                <a class="metric-card" href="{{ route('item.index') }}">
                    <div><span>Total items</span><strong>{{ $counts['items'] ?? 0 }}</strong></div>
                    <span class="metric-icon"><svg viewBox="0 0 24 24"><path d="M4 7h16v13H4zM8 7V4h8v3M4 12h16"/></svg></span>
                </a>
            @endcan
            @can('categories.view')
                <a class="metric-card" href="{{ route('category.index') }}">
                    <div><span>Categories</span><strong>{{ $counts['categories'] ?? 0 }}</strong></div>
                    <span class="metric-icon"><svg viewBox="0 0 24 24"><path d="M4 4h6v6H4zM14 4h6v6h-6zM4 14h6v6H4zM14 14h6v6h-6z"/></svg></span>
                </a>
            @endcan
            @can('voucher_entries.view')
                <a class="metric-card" href="{{ route('voucherEntry.index') }}">
                    <div><span>Vouchers</span><strong>{{ $counts['vouchers'] ?? 0 }}</strong></div>
                    <span class="metric-icon"><svg viewBox="0 0 24 24"><path d="M6 3h12v18H6zM9 7h6M9 11h6M9 15h3"/></svg></span>
                </a>
            @endcan
            @can('parties.view')
                <a class="metric-card" href="{{ route('party.index') }}">
                    <div><span>Parties</span><strong>{{ $counts['parties'] ?? 0 }}</strong></div>
                    <span class="metric-icon"><svg viewBox="0 0 24 24"><circle cx="9" cy="8" r="4"/><path d="M2 21c.5-5 3.5-8 7-8s6.5 3 7 8"/></svg></span>
                </a>
            @endcan
        </section>

        <div class="page-header">
            <div><h1>Quick actions</h1><p>Start a frequently used task</p></div>
        </div>
        <section class="quick-grid">
            @can('items.create')
                <a class="quick-card" href="{{ route('item.create') }}">
                    <span class="metric-icon"><svg viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg></span>
                    <div><strong>Add new item</strong><small>Create and categorize stock</small></div>
                </a>
            @endcan
            @can('voucher_types.create')
                <a class="quick-card" href="{{ route('voucher.create') }}">
                    <span class="metric-icon"><svg viewBox="0 0 24 24"><path d="M6 3h12v18H6zM9 7h6M9 11h6M9 15h3"/></svg></span>
                    <div><strong>Create voucher</strong><small>Record a stock transaction</small></div>
                </a>
            @endcan
            @can('party_groups.view')
                <a class="quick-card" href="{{ route('partyGroup.index') }}">
                    <span class="metric-icon"><svg viewBox="0 0 24 24"><circle cx="9" cy="8" r="4"/><path d="M2 21c.5-5 3.5-8 7-8s6.5 3 7 8"/></svg></span>
                    <div><strong>Manage parties</strong><small>View customers and suppliers</small></div>
                </a>
            @endcan
        </section>
    @endauth
</x-Layout>