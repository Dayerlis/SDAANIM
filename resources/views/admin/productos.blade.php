@extends('layouts.admin')

@section('title', 'Productos')

@section('styles')
<style>
    h2 {
        color: #000000;
        text-align: center;
        margin-bottom: 20px;
    }

    .adopta-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
        gap: 25px;
    }

    .adopta-card {
        background: white;
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
        text-align: center;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .adopta-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
    }

    .adopta-card img {
        width: 100%;
        height: 200px;
        object-fit: cover;
        border-radius: 10px;
        margin-bottom: 10px;
    }

    .adopta-card h3 {
        color: #2e8b57;
        margin: 10px 0 5px;
    }

    .adopta-card p {
        font-size: 0.9em;
        color: #555;
        margin-bottom: 5px;
    }

    .adopta-card button {
        background: linear-gradient(90deg, #2e8b57, #4caf50);
        color: white;
        border: none;
        padding: 8px 15px;
        border-radius: 6px;
        cursor: pointer;
        transition: 0.3s;
        margin: 5px;
    }

    .adopta-card button:hover {
        background: linear-gradient(90deg, #256d45, #3e9e42);
    }

    .add-card {
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        border: 2px dashed #2e8b57;
        background-color: #e9f7ef;
        cursor: pointer;
        transition: 0.3s;
        min-height: 380px;
    }

    .add-card:hover {
        background-color: #dff3e8;
        transform: scale(1.03);
    }

    .add-card img {
        width: 80px;
        height: 80px;
        opacity: 0.7;
        margin-bottom: 10px;
    }

    .add-card h3 {
        color: #2e8b57;
        font-weight: bold;
    }

    .fancy-btn {
        display: inline-block;
        margin-bottom: 20px;
        padding: 10px 20px;
        background: #2e8b57;
        color: white;
        border-radius: 6px;
        font-weight: bold;
    }
</style>
@endsection

@section('content')
<h2>Gestión productos para mascotas</h2>
<p style="text-align:center;">Administra los productos o accesorios para las mascotas</p>
<br>
<br>

@if(session('success'))
    <div style="background:#e9f7ef; color:#2e8b57; padding:15px; margin:20px auto; max-width:600px; border-radius:6px; text-align:center; font-weight:bold;">
        {{ session('success') }}
    </div>
@endif

<div class="adopta-grid">
    @forelse($productos as $producto)
    <div class='adopta-card'>
        <img src='/img/{{ $producto->prod_imagen }}' alt='{{ $producto->prod_nombre }}' onerror="this.src='https://via.placeholder.com/300x200?text=Sin+Imagen'">
        <h3>{{ $producto->prod_nombre }}</h3>
        <p>Categoría: {{ $producto->prod_categoria }}</p>
        <p>Precio: ${{ number_format($producto->prod_precio, 2) }}</p>
        <p>Cantidad: {{ $producto->prod_cantidad }}</p>
        <button onclick="window.location.href='#'">Editar</button>
    </div>
    @empty
    <p style='text-align:center;'>No hay productos registrados aún 🐾</p>
    @endforelse

    <!-- Tarjeta para agregar -->
    <div class="adopta-card add-card" onclick="window.location.href='{{ route('admin.productos.create') }}'">
        <img src="/img/agregar.png" alt="Agregar nuevo" onerror="this.src='https://via.placeholder.com/80?text=+'">
        <h3>Agregar nuevo producto</h3>
    </div>
</div>
@endsection
