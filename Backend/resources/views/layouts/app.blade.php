
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'TodoFlow') | TodoFlow</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Inter, Arial, sans-serif;
            background: #f5f6fa;
            color: #20243a;
        }

        .dashboard {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 245px;
            background: #fff;
            padding: 30px 20px;
            border-right: 1px solid #e9eaf0;
            flex-shrink: 0;
        }

        .logo {
            font-size: 25px;
            font-weight: 800;
            color: #6658e8;
            margin-bottom: 45px;
        }

        .nav-label {
            color: #9a9cae;
            font-size: 11px;
            font-weight: 700;
            margin: 25px 10px 12px;
            text-transform: uppercase;
        }

        .nav-link {
            display: block;
            padding: 13px;
            margin-bottom: 8px;
            border-radius: 9px;
            color: #72758b;
            text-decoration: none;
            font-size: 14px;
        }

        .nav-link.active,
        .nav-link:hover {
            background: #efedff;
            color: #6658e8;
        }

        .main {
            flex: 1;
            min-width: 0;
            padding: 35px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 35px;
        }

        .topbar h1 {
            font-size: 27px;
        }

        .topbar p {
            color: #999bac;
            font-size: 13px;
            margin-top: 7px;
        }

        .avatar {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: #e9e5ff;
            color: #6658e8;
            display: grid;
            place-items: center;
            font-weight: 800;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 24px;
            border-radius: 13px;
            border: 1px solid #ebebf1;
        }

        .stat-card p {
            color: #898ba0;
            font-size: 13px;
        }

        .stat-card h2 {
            font-size: 30px;
            margin-top: 12px;
        }

        .stat-icon {
            font-size: 23px;
            margin-bottom: 15px;
        }

        .content-card {
            background: white;
            border-radius: 13px;
            padding: 25px;
            border: 1px solid #ebebf1;
            margin-bottom: 25px;
        }

        .section-title {
            font-size: 18px;
            margin-bottom: 20px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr;
            gap: 13px;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #e3e4ec;
            border-radius: 8px;
            outline: none;
            font: inherit;
            font-size: 13px;
            background: white;
            color: #333;
        }

        input:focus, select:focus, textarea:focus {
            border-color: #7769ed;
        }

        textarea {
            resize: vertical;
            min-height: 75px;
        }

        .field {
            margin-bottom: 15px;
        }

        .field label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .btn {
            display: inline-block;
            border: 0;
            padding: 12px 19px;
            background: #6658e8;
            color: white;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
        }

        .btn:hover {
            background: #5546d3;
        }

        .btn-danger {
            background: #fff0f0;
            color: #e14c4c;
            padding: 9px 12px;
        }

        .btn-secondary {
            background: #efeff5;
            color: #55566b;
        }

        .task-toolbar {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 20px;
            align-items: center;
        }

        .search {
            max-width: 270px;
        }

        .task-list {
            display: grid;
            gap: 12px;
        }

        .task {
            border: 1px solid #ededf2;
            border-radius: 10px;
            padding: 18px;
            display: flex;
            justify-content: space-between;
            gap: 15px;
            align-items: center;
        }

        .task-left {
            display: flex;
            align-items: flex-start;
            gap: 13px;
            min-width: 0;
        }

        .task-check {
            width: 19px;
            height: 19px;
            accent-color: #6658e8;
            margin-top: 3px;
            cursor: pointer;
        }

        .task-info h3 {
            font-size: 14px;
            margin-bottom: 7px;
            overflow-wrap: anywhere;
        }

        .task-info p {
            font-size: 12px;
            color: #999bac;
            line-height: 1.6;
        }

        .completed .task-info h3 {
            text-decoration: line-through;
            color: #a4a5b0;
        }

        .badge {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
            text-transform: capitalize;
        }

        .high {
            background: #ffe9e9;
            color: #df4949;
        }

        .medium {
            background: #fff4df;
            color: #ce9027;
        }

        .low {
            background: #e7f8ed;
            color: #35a267;
        }

        .task-actions {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-shrink: 0;
        }

        .task-actions a {
            text-decoration: none;
            font-size: 12px;
            color: #6658e8;
        }

        .empty {
            padding: 45px 15px;
            text-align: center;
            color: #999bac;
        }

        .alert {
            padding: 13px 16px;
            margin-bottom: 20px;
            border-radius: 8px;
            background: #e7f8ed;
            color: #23844d;
            font-size: 13px;
        }

        .errors {
            color: #dc4444;
            font-size: 12px;
            margin-top: 5px;
        }

        .filter-links {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .filter-links a {
            text-decoration: none;
            color: #77798e;
            background: #f4f4f8;
            border-radius: 7px;
            padding: 9px 13px;
            font-size: 12px;
        }

        .filter-links a.active {
            color: white;
            background: #6658e8;
        }

        @media(max-width: 850px) {
            .sidebar {
                width: 190px;
            }

            .main {
                padding: 25px 18px;
            }

            .stats {
                gap: 10px;
            }

            .form-grid {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media(max-width: 600px) {
            .dashboard {
                display: block;
            }

            .sidebar {
                width: 100%;
                padding: 15px;
                border-right: none;
                border-bottom: 1px solid #eee;
            }

            .logo {
                margin: 0;
                font-size: 21px;
            }

            .sidebar .nav-label {
                display: none;
            }

            .sidebar nav {
                display: flex;
                gap: 7px;
                margin-top: 12px;
            }

            .nav-link {
                padding: 9px;
                margin: 0;
                font-size: 11px;
            }

            .main {
                padding: 22px 13px;
            }

            .topbar h1 {
                font-size: 21px;
            }

            .stats {
                grid-template-columns: 1fr;
            }

            .stat-card {
                padding: 17px;
            }

            .stat-card h2 {
                font-size: 25px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .task-toolbar {
                align-items: stretch;
                flex-direction: column;
            }

            .search {
                max-width: 100%;
            }

            .task {
                align-items: flex-start;
                flex-direction: column;
            }

            .task-actions {
                padding-left: 30px;
            }
        }
    </style>
</head>

<body>
    <div class="dashboard">

        <aside class="sidebar">
            <div class="logo">✦ TodoFlow</div>

            <div class="nav-label">Workspace</div>

            <nav>
                <a href="{{ route('tasks.index') }}"
                   class="nav-link active">▦ Dashboard</a>
                <a href="{{ route('tasks.index', ['filter' => 'pending']) }}"
                   class="nav-link">◷ My Tasks</a>
                <a href="{{ route('tasks.index', ['filter' => 'completed']) }}"
                   class="nav-link">✓ Completed</a>
            </nav>
        </aside>

        <main class="main">
            @yield('content')
        </main>

    </div>
</body>
</html>
