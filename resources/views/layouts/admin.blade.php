<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') | School Admin</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --avenir-primary: #6B2E55;
            --avenir-primary-dark: #5C083F;
            --avenir-primary-light: #9E477F;
            --avenir-gold: #E2C57D;
            --avenir-gold-dark: #CCA352;
            --avenir-gold-light: #FFE08C;
            --board: var(--avenir-primary-dark);
            --board-hover: var(--avenir-primary);
            --chalk: var(--avenir-gold);
            --page: #F8F5F7;
            --ink: #30202B;
            --bs-body-font-family: 'Public Sans', system-ui, sans-serif;
            --bs-body-color: var(--ink);
            --bs-primary: #6B2E55;
            --bs-primary-rgb: 107, 46, 85;
            --bs-link-color: #6B2E55;
        }
        body { background: var(--page); font-family: var(--bs-body-font-family); }
        .btn-primary { --bs-btn-bg:#6B2E55; --bs-btn-border-color:#6B2E55; --bs-btn-hover-bg:#5C083F; --bs-btn-hover-border-color:#5C083F; --bs-btn-active-bg:#5C083F; --bs-btn-active-border-color:#5C083F; }
        .btn-outline-primary { --bs-btn-color:#6B2E55; --bs-btn-border-color:#6B2E55; --bs-btn-hover-bg:#6B2E55; --bs-btn-hover-border-color:#6B2E55; --bs-btn-active-bg:#5C083F; }
        .form-control:focus, .form-select:focus { border-color:#9E477F; box-shadow:0 0 0 .2rem rgba(107,46,85,.18); }
        .form-check-input:checked { background-color:#6B2E55; border-color:#6B2E55; }

        .sidebar { width: 250px; min-height: 100vh; background: var(--board); position: fixed; inset: 0 auto 0 0; z-index: 1040; padding: 1.25rem .85rem; overflow-y: auto; transition: transform .2s; }
        .sidebar .brand { color:#fff; font-weight:700; font-size:1.1rem; padding:.25rem .75rem 1.25rem; display:flex; align-items:center; gap:.6rem; }
        .sidebar .brand img { display:block; width:100%; max-width:210px; height:auto; object-fit:contain; }
        .sidebar a.nav-item-link { display:flex; align-items:center; gap:.7rem; color:#F0DDE9; text-decoration:none; padding:.6rem .75rem; border-radius:.5rem; margin-bottom:2px; font-weight:500; font-size:.94rem; }
        .sidebar a.nav-item-link:hover { background: var(--board-hover); color:#fff; }
        .sidebar a.nav-item-link.active { background: var(--board-hover); color:#fff; box-shadow: inset 3px 0 0 var(--chalk); }
        .sidebar .menu-heading { color:#E2C57D; font-size:.72rem; font-weight:600; text-transform:uppercase; letter-spacing:.06em; padding:.9rem .75rem .35rem; }
        .sidebar a.nav-item-link i { font-size:1.05rem; width:1.2rem; text-align:center; }
        /* collapsible menu groups */
        .sidebar .nav-group-toggle { width:100%; display:flex; align-items:center; gap:.7rem; background:none; border:0; color:#F0DDE9; padding:.6rem .75rem; border-radius:.5rem; margin:4px 0 2px; font-weight:600; font-size:.94rem; text-align:left; }
        .sidebar .nav-group-toggle:hover, .sidebar .nav-group-toggle.has-active { background: var(--board-hover); color:#fff; }
        .sidebar .nav-group-toggle > i:first-child { font-size:1.05rem; width:1.2rem; text-align:center; }
        .sidebar .nav-group-toggle span { flex:1; }
        .sidebar .nav-group-arrow { font-size:.8rem; transition: transform .2s; }
        .sidebar .nav-group-toggle.collapsed .nav-group-arrow { transform: rotate(-90deg); }
        .sidebar .nav-submenu { margin: 0 0 4px .9rem; padding-left:.55rem; border-left:1px solid rgba(255,255,255,.12); }
        .sidebar .nav-submenu a.nav-item-link { font-size:.9rem; padding:.48rem .7rem; }
        .list-footer .pagination { margin-bottom: 0; }

        .content-wrapper { margin-left: 250px; min-height: 100vh; }
        .topbar { background:#fff; border-bottom:1px solid #E9DFE5; padding:.6rem 1.5rem; }
        .avatar { width:36px; height:36px; border-radius:50%; object-fit:cover; background:var(--board); color:#fff; display:inline-flex; align-items:center; justify-content:center; font-weight:600; }

        .card { border:1px solid #E9DFE5; border-radius:.75rem; }
        .table > :not(caption) > * > * { padding:.8rem 1rem; }
        .table thead th { font-weight:600; color:#6B2E55; background:#FBF8FA; border-bottom-width:1px; white-space:nowrap; }
        .thumb { width:84px; height:56px; object-fit:cover; border-radius:.4rem; border:1px solid #E9DFE5; }
        .thumb-round { width:44px; height:44px; object-fit:cover; border-radius:50%; }
        .img-preview { max-width:220px; max-height:150px; border-radius:.5rem; border:1px solid #E9DFE5; object-fit:cover; }
        .stat-number { font-size:2rem; font-weight:700; line-height:1; }

        @media (max-width: 991.98px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.show { transform: none; }
            .content-wrapper { margin-left: 0; }
        }
    </style>
</head>
<body>

@php
    // Item: [route, icon, label, active route patterns, route params]
    // Group: ['group' => label, 'icon' => icon, 'items' => [ ...items ]]  -> collapsible sub-menu
    $menu = [
        ['admin.dashboard', 'bi-grid-1x2', 'Dashboard', ['admin.dashboard']],
        ['group' => 'Website content', 'icon' => 'bi-window-stack', 'items' => [
           // ['admin.sliders.index',            'bi-collection-play',   'Sliders',             ['admin.sliders.*']],
           // ['admin.principal.edit',           'bi-person-badge',      "Principal's message", ['admin.principal.*']],
           // ['admin.education-details.index',  'bi-book',              'Education details',   ['admin.education-details.*']],
            ['admin.signature-programs.index', 'bi-stars',             'Signature programs',  ['admin.signature-programs.*']],
            ['admin.campuses.index',           'bi-building',          'Campus',              ['admin.campuses.*']],
            ['admin.cbse.index',               'bi-file-earmark-text', 'CBSE disclosure',     ['admin.cbse.*']],
           // ['admin.faculty-staff.index',      'bi-people',            'Faculty & staff',     ['admin.faculty-staff.*']],
            ['admin.photo-galleries.index',    'bi-images',            'Photo gallery',       ['admin.photo-galleries.*', 'admin.gallery-images.*']],
            ['admin.video-galleries.index',    'bi-camera-video',      'Video gallery',       ['admin.video-galleries.*']],
            ['admin.news-events.index',        'bi-megaphone',         'Announcements, news & events', ['admin.news-events.*']],
            ['admin.blogs.index',              'bi-journal-richtext',  'Blogs',               ['admin.blogs.*']],
            ['admin.faqs.index',               'bi-question-circle',   'FAQs',                ['admin.faqs.*']],
            ['admin.testimonials.index',       'bi-chat-quote',        'Testimonials',        ['admin.testimonials.*']],
            ['admin.alumni.index',             'bi-mortarboard',       'Alumni',              ['admin.alumni.*']],
        ]],
        ['group' => 'Inquiries', 'icon' => 'bi-inboxes', 'items' => [
            ['admin.inquiries.index', 'bi-envelope-paper',   'Admission inquiries',    ['admin.inquiries.*'], ['type' => 'admission-inquiries']],
            ['admin.inquiries.index', 'bi-envelope-paper',   'Apply Admission Popup',  ['admin.inquiries.*'], ['type' => 'admission-inquiries-popup']],
            ['admin.inquiries.index', 'bi-clipboard-check',  'Apply For Admission', ['admin.inquiries.*'], ['type' => 'admission-applications']],
            ['admin.inquiries.index', 'bi-calendar-check',   'Visit requests',         ['admin.inquiries.*'], ['type' => 'visit-requests']],
            ['admin.inquiries.index', 'bi-chat-left-text',   'Contact inquiries',      ['admin.inquiries.*'], ['type' => 'contact-inquiries']],
            ['admin.inquiries.index', 'bi-person-workspace', 'Career - teaching',      ['admin.inquiries.*'], ['type' => 'career-teaching']],
            ['admin.inquiries.index', 'bi-briefcase',        'Career - non-teaching',  ['admin.inquiries.*'], ['type' => 'career-non-teaching']],
        ]],
        ['group' => 'Settings', 'icon' => 'bi-gear', 'items' => [
            ['admin.page-metas.index',   'bi-file-earmark-richtext', 'CMS Pages',        ['admin.page-metas.*']],
            ['admin.mail-settings.edit', 'bi-envelope-at',           'Mail settings',      ['admin.mail-settings.*']],
            ['admin.profile.edit',       'bi-person-gear',           'Profile & password', ['admin.profile.*']],
            ['admin.page-seo-setting.index','bi-search','Seo Page setting', ['admin.page-seo-setting.*']],
        ]],
    ];

    $menuActive = function (array $item): bool {
        $params = $item[4] ?? [];

        return request()->routeIs(...$item[3])
            && (empty($params['type']) || request()->route('type') === $params['type']);
    };
    $me = auth()->user();
@endphp

<aside class="sidebar" id="sidebar">
    <div class="brand"><img src="{{ asset('assets/images/Avenir-Logo-footer.png') }}" alt="Avenir International School"></div>
    <nav id="sidebarMenu">
    @foreach ($menu as $entry)
        @if (isset($entry['group']))
            @php
                $groupId = 'menu-' . \Illuminate\Support\Str::slug($entry['group']);
                $groupOpen = collect($entry['items'])->contains(fn ($item) => $menuActive($item));
            @endphp
            <button type="button" class="nav-group-toggle {{ $groupOpen ? 'has-active' : 'collapsed' }}"
                    data-bs-toggle="collapse" data-bs-target="#{{ $groupId }}"
                    aria-expanded="{{ $groupOpen ? 'true' : 'false' }}" aria-controls="{{ $groupId }}">
                <i class="bi {{ $entry['icon'] }}"></i>
                <span>{{ $entry['group'] }}</span>
                <i class="bi bi-chevron-down nav-group-arrow"></i>
            </button>
            <div class="collapse nav-submenu {{ $groupOpen ? 'show' : '' }}" id="{{ $groupId }}" data-bs-parent="#sidebarMenu">
                @foreach ($entry['items'] as $item)
                    <a href="{{ route($item[0], $item[4] ?? []) }}" class="nav-item-link {{ $menuActive($item) ? 'active' : '' }}">
                        <i class="bi {{ $item[1] }}"></i> {{ $item[2] }}
                    </a>
                @endforeach
            </div>
        @else
            <a href="{{ route($entry[0], $entry[4] ?? []) }}" class="nav-item-link {{ $menuActive($entry) ? 'active' : '' }}">
                <i class="bi {{ $entry[1] }}"></i> {{ $entry[2] }}
            </a>
        @endif
    @endforeach
    </nav>
</aside>

<div class="content-wrapper">
    <nav class="topbar d-flex justify-content-between align-items-center">
        <button class="btn btn-light d-lg-none" type="button" id="toggleSidebar" aria-label="Open menu"><i class="bi bi-list fs-5"></i></button>
        <span class="d-none d-lg-block text-secondary">@yield('title', 'Dashboard')</span>

        <div class="dropdown">
            <a href="#" class="d-flex align-items-center gap-2 text-decoration-none text-dark dropdown-toggle" data-bs-toggle="dropdown">
                @if ($me->photo_url)
                    <img src="{{ $me->photo_url }}" class="avatar" alt="">
                @else
                    <span class="avatar">{{ strtoupper(mb_substr($me->name, 0, 1)) }}</span>
                @endif
                <span class="d-none d-sm-inline fw-medium">{{ $me->name }}</span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                <li><a class="dropdown-item" href="{{ route('admin.profile.edit') }}"><i class="bi bi-person me-2"></i>Profile & password</a></li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Log out</button>
                    </form>
                </li>
            </ul>
        </div>
    </nav>

    <main class="p-3 p-md-4">
        @include('admin.partials.alerts')
        @yield('content')
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.getElementById('toggleSidebar')?.addEventListener('click', function () {
        document.getElementById('sidebar').classList.toggle('show');
    });
</script>
@stack('scripts')
</body>
</html>