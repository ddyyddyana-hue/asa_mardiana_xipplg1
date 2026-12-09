
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?php echo $__env->yieldContent('title'); ?> - PPLG</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            color: #000;
        }

        .container {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */
        .sidebar {
            width: 100px;
            min-height: 100vh;
            background: #4d75a6;
            color: white;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
        }

        /* LOGO */
        .logo {
            text-align: center;
            padding: 8px 0 15px;
        }

        .logo-mark {
            height: 60px;
            width: 60px;
            margin: auto;
            position: relative;
        }

        .logo-mark .letter {
            position: absolute;
            width: 14px;
            height: 48px;
            background: #008e91;
            transform: rotate(-12deg);
            left: 18px;
            top: 5px;
            border-radius: 2px;
            border: 1px solid #00b2b4;
        }

        .logo-mark .circle {
            position: absolute;
            width: 28px;
            height: 28px;
            background: linear-gradient(135deg, #16a6a6, #58c5b7);
            border: 1px solid #b6ffff;
            border-radius: 50%;
            right: 3px;
            top: 8px;
        }

        .logo h5 {
            font-size: 8px;
            margin-top: 5px;
            color: black;
        }

        /* MENU SIDEBAR */
        .menu {
            list-style: none;
            padding: 0 7px;
        }

        .menu li {
            margin: 12px 0;
        }

        .menu a {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 8px 7px;
            text-decoration: none;
            color: black;
            font-size: 9px;
            font-weight: bold;
            border-radius: 20px;
        }

        .menu a.active {
            background: #dedede;
        }

        .menu a:hover {
            background: #dedede;
        }

        .menu .icon {
            font-size: 15px;
            width: 15px;
            text-align: center;
        }

        /* LOGOUT */
        .logout {
            margin-top: auto;
            padding: 15px 8px;
        }

        .logout button {
            background: none;
            border: none;
            color: black;
            font-size: 8px;
            cursor: pointer;
        }

        /* BAGIAN KONTEN */
        .main {
            flex: 1;
            background: white;
            min-width: 0;
            position: relative;
        }

        /* HEADER SEARCH DAN PEOPLE */
        .top-icons {
            height: 45px;
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 15px;
            padding: 0 20px;
            font-size: 18px;
        }

        .top-icons button,
        .top-icons a {
            background: none;
            border: none;
            color: black;
            font-size: 18px;
            cursor: pointer;
            text-decoration: none;
        }

        .top-icons button:hover,
        .top-icons a:hover {
            color: #4d75a6;
        }

        /* KOLOM SEARCH */
        .search-box {
            display: none;
            width: 180px;
            padding: 7px 10px;
            border: 1px solid #aaa;
            border-radius: 5px;
            outline: none;
            font-size: 12px;
        }

        .search-box.show {
            display: block;
        }

        .content {
            padding: 10px 12px;
        }

        /* JUDUL HALAMAN */
        .page-title {
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 15px;
        }

        /* DASHBOARD */
        .welcome-card {
            background: #a3adaf;
            border-radius: 8px;
            min-height: 105px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px;
            margin: 20px 4px 8px;
        }

        .welcome-text h3 {
            font-size: 12px;
            line-height: 1.3;
        }

        .welcome-text p {
            font-size: 6px;
            margin-top: 10px;
        }

        .computer {
            font-size: 45px;
        }

        .stats {
            display: flex;
            justify-content: space-around;
            gap: 10px;
            margin-top: 8px;
        }

        .stat-card {
            background: #a3adaf;
            width: 45px;
            height: 38px;
            text-align: center;
            padding: 3px;
        }

        .stat-card .stat-icon {
            font-size: 18px;
        }

        .stat-card p {
            font-size: 6px;
            font-weight: bold;
        }

        /* DATA GURU */
        .guru-card {
            background: #f5f5f5;
            border-radius: 8px;
            padding: 10px 15px;
        }

        .guru-title {
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .btn-tambah {
            display: inline-block;
            background: #dedede;
            color: black;
            border-radius: 15px;
            padding: 5px 8px;
            font-size: 7px;
            text-decoration: none;
            margin-bottom: 10px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        .table-guru {
            width: 100%;
            border-collapse: collapse;
            background: white;
            font-size: 7px;
        }

        .table-guru th {
            background: white;
            font-weight: bold;
            text-align: center;
            padding: 8px 5px;
            border: 1px solid #ddd;
        }

        .table-guru td {
            text-align: center;
            padding: 8px 5px;
            border: 1px solid #ddd;
        }

        .foto-guru {
            width: 25px;
            height: 25px;
            border-radius: 50%;
            object-fit: cover;
        }

        .btn-edit {
            background: #527ee9;
            color: white;
            border: none;
            padding: 4px;
            border-radius: 3px;
            font-size: 8px;
        }

        .btn-hapus {
            background: #f4434c;
            color: white;
            border: none;
            padding: 4px;
            border-radius: 3px;
            font-size: 8px;
        }

        /* PROFIL JURUSAN */
        .profil-wrapper {
            display: flex;
            align-items: flex-start;
            margin-top: 15px;
        }

        .profil-logo {
            width: 65px;
            text-align: center;
            flex-shrink: 0;
            padding: 5px;
        }

        .profil-logo .logo-mark {
            transform: scale(0.8);
        }

        .profil-logo p {
            font-size: 8px;
            font-weight: bold;
            margin-top: 5px;
        }

        .profil-info {
            border-left: 1px solid #ccc;
            padding-left: 10px;
            flex: 1;
        }

        .profil-item {
            margin-bottom: 10px;
        }

        .profil-item h4 {
            background: #dedede;
            display: inline-block;
            padding: 5px 8px;
            font-size: 7px;
            border-radius: 15px;
            margin-bottom: 8px;
        }

        .profil-item p {
            font-size: 7px;
            line-height: 1.5;
        }

        /* MENU MOBILE */
        .mobile-menu {
            display: none;
        }

        .mobile-header {
            display: none;
        }

        /* RESPONSIVE HP */
        @media (max-width: 600px) {

            .container {
                display: block;
            }

            .sidebar {
                display: none;
            }

            .main {
                background: #f0f0f0;
                min-height: 100vh;
            }

            .mobile-header {
                display: flex;
                height: 62px;
                background: #4d75a6;
                align-items: center;
                padding: 0 20px;
                justify-content: space-between;
            }

            .mobile-header h1 {
                font-size: 23px;
                color: black;
            }

            .mobile-header button {
                border: none;
                background: none;
                font-size: 25px;
                color: black;
                cursor: pointer;
            }

            .mobile-menu {
                display: none;
                background: #4d75a6;
                padding: 10px 20px;
            }

            .mobile-menu a {
                display: block;
                text-decoration: none;
                color: black;
                font-weight: bold;
                font-size: 12px;
                padding: 10px;
            }

            .mobile-menu.show {
                display: block;
            }

            .mobile-menu button {
                background: none;
                border: none;
                color: black;
                font-size: 12px;
                padding: 10px;
                cursor: pointer;
            }

            .top-icons {
                display: none;
            }

            .content {
                padding: 15px 12px;
            }

            .page-title {
                font-size: 13px;
                margin-bottom: 20px;
            }

            .welcome-card {
                margin: 25px 7px 35px;
                width: 90%;
                min-height: 90px;
            }

            .welcome-text h3 {
                font-size: 12px;
            }

            .computer {
                font-size: 45px;
            }

            .stats {
                display: none;
            }

            .profil-mobile {
                margin-top: 40px;
            }

            .profil-mobile .profil-wrapper {
                display: block;
                text-align: center;
                margin-top: 20px;
            }

            .profil-mobile .profil-logo {
                width: 100%;
                margin: auto;
            }

            .profil-mobile .profil-info {
                border: none;
                padding: 0;
                margin-top: 20px;
                text-align: left;
            }

            .profil-mobile .profil-item {
                margin-bottom: 15px;
            }

            .profil-mobile .profil-item h4 {
                font-size: 8px;
            }

            .profil-mobile .profil-item p {
                font-size: 8px;
            }

            .guru-card {
                padding: 10px;
            }

            .table-guru {
                min-width: 400px;
                font-size: 9px;
            }

            .table-guru th,
            .table-guru td {
                padding: 10px 5px;
            }

            .foto-guru {
                width: 30px;
                height: 30px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <!-- SIDEBAR DESKTOP -->
    <aside class="sidebar">

        <div class="logo">
            <div class="logo-mark">
                <div class="letter"></div>
                <div class="circle"></div>
            </div>
            <h5>PPLG</h5>
        </div>

        <!-- MENU SIDEBAR -->
<ul class="menu">

    <!-- DASHBOARD -->
    <li>
        <a href="<?php echo e(route('dashboard')); ?>"
           class="<?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>">

            <span class="icon">
                <svg width="15" height="15" viewBox="0 0 24 24"
                     fill="none" stroke="black" stroke-width="1.5"
                     stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 10L12 3L21 10"/>
                    <path d="M5 9V21H19V9"/>
                    <path d="M9 21V14H15V21"/>
                </svg>
            </span>

            Desktop
        </a>
    </li>

    <!-- DATA GURU -->
    <li>
        <a href="<?php echo e(route('guru')); ?>"
           class="<?php echo e(request()->routeIs('guru') ? 'active' : ''); ?>">

            <span class="icon">
                <svg width="15" height="15" viewBox="0 0 24 24"
                     fill="black">
                    <circle cx="9" cy="7" r="4"/>
                    <circle cx="17" cy="9" r="3"/>
                    <path d="M1 21V18C1 14.5 4 12 9 12S17 14.5 17 18V21H1Z"/>
                    <path d="M16 13C20 13 23 15 23 18V21H19V18C19 16 18 14 16 13Z"/>
                </svg>
            </span>

            Data Guru
        </a>
    </li>

    <!-- PROFIL JURUSAN -->
    <li>
        <a href="<?php echo e(route('profil')); ?>"
           class="<?php echo e(request()->routeIs('profil') ? 'active' : ''); ?>">

            <span class="icon">
                <svg width="15" height="15" viewBox="0 0 24 24"
                     fill="black">
                    <circle cx="12" cy="12" r="11"/>
                    <rect x="11" y="10" width="2" height="7" fill="white"/>
                    <circle cx="12" cy="7" r="1.3" fill="white"/>
                </svg>
            </span>

            Profil Jurusan
        </a>
    </li>

</ul>

        <!-- LOGOUT -->
        <div class="logout">
            <form action="<?php echo e(route('logout')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <button type="submit">⇥ Logout</button>
            </form>
        </div>

    </aside>

    <!-- BAGIAN KONTEN -->
    <main class="main">

        <!-- HEADER MOBILE -->
        <div class="mobile-header">

            <div class="logo-mark">
                <div class="letter"></div>
                <div class="circle"></div>
            </div>

            <h1>PPLG</h1>

            <button type="button" onclick="toggleMenu()">☰</button>

        </div>

        <!-- MENU MOBILE -->
<div class="mobile-menu" id="mobileMenu">

    <a href="<?php echo e(route('dashboard')); ?>">
        🏠 Dashboard
    </a>

    <a href="<?php echo e(route('guru')); ?>">
        👥 Data Guru
    </a>

    <a href="<?php echo e(route('profil')); ?>">
        ⓘ Profil Jurusan
    </a>

    <form action="<?php echo e(route('logout')); ?>" method="POST">
        <?php echo csrf_field(); ?>
        <button type="submit">⇥ Logout</button>
    </form>

</div>

        <!-- ICON SEARCH DAN PEOPLE DESKTOP -->
<div class="top-icons">

    <!-- SEARCH -->
    <button type="button"
            id="searchButton"
            title="Cari Data Guru">

        <svg width="15" height="15" viewBox="0 0 24 24"
             fill="none" stroke="black" stroke-width="2"
             stroke-linecap="round">
            <circle cx="10.5" cy="10.5" r="6.5"/>
            <path d="M16 16L21 21"/>
        </svg>

    </button>

    <!-- KOLOM PENCARIAN -->
    <input
        type="text"
        id="searchInput"
        class="search-box"
        placeholder="Cari nama guru..."
        value="<?php echo e(request('search')); ?>"
    >

    <!-- PEOPLE -->
    <a href="<?php echo e(route('profil')); ?>" title="Profil Jurusan">

        <svg width="18" height="18" viewBox="0 0 24 24"
             fill="black" xmlns="http://www.w3.org/2000/svg">

            <circle cx="12" cy="5" r="4"/>

            <path d="M4 21V19C4 15 7 12 12 12
                     C17 12 20 15 20 19V21H4Z"/>

        </svg>

    </a>

</div>
        <!-- ISI HALAMAN -->
        <div class="content">

            <?php echo $__env->yieldContent('content'); ?>

        </div>

    </main>

</div>

<script>

    // MENU MOBILE
    function toggleMenu() {
        document.getElementById('mobileMenu')
            .classList.toggle('show');
    }

    document.addEventListener('DOMContentLoaded', function () {

        const searchButton = document.getElementById('searchButton');
        const searchInput = document.getElementById('searchInput');

        // MEMBUKA DAN MENUTUP SEARCH
        searchButton.addEventListener('click', function () {

            searchInput.classList.toggle('show');

            if (searchInput.classList.contains('show')) {
                searchInput.focus();
            } else {
                searchInput.value = '';
            }

        });

        // PENCARIAN DENGAN ENTER
        searchInput.addEventListener('keydown', function (event) {

            if (event.key === 'Enter') {

                const keyword = searchInput.value.trim();

                if (keyword !== '') {

                    window.location.href =
                        "<?php echo e(route('guru')); ?>?search=" +
                        encodeURIComponent(keyword);

                }

            }

        });

        // FILTER TABEL DATA GURU
        const params = new URLSearchParams(window.location.search);
        const keyword = params.get('search');

        if (keyword) {

            const rows = document.querySelectorAll(
                '.table-guru tbody tr'
            );

            rows.forEach(function (row) {

                const text = row.textContent.toLowerCase();

                row.style.display = text.includes(keyword.toLowerCase())
                    ? ''
                    : 'none';

            });

        }

    });

</script>

</body>
</html>
<?php /**PATH C:\Users\pcppl\project-asasmardiana-laravel13\resources\views/layouts/pplg.blade.php ENDPATH**/ ?>