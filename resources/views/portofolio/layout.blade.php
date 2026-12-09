<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - PPLG</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f1f3ff;
            color: #172554;
        }

        .sidebar {
            width: 160px;
            height: 100vh;
            background: #23345e;
            position: fixed;
            left: 0;
            top: 0;
            padding: 25px 12px;
            color: white;
            display: flex;
            flex-direction: column;
        }

        .logo {
            text-align: center;
            margin-bottom: 55px;
        }

        .logo i {
            font-size: 40px;
        }

        .logo h3 {
            font-size: 22px;
            font-weight: bold;
            margin-top: 8px;
        }

        .sidebar a {
            text-decoration: none;
            color: white;
            padding: 13px 10px;
            border-radius: 10px;
            display: block;
            margin-bottom: 10px;
            font-size: 14px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #527ce5;
        }

        .logout {
            margin-top: auto;
        }

        .main {
            margin-left: 160px;
            min-height: 100vh;
        }

        .topbar {
            height: 65px;
            background: white;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            padding: 0 30px;
            gap: 25px;
            border-bottom: 1px solid #e5e7eb;
        }

        .topbar i {
            font-size: 22px;
            color: #23345e;
        }

        .content {
            padding: 30px;
        }

        .page-title {
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 25px;
        }

        .banner {
            background: linear-gradient(120deg, #e1e7ff, #f5f6ff);
            border-radius: 20px;
            padding: 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            min-height: 180px;
            margin-bottom: 25px;
        }

        .banner h1 {
            font-size: 34px;
            font-weight: bold;
            color: #172554;
        }

        .banner p {
            font-size: 18px;
            margin-top: 12px;
        }

        .banner i {
            font-size: 100px;
            color: #23345e;
        }

        .stat-card {
            background: white;
            border-radius: 18px;
            padding: 25px;
            text-align: center;
            box-shadow: 0 3px 10px #dce1f5;
            height: 150px;
        }

        .stat-card i {
            font-size: 40px;
            color: #527ce5;
        }

        .stat-card h2 {
            font-size: 27px;
            font-weight: bold;
            margin-top: 5px;
        }

        .stat-card p {
            margin: 0;
        }

        .table-box {
            background: white;
            border-radius: 18px;
            padding: 25px;
            box-shadow: 0 3px 10px #dce1f5;
        }

        .table thead th {
            background: #e7ebff;
            color: #172554;
            padding: 18px;
        }

        .table td {
            padding: 15px;
            vertical-align: middle;
        }

        .btn-blue {
            background: #527ce5;
            color: white;
            border: none;
            border-radius: 10px;
            padding: 10px 18px;
        }

        .btn-blue:hover {
            background: #365ec5;
            color: white;
        }

        .btn-edit {
            background: #527ce5;
            color: white;
        }

        .btn-delete {
            background: #ef4444;
            color: white;
        }

        .profile-box {
            background: white;
            border-radius: 20px;
            padding: 30px;
            display: flex;
            gap: 40px;
            box-shadow: 0 3px 10px #dce1f5;
        }

        .profile-left {
            width: 35%;
            text-align: center;
            border-right: 2px solid #e5e7eb;
            padding: 20px;
        }

        .profile-icon {
            background: #dce4ff;
            width: 170px;
            height: 170px;
            border-radius: 50%;
            margin: auto;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .profile-icon i {
            font-size: 80px;
            color: #23345e;
        }

        .profile-right {
            flex: 1;
        }

        .profile-right h4 {
            background: #e1e7ff;
            display: inline-block;
            padding: 8px 18px;
            border-radius: 20px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .profile-right p {
            font-size: 18px;
            margin-bottom: 25px;
        }

        @media (max-width: 768px) {
            .sidebar {
    width: 100%;
    height: auto;
    position: relative;
    padding: 12px;
    flex-direction: column;
    align-items: stretch;
}

            .logo {
                margin: 0;
                display: flex;
                align-items: center;
                gap: 8px;
            }

            .logo i {
                font-size: 25px;
            }

            .logo h3 {
                font-size: 18px;
                margin: 0;
            }

            .sidebar nav {
    display: flex;
    flex-direction: column;
    width: 100%;
    margin-top: 15px;
}

            .sidebar .logout {
                margin: 0;
            }

            .sidebar a {
                margin: 0;
            }

            .main {
                margin-left: 0;
            }

            .topbar {
                height: 50px;
            }

            .content {
                padding: 15px;
            }

            .banner {
                padding: 20px;
            }

            .banner h1 {
                font-size: 22px;
            }

            .banner p {
                font-size: 14px;
            }

            .banner i {
                font-size: 55px;
            }

            .profile-box {
                flex-direction: column;
                gap: 20px;
            }

            .profile-left {
                width: 100%;
                border-right: none;
                border-bottom: 2px solid #e5e7eb;
            }

            .profile-icon {
                width: 120px;
                height: 120px;
            }

            .profile-icon i {
                font-size: 60px;
            }

            .table-box {
                overflow-x: auto;
            }
        }
    </style>
</head>

<body>

    <div class="sidebar">
        <div class="logo">
            <i class="bi bi-code-slash"></i>
            <h3>PPLG</h3>
        </div>

        <nav>
            <a href="{{ route('dashboard') }}"
               class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-house-door-fill"></i> Dashboard
            </a>

            <a href="{{ route('guru') }}"
               class="{{ request()->routeIs('guru') ? 'active' : '' }}">
                <i class="bi bi-people-fill"></i> Data Guru
            </a>

            <a href="{{ route('profil') }}"
               class="{{ request()->routeIs('profil') ? 'active' : '' }}">
                <i class="bi bi-info-circle-fill"></i> Profil Jurusan
            </a>
        </nav>

        <div class="logout">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                        style="background:none;border:none;color:white;padding:13px 10px;">
                    <i class="bi bi-box-arrow-left"></i> Logout
                </button>
            </form>
        </div>
    </div>

    <div class="main">
        <div class="topbar">
            <i class="bi bi-search"></i>
            <i class="bi bi-person-circle"></i>
        </div>

        <div class="content">
            @yield('content')
        </div>
    </div>

</body>
</html>