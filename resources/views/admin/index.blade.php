@extends('layouts.admin')

@section('title', 'Dashboard')

@section('styles')
<style>
    .dashboard-title {
        font-family: 'Playfair Display', serif;
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 25px;
        color: #1a1a1a;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
        margin-bottom: 30px;
    }

    .stat-card {
        border-radius: 8px;
        padding: 25px;
        color: white;
        text-align: center;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        display: flex;
        flex-direction: column;
        justify-content: center;
        min-height: 120px;
    }

    .stat-card.perros { background-color: #3b7154; }
    .stat-card.solicitudes { background-color: #2b5673; }
    .stat-card.productos { background-color: #7b4e31; }
    .stat-card.usuarios { background-color: #1a1a1a; }

    .stat-number {
        font-size: 2.5rem;
        font-weight: bold;
        line-height: 1;
        margin-bottom: 5px;
        font-family: sans-serif;
    }

    .stat-label {
        font-size: 0.95rem;
        font-weight: 600;
    }

    .recent-activity-card {
        background-color: white;
        border-radius: 12px;
        padding: 30px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        min-height: 200px;
    }

    .recent-activity-title {
        font-size: 1.2rem;
        font-weight: 700;
        margin-bottom: 15px;
        color: #333;
    }

    .recent-activity-content {
        color: #888;
        font-size: 0.95rem;
        padding-top: 10px;
    }

    @media (max-width: 1200px) {
        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 576px) {
        .stats-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection

@section('content')
<h1 class="dashboard-title">Dashboard</h1>

<div class="stats-grid">
    <div class="stat-card perros">
        <div class="stat-number">0</div>
        <div class="stat-label">Perros</div>
    </div>
    
    <div class="stat-card solicitudes">
        <div class="stat-number">0</div>
        <div class="stat-label">Solicitudes</div>
    </div>
    
    <div class="stat-card productos">
        <div class="stat-number">0</div>
        <div class="stat-label">Productos</div>
    </div>
    
    <div class="stat-card usuarios">
        <div class="stat-number">0</div>
        <div class="stat-label">Usuarios</div>
    </div>
</div>

<div class="recent-activity-card">
    <h2 class="recent-activity-title">Últimas adopciones</h2>
    <div class="recent-activity-content">
        Sin actividad.
    </div>
</div>
@endsection
