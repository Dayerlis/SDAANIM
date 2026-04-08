<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard') | SDAANIM</title>
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Open Sans', sans-serif;
            background-color: #f6f5ee;
            color: #333;
            display: flex;
            height: 100vh;
            overflow: hidden;
        }

        /* Sidebar Styles */
        .sidebar {
            width: 250px;
            background-color: #1e1e1e;
            color: white;
            display: flex;
            flex-direction: column;
            height: 100vh;
            flex-shrink: 0;
        }

        .sidebar-logo {
            padding: 20px;
            font-size: 1.4rem;
            font-weight: bold;
            color: #ff6b35;
            font-family: 'Playfair Display', serif;
            display: flex;
            align-items: center;
        }

        .sidebar-menu {
            list-style: none;
            flex: 1;
            padding-top: 10px;
        }

        .sidebar-menu li {
            width: 100%;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            color: #ccc;
            text-decoration: none;
            font-size: 0.9rem;
            transition: all 0.3s;
        }

        .sidebar-menu a:hover {
            background-color: #333;
            color: white;
        }

        .sidebar-menu a.active {
            background-color: #2b2b2b;
            color: #4caf50;
            border-left: 4px solid #4caf50;
        }

        .sidebar-menu .icon {
            margin-right: 15px;
            font-size: 1.1em;
            width: 20px;
            text-align: center;
        }

        /* Main Area Styles */
        .main-wrapper {
            flex: 1;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
        }

        /* Top Navbar */
        .top-navbar {
            background-color: #222222;
            height: 60px;
            display: flex;
            justify-content: flex-end;
            align-items: center;
            padding: 0 20px;
            flex-shrink: 0;
            border-bottom: 2px solid #ccc;
        }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .usuario-nombre {
            color: white;
            font-weight: 600;
            font-size: 0.9rem;
        }

        .btn-action {
            padding: 6px 16px;
            border-radius: 20px;
            border: none;
            font-weight: bold;
            font-size: 0.85rem;
            cursor: pointer;
            text-decoration: none;
            transition: background-color 0.3s;
        }

        .btn-salir {
            background-color: #d9534f;
            color: white;
        }
        
        .btn-salir:hover {
            background-color: #c9302c;
        }
        
        .btn-blue {
            background-color: #337ab7;
            color: white;
        }
        
        .btn-blue:hover {
            background-color: #286090;
        }

        /* Content Area */
        .content {
            padding: 30px;
            flex: 1;
            background-color: #f6f5ee;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                width: 60px;
            }
            .sidebar-logo {
                font-size: 0.8rem;
                justify-content: center;
                padding: 20px 0;
            }
            .sidebar-logo span.text {
                display: none;
            }
            .sidebar-menu span.text {
                display: none;
            }
            .sidebar-menu a {
                justify-content: center;
                padding: 15px 0;
            }
            .sidebar-menu .icon {
                margin: 0;
            }
        }
    </style>
    @yield('styles')
</head>
<body>

    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-logo">
            <span class="text">SDAANIM Admin</span>
        </div>
        <ul class="sidebar-menu">
            <li><a href="{{ route('admin.index') }}" class="{{ request()->routeIs('admin.index') ? 'active' : '' }}"><span class="icon">📊</span><span class="text">Dashboard</span></a></li>
            <li><a href="{{ route('admin.adopciones') }}" class="{{ request()->routeIs('admin.adopciones') ? 'active' : '' }}"><span class="icon">🐶</span><span class="text">Perros</span></a></li>
            <li><a href="{{ route('admin.productos') }}" class="{{ request()->routeIs('admin.productos') ? 'active' : '' }}"><span class="icon">🛍️</span><span class="text">Productos</span></a></li>
            <li><a href="{{ route('admin.solicitudes') }}" class="{{ request()->routeIs('admin.solicitudes') ? 'active' : '' }}"><span class="icon">📋</span><span class="text">Solicitudes</span></a></li>
            <li><a href="{{ route('admin.adoptantes') }}" class="{{ request()->routeIs('admin.adoptantes') ? 'active' : '' }}"><span class="icon">👥</span><span class="text">Adoptantes</span></a></li>
            <li><a href="{{ route('admin.voluntarios') }}" class="{{ request()->routeIs('admin.voluntarios') ? 'active' : '' }}"><span class="icon">🛡️</span><span class="text">Voluntarios</span></a></li>
            <li><a href="{{ route('admin.veterinarios') }}" class="{{ request()->routeIs('admin.veterinarios') ? 'active' : '' }}"><span class="icon">⚕️</span><span class="text">Veterinarios</span></a></li>
            <li><a href="{{ route('admin.citas') }}" class="{{ request()->routeIs('admin.citas') ? 'active' : '' }}"><span class="icon">📅</span><span class="text">Citas</span></a></li>
            <li><a href="{{ route('admin.citas_agendadas') }}" class="{{ request()->routeIs('admin.citas_agendadas') ? 'active' : '' }}"><span class="icon">✅</span><span class="text">Citas Agendadas</span></a></li>
            <li><a href="{{ route('admin.historia') }}" class="{{ request()->routeIs('admin.historia') ? 'active' : '' }}"><span class="icon">📖</span><span class="text">Nuestra Historia</span></a></li>
        </ul>
    </aside>

    <!-- Main Wrapper -->
    <div class="main-wrapper">
        <!-- Top Navbar -->
        <header class="top-navbar">
            <nav class="nav-right">
                @if (session()->has('nombre'))
                    <span class="usuario-nombre"> {{ session('nombre') }}</span>
                    <a href="/" class="btn-action btn-salir">Salir</a>
                @else
                    <a href="/login" class="btn-action btn-blue">Iniciar Sesión</a>
                    <a href="/registro" class="btn-action btn-blue">Registrarse</a>
                    <a href="/" class="btn-action btn-salir">Salir</a>
                @endif
            </nav>
        </header>

        <!-- Content -->
        <main class="content">
            @yield('content')
        </main>
    </div>

</body>
</html>
