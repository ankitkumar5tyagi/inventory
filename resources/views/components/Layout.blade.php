<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $title ?? 'Inventory Manager' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="{{ !Auth::check() ? 'auth-page' : '' }}">
    <div class="app-shell">
        @auth
        <aside class="sidebar" id="sidebar">
            <a class="brand" href="/" aria-label="Inventory Manager home">
                <span class="brand-mark">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7.5 12 3l8 4.5v9L12 21l-8-4.5v-9Z"/><path d="m4.5 7.5 7.5 4 7.5-4M12 20v-8.5"/></svg>
                </span>
                <span>Inventory<span>Manager</span></span>
            </a>

            <nav class="side-nav" aria-label="Main navigation">
                @can('dashboard.view')
                    <p class="nav-label">Overview</p>
                    <a class="{{ request()->is('/') ? 'active' : '' }}" href="/">
                        <svg viewBox="0 0 24 24"><path d="M3 11 12 4l9 7"/><path d="M5 10v10h14V10M9 20v-6h6v6"/></svg>
                        <span>Dashboard</span>
                    </a>
                @endcan

                @canany(['items.view', 'categories.view', 'groups.view', 'units.view', 'godowns.view', 'boms.view', 'bom_items.view'])
                    <p class="nav-label">Inventory</p>
                    @can('items.view')
                        <a class="{{ request()->is('item*') ? 'active' : '' }}" href="{{ route('item.index') }}">
                            <svg viewBox="0 0 24 24"><path d="M4 7h16v13H4zM8 7V4h8v3M4 12h16"/></svg>
                            <span>Items</span>
                        </a>
                    @endcan
                    @can('categories.view')
                        <a class="{{ request()->is('category*') ? 'active' : '' }}" href="{{ route('category.index') }}">
                            <svg viewBox="0 0 24 24"><path d="M4 4h6v6H4zM14 4h6v6h-6zM4 14h6v6H4zM14 14h6v6h-6z"/></svg>
                            <span>Categories</span>
                        </a>
                    @endcan
                    @can('groups.view')
                        <a class="{{ request()->is('group*') ? 'active' : '' }}" href="{{ route('group.index') }}">
                            <svg viewBox="0 0 24 24"><circle cx="8" cy="8" r="3"/><circle cx="17" cy="9" r="2"/><path d="M2.5 19c.5-4 3-6 5.5-6s5 2 5.5 6M14 15c3.5-.8 6.5.8 7.5 4"/></svg>
                            <span>Groups</span>
                        </a>
                    @endcan
                    @can('units.view')
                        <a class="{{ request()->is('uom*') ? 'active' : '' }}" href="{{ route('uom.index') }}">
                            <svg viewBox="0 0 24 24"><path d="M4 19V5l16 14V5"/><path d="M8 12.5l4 3.5 4-3.5"/></svg>
                            <span>Units of Measure</span>
                        </a>
                    @endcan
                    @can('godowns.view')
                        <a class="{{ request()->is('godown*') ? 'active' : '' }}" href="{{ route('godown.index') }}">
                            <svg viewBox="0 0 24 24"><path d="M3 21V8l9-5 9 5v13M3 10h18M7 21v-7h10v7"/></svg>
                            <span>Godowns</span>
                        </a>
                    @endcan
                    @canany(['boms.view', 'bom_items.view'])
                        <a class="{{ request()->is('bom*') || request()->is('bomItem*') ? 'active' : '' }}" href="{{ Auth::user()->canAccess('boms.view') ? route('bom.index') : route('bomItem.index') }}">
                            <svg viewBox="0 0 24 24"><path d="M4 5h16v14H4zM8 9h8M8 13h5M8 17h3"/></svg>
                            <span>BOMs</span>
                        </a>
                    @endcanany
                @endcanany

                @canany(['voucher_types.view', 'voucher_entries.view', 'voucher_items.view', 'parties.view', 'party_groups.view', 'projects.view', 'project_groups.view'])
                    <p class="nav-label">Transactions</p>
                    @canany(['voucher_types.view', 'voucher_entries.view', 'voucher_items.view'])
                        <a class="{{ request()->is('voucher*') ? 'active' : '' }}" href="{{ Auth::user()->canAccess('voucher_types.view') ? route('voucher.index') : (Auth::user()->canAccess('voucher_entries.view') ? route('voucherEntry.index') : route('voucherItem.index')) }}">
                            <svg viewBox="0 0 24 24"><path d="M6 3h12v18H6zM9 7h6M9 11h6M9 15h3"/></svg>
                            <span>Vouchers</span>
                        </a>
                    @endcanany
                    @can('voucher_items.view')
                        <a class="{{ request()->routeIs('inventoryDaybook.*') ? 'active' : '' }}" href="{{ route('inventoryDaybook.index') }}">
                            <svg viewBox="0 0 24 24"><path d="M4 19V5M4 19h17M8 16v-5M13 16V7M18 16V9"/></svg>
                            <span>Inventory Daybook</span>
                        </a>
                    @endcan
                    @canany(['parties.view', 'party_groups.view'])
                        <a class="{{ request()->is('party*') ? 'active' : '' }}" href="{{ Auth::user()->canAccess('party_groups.view') ? route('partyGroup.index') : route('party.index') }}">
                            <svg viewBox="0 0 24 24"><circle cx="9" cy="8" r="4"/><path d="M2 21c.5-5 3.5-8 7-8s6.5 3 7 8M16 5c3 0 5 2 5 5M17 13c3 0 5 2 5 5"/></svg>
                            <span>Parties</span>
                        </a>
                    @endcanany
                    @canany(['projects.view', 'project_groups.view'])
                        <a class="{{ request()->is('project*') ? 'active' : '' }}" href="{{ Auth::user()->canAccess('projects.view') ? route('project.index') : route('projectGroup.index') }}">
                            <svg viewBox="0 0 24 24"><path d="M4 6h16v14H4zM8 3v6M16 3v6M4 10h16M8 14h3M8 17h7"/></svg>
                            <span>Projects</span>
                        </a>
                    @endcanany
                @endcanany

                @if (Auth::user()->is_admin)
                    <p class="nav-label">Administration</p>
                    <a class="{{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}">
                        <span>User access</span>
                    </a>
                @endif
            </nav>

            <a class="side-user {{ request()->routeIs('profile.*') ? 'active' : '' }}" href="{{ route('profile.edit') }}">
                <span class="avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                <span class="side-user-copy">
                    <strong>{{ Auth::user()->name }}</strong>
                    <small>View profile</small>
                </span>
                <svg viewBox="0 0 24 24"><path d="M10 17l5-5-5-5M15 12H3M14 3h6v18h-6"/></svg>
            </a>
        </aside>
        @endauth

        <div class="workspace">
            @auth
            <header class="topbar">
                <button class="menu-button" type="button" id="menuButton" aria-label="Open navigation" aria-controls="sidebar" aria-expanded="false">
                    <svg viewBox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <div class="topbar-title">
                    <span>{{ now()->format('l, d M Y') }}</span>
                </div>
                <div class="topbar-actions">
                    <label class="global-search">
                        <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m16 16 5 5"/></svg>
                        <input type="search" id="tableSearch" placeholder="Search this page" aria-label="Search this page">
                    </label>
                    <span class="status-pill"><i></i> System ready</span>
                </div>
            </header>
            @endauth

            <main class="{{ Auth::check() ? 'main-content' : 'auth-main' }}">
                @if (session('success'))
                    <div class="flash-message success" role="status">
                        <span>{{ session('success') }}</span>
                        <button type="button" class="flash-close" aria-label="Close">&times;</button>
                    </div>
                @endif
                @if (session('error'))
                    <div class="flash-message error" role="alert">
                        <span>{{ session('error') }}</span>
                        <button type="button" class="flash-close" aria-label="Close">&times;</button>
                    </div>
                @endif
                {{ $slot }}
            </main>
        </div>
    </div>
    <dialog id="quickCreateDialog" class="modal quick-create-modal" data-config-url="{{ url('/quick-create') }}" aria-labelledby="quickCreateTitle">
        <div class="quick-create-heading">
            <div>
                <h2 id="quickCreateTitle">Add new record</h2>
                <p id="quickCreateHelp" class="modal-help"></p>
            </div>
            <button type="button" class="quick-create-close" id="quickCreateClose" aria-label="Close dialog">&times;</button>
        </div>
        <form id="quickCreateForm" method="POST">
            <input type="hidden" name="_token" value="{{ csrf_token() }}">
            <div id="quickCreateFields" class="quick-create-fields"></div>
            <p class="modal-error" id="quickCreateError" role="alert" hidden></p>
            <div class="modal-actions">
                <button class="btn btn-secondary" type="button" id="quickCreateCancel">Cancel</button>
                <button class="btn" type="submit" id="quickCreateSave">Save and Select</button>
            </div>
        </form>
    </dialog>
    <div class="sidebar-overlay" id="sidebarOverlay"></div>
</body>
</html>