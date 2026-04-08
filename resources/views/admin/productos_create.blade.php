@extends('layouts.admin')

@section('title', 'Agregar Producto')

@section('styles')
<style>
    .fancy-btn {
        display: inline-block;
        margin-bottom: 20px;
        padding: 10px 20px;
        background: #2e8b57;
        color: white;
        border-radius: 6px;
        font-weight: bold;
    }

    .form-container {
        width: 100%;
        max-width: 600px;
        margin: 20px auto;
        background: #ffffff;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
        border-top: 6px solid #2e8b57;
    }

    .form-container h2 {
        text-align: center;
        color: #2e8b57;
        margin-bottom: 25px;
    }

    form {
        display: flex;
        flex-direction: column;
    }

    label {
        margin-bottom: 6px;
        font-weight: bold;
        color: #2e8b57;
    }

    input, select {
        padding: 10px;
        border-radius: 6px;
        border: 1px solid #cce3d6;
        margin-bottom: 18px;
        font-size: 14px;
        outline: none;
        transition: 0.3s;
        width: 100%;
        box-sizing: border-box;
    }

    input:focus, select:focus {
        border-color: #2e8b57;
        box-shadow: 0 0 5px rgba(46, 139, 87, 0.3);
    }

    button.submit-btn {
        background: #2e8b57;
        color: white;
        padding: 12px;
        border: none;
        border-radius: 6px;
        font-size: 15px;
        font-weight: bold;
        cursor: pointer;
        transition: 0.3s;
    }

    button.submit-btn:hover {
        background: #256f45;
    }
</style>
@endsection

@section('content')
<div class="form-container">
    <h2>Agregar Nuevo Producto</h2>

    @if($errors->any())
        <div style="background:#fde8e8; color:#d32f2f; padding:15px; margin-bottom:20px; border-radius:6px; font-weight:bold;">
            Se encontraron errores. Revisa la información.
        </div>
    @endif

    <form action="{{ route('admin.productos.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <label>Nombre del Producto:</label>
        <input type="text" name="prod_nombre" required value="{{ old('prod_nombre') }}">

        <label>Categoría:</label>
        <select name="prod_categoria" required>
            <option value="Accesorios" {{ old('prod_categoria') == 'Accesorios' ? 'selected' : '' }}>Accesorios</option>
            <option value="Alimentos" {{ old('prod_categoria') == 'Alimentos' ? 'selected' : '' }}>Alimentos</option>
            <option value="Medicamentos" {{ old('prod_categoria') == 'Medicamentos' ? 'selected' : '' }}>Medicamentos</option>
            <option value="Higiene" {{ old('prod_categoria') == 'Higiene' ? 'selected' : '' }}>Higiene</option>
            <option value="Juguetes" {{ old('prod_categoria') == 'Juguetes' ? 'selected' : '' }}>Juguetes</option>
        </select>

        <label>Precio ($):</label>
        <input type="number" step="0.01" min="0" name="prod_precio" required value="{{ old('prod_precio') }}">

        <label>Cantidad en Stock:</label>
        <input type="number" min="0" name="prod_cantidad" required value="{{ old('prod_cantidad') }}">

        <label>Imagen del Producto:</label>
        <input type="file" name="prod_imagen" accept="image/*">

        <button type="submit" class="submit-btn">Guardar Producto</button>
    </form>
</div>
@endsection
