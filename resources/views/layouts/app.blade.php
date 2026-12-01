
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'RESTAURANTIQ') | RESTAURANTIQ</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --green: #183d32;
            --green-light: #285847;
            --cream: #f7f5ef;
            --paper: #fffefa;
            --orange: #c87545;
            --text: #292f2a;
            --muted: #7b8179;
            --line: #e9e7df;
            --sidebar-width: 250px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'DM Sans', sans-serif;
            background: var(--cream);
            color: var(--text);
            font-size: 14px;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button, input, select, textarea {
            font: inherit;
        }

        /* APPLICATION SHELL */

        .app-shell {
            min-height: 100vh;
        }

        .sidebar {
            width: var(--sidebar-width);
            background: var(--green);
            color: white;
            position: fixed;
            inset: 0 auto 0 0;
            display: flex;
            flex-direction: column;
            padding: 27px 18px 20px;
            z-index: 100;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 0 10px;
            margin-bottom: 43px;
        }

        .brand-mark {
            width: 39px;
            height: 39px;
            display: grid;
            place-items: center;
            background: #fff;
            color: var(--green);
            border-radius: 12px 12px 12px 3px;
            font-family: 'Playfair Display', serif;
            font-size: 23px;
            font-weight: 700;
        }

        .brand-name {
            color: white;
            font-size: 22px;
            font-weight: 700;
            letter-spacing: -1px;
        }

        .brand-name span {
            color: #e5a078;
        }

        .nav-label {
            padding: 0 12px;
            margin: 0 0 12px;
            color: #a9bcb0;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.8px;
            text-transform: uppercase;
        }

        .sidebar-nav {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 12px 13px;
            color: #d4dfd7;
            border-radius: 5px;
            font-size: 13px;
            font-weight: 500;
            transition: .2s;
        }

        .sidebar-link:hover {
            background: #ffffff12;
            color: white;
        }

        .sidebar-link.active {
            background: #ffffff17;
            color: white;
            font-weight: 700;
            border-left: 3px solid #e5a078;
            padding-left: 10px;
        }

        .nav-icon {
            width: 20px;
            text-align: center;
            font-size: 16px;
            opacity: .9;
        }

        .sidebar-bottom {
            margin-top: auto;
            border-top: 1px solid #ffffff20;
            padding-top: 18px;
        }

        .user-info {
            padding: 10px 10px 17px;
            display: flex;
            align-items: center;
            gap: 11px;
        }

        .user-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: #e5a078;
            color: #183d32;
            display: grid;
            place-items: center;
            font-weight: 700;
            flex-shrink: 0;
        }

        .user-details {
            min-width: 0;
        }

        .user-details strong {
            display: block;
            color: white;
            font-size: 12px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .user-details small {
            color: #b6c7bc;
            font-size: 11px;
        }

        .logout-button {
            width: 100%;
            text-align: left;
            background: transparent;
            color: #d4dfd7;
            padding: 11px 13px;
            border: 0;
            border-radius: 5px;
            cursor: pointer;
            font-size: 13px;
        }

        .logout-button:hover {
            background: #ffffff12;
            color: white;
        }

        /* MAIN CONTENT */

        .main-area {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
        }

        .topbar {
            height: 76px;
            background: var(--paper);
            border-bottom: 1px solid var(--line);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 38px;
        }

        .topbar-title {
            color: var(--green);
            font-family: 'Playfair Display', serif;
            font-size: 23px;
            font-weight: 600;
        }

        .topbar-subtitle {
            color: var(--muted);
            font-size: 11px;
            margin-top: 3px;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 12px;
            color: var(--muted);
            font-size: 12px;
        }

        .status-dot {
            width: 7px;
            height: 7px;
            background: #6c956b;
            border-radius: 50%;
        }

        main {
            width: 100%;
            max-width: 1500px;
            margin: 0 auto;
            padding: 34px 38px 55px;
        }

        /* PAGE HEADINGS */

        h1, h2, h3, h4 {
            color: var(--green);
        }

        h1 {
            font-family: 'Playfair Display', serif;
            font-size: 30px;
            font-weight: 600;
            margin: 0 0 8px;
        }

        h2 {
            font-family: 'Playfair Display', serif;
            font-size: 23px;
            font-weight: 600;
        }

        h3 {
            font-size: 16px;
            font-weight: 700;
        }

        p {
            line-height: 1.7;
        }

        /* CARDS */

        .card {
            background: var(--paper);
            padding: 24px;
            border: 1px solid var(--line);
            border-radius: 7px;
            margin-bottom: 22px;
            box-shadow: 0 3px 12px #263d2d06;
        }

        .card h2:first-child,
        .card h3:first-child {
            margin-top: 0;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 18px;
        }

        .metric {
            color: var(--green);
            font-size: 27px;
            font-weight: 700;
            letter-spacing: -.7px;
            margin-top: 12px;
        }

        /* FORMS */

        input, select, textarea {
            width: 100%;
            padding: 12px 14px;
            margin: 7px 0 15px;
            border: 1px solid #deded5;
            border-radius: 5px;
            background: #fffefa;
            color: var(--text);
            outline: none;
            transition: .2s;
        }

        input:focus, select:focus, textarea:focus {
            border-color: var(--green-light);
            box-shadow: 0 0 0 3px #28584712;
        }

        label {
            display: block;
            font-weight: 600;
            font-size: 13px;
            color: #39453c;
        }

        button, .btn {
            background: var(--green);
            color: white;
            padding: 11px 18px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            font-weight: 600;
            font-size: 13px;
            transition: .2s;
        }

        button:hover, .btn:hover {
            background: var(--green-light);
        }

        /* TABLES */

        .table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 550px;
        }

        th, td {
            padding: 14px 13px;
            text-align: left;
            border-bottom: 1px solid var(--line);
        }

        th {
            color: #7b8179;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .7px;
            background: #faf9f5;
        }

        td {
            font-size: 13px;
        }

        tr:last-child td {
            border-bottom: none;
        }

        /* FEEDBACK AND UTILITIES */

        .success {
            background: #edf5ed;
            color: #285847;
            padding: 13px 16px;
            border-left: 3px solid #6c956b;
            border-radius: 4px;
            margin-bottom: 20px;
        }

        .error {
            color: #b34432;
            font-size: 13px;
        }

        .muted {
            color: var(--muted);
        }

        .page-description {
            color: var(--muted);
            font-size: 13px;
            margin-top: 0;
        }

        .mobile-menu-button {
            display: none;
            background: var(--green);
            color: white;
            border: 0;
            border-radius: 4px;
            padding: 8px 12px;
            cursor: pointer;
        }

        /* RESPONSIVE */

        @media (max-width: 950px) {
            :root {
                --sidebar-width: 215px;
            }

            .topbar {
                padding: 0 25px;
            }

            main {
                padding: 28px 25px 45px;
            }
        }

        @media (max-width: 700px) {
            .sidebar {
                position: relative;
                width: 100%;
                min-height: auto;
                padding: 15px 18px;
            }

            .brand {
                margin: 0;
            }

            .sidebar-nav {
                flex-direction: row;
                flex-wrap: wrap;
                margin-top: 18px;
            }

            .nav-label {
                margin-top: 20px;
            }

            .sidebar-link {
                padding: 9px 10px;
                font-size: 12px;
            }

            .sidebar-link.active {
                padding-left: 7px;
            }

            .sidebar-bottom {
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin-top: 14px;
                padding-top: 10px;
            }

            .user-info {
                padding: 5px;
            }

            .main-area {
                margin-left: 0;
            }

            .topbar {
                height: 68px;
                padding: 0 20px;
            }

            main {
                padding: 25px 18px 40px;
            }
        }

        @media (max-width: 450px) {
            .topbar-title {
                font-size: 20px;
            }

            .topbar-right {
                display: none;
            }

            .card {
                padding: 18px;
            }

            .metric {
                font-size: 23px;
            }
        }
    </style>
