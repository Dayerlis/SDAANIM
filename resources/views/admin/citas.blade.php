@extends('layouts.admin')

@section('title', 'Asignar Cita')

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
        max-width: 500px;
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

    select,
    input {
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

    select:focus,
    input:focus {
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
    <h2>Asignar Cita Veterinaria</h2>
    
    @if(session('success'))
        <div style="background:#e9f7ef; color:#2e8b57; padding:15px; margin-bottom:20px; border-radius:6px; text-align:center; font-weight:bold;">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('admin.citas.store') }}" method="POST">
        @csrf
        
        <label>Animal:</label>
        <select name="Anim_id" required>
            <option value="">Seleccionar</option>
            @foreach($animales as $a)
                <option value="{{ $a->Anim_id }}">{{ $a->Anim_nombre }}</option>
            @endforeach
        </select>

        <label>Veterinario:</label>
        <select name="Usu_documento" required>
            <option value="">Seleccionar</option>
            @foreach($veterinarios as $v)
                <option value="{{ $v->Usu_documento }}">{{ $v->Usu_nombre }}</option>
            @endforeach
        </select>

        <label>Fecha:</label>
        <input type="date" name="fecha" required>

        <label>Motivo:</label>
        <input type="text" name="motivo" required>

        <button type="submit" class="submit-btn">Asignar Cita</button>
    </form>
</div>
@endsection
