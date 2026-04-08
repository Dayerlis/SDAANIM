@extends('layouts.admin')

@section('title', 'Historia')

@section('styles')
<style>
    .form-container {
        max-width: 700px;
        margin: 20px auto;
        background: white;
        padding: 25px;
        border-radius: 10px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }
    
    h2 {
        text-align: center;
        color: #2e8b57;
    }

    label {
        font-weight: bold;
        color: #333;
        display: block;
        margin-top: 15px;
    }

    textarea {
        width: 100%;
        height: 100px;
        margin-top: 8px;
        padding: 10px;
        border-radius: 6px;
        border: 1px solid #ccc;
        font-size: 14px;
        box-sizing: border-box;
    }

    button {
        background: linear-gradient(90deg, #2e8b57, #4caf50);
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 6px;
        cursor: pointer;
        font-size: 16px;
        margin-top: 20px;
    }

    .mensaje {
        text-align: center;
        color: #2e8b57;
        font-weight: bold;
        background: #e9f7ef;
        padding: 10px;
        border-radius: 5px;
    }
</style>
@endsection

@section('content')
<div class="form-container">
    <h2>✏️ Editar Página "Quiénes Somos"</h2>
    @if(session('success'))
        <div class="mensaje">{{ session('success') }}</div>
    @endif
    <form method="POST" action="{{ route('admin.historia.update') }}">
        @csrf
        <label>Misión:</label>
        <textarea name="mision">{{ $data['mision'] ?? '' }}</textarea>

        <label>Visión:</label>
        <textarea name="vision">{{ $data['vision'] ?? '' }}</textarea>

        <label>Valores (uno por línea):</label>
        <textarea name="valores">{{ implode("\n", $data['valores'] ?? []) }}</textarea>

        <button type="submit">💾 Guardar Cambios</button>
        <a href="{{ route('admin.index') }}" style="margin-left: 15px; text-decoration: none; color: #4caf50;">Regresar</a>
    </form>
</div>
@endsection