</head>

<body>

<div class="app-shell">

    <aside class="sidebar">

        <a href="{{ route('dashboard') }}" class="brand">
            <span class="brand-mark">T</span>
            <span class="brand-name">RESTAURANTIQ<span>+</span></span>
        </a>

        <div class="nav-label">Workspace</div>


        <nav class="sidebar-nav">

            <a href="{{ route('dashboard') }}"
               class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <span class="nav-icon">⌂</span>
                Dashboard
            </a>

            <a href="{{ route('meals.index') }}"
               class="sidebar-link {{ request()->routeIs('meals.*') ? 'active' : '' }}">
                <span class="nav-icon">◈</span>
                Meals
            </a>

            <a href="{{ route('sales.index') }}"
               class="sidebar-link {{ request()->routeIs('sales.*') ? 'active' : '' }}">
                <span class="nav-icon">↗</span>
                Sales
            </a>

            <a href="{{ route('ingredients.index') }}"
               class="sidebar-link {{ request()->routeIs('ingredients.*') ? 'active' : '' }}">
                <span class="nav-icon">◇</span>
                Ingredient Purchases
            </a>

            <a href="{{ route('expenses.index') }}"
               class="sidebar-link {{ request()->routeIs('expenses.*') ? 'active' : '' }}">
                <span class="nav-icon">↙</span>
                Other Expenses
            </a>

        </nav>


        <div class="sidebar-bottom">

            <div class="user-info">
                <div class="user-avatar">
                    {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                </div>

                <div class="user-details">
                    <strong>{{ auth()->user()->name ?? 'Restaurant owner' }}</strong>
                    <small>Restaurant account</small>
                </div>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="logout-button">
                    ↪ &nbsp; Sign out
                </button>
            </form>

        </div>

    </aside>

    <div class="main-area">

        <header class="topbar">
            <div>
                <div class="topbar-title">@yield('title', 'Overview')</div>
                <div class="topbar-subtitle">
                    Your restaurant, understood better.
                </div>
            </div>

            <div class="topbar-right">
                <span class="status-dot"></span>
                Business workspace
            </div>
        </header>

        <main>

            @if(session('success'))
                <div class="success">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="card">
                    <strong>Please correct the following:</strong>

                    @foreach($errors->all() as $error)
                        <p class="error">{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            @yield('content')

        </main>

    </div>

</div>

</body>
</html>
