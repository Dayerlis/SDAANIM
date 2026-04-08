@extends('layouts.admin')

@section('title', 'Agregar Mascota')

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

    input, select, textarea {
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

    input:focus, select:focus, textarea:focus {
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
    <h2>🐾 Agregar Nueva Mascota</h2>

    @if($errors->any())
        <div style="background:#fde8e8; color:#d32f2f; padding:15px; margin-bottom:20px; border-radius:6px; font-weight:bold;">
            Se encontraron errores. Revisa la información.
        </div>
    @endif

    <form action="{{ route('admin.adopciones.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <label>Nombre:</label>
        <input type="text" name="Anim_nombre" required value="{{ old('Anim_nombre') }}">

        <label>Raza:</label>
        <input type="text" name="Anim_raza" value="{{ old('Anim_raza') }}">

        <label>Edad (Años):</label>
        <input type="number" name="Anim_edad" min="0" value="{{ old('Anim_edad') }}">

        <label>Foto de la Mascota:</label>
        <input type="file" name="Anim_foto" accept="image/*">

        <button type="submit" class="submit-btn">Guardar Mascota</button>
    </form>
</div>
@endsection
