@extends('layouts.admin')

@section('title', 'Adoptantes')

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

    table {
        width: 100%;
        border-collapse: collapse;
        margin: 20px 0;
        background-color: #fff;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        border-radius: 10px;
        overflow: hidden;
    }

    th {
        background-color: #6f9f84;
        color: #000;
        padding: 12px 10px;
        text-transform: uppercase;
    }

    td {
        padding: 10px;
        border-bottom: 1px solid #ddd;
        text-align: center;
    }

    tr:nth-child(even) {
        background-color: #f8f8ff;
    }

    tr:hover {
        background-color: #f1f0ff;
    }
</style>
@endsection

@section('content')
<h2>Adoptantes Registrados</h2>

<table>
    <thead>
        <tr>
            <th>Documento</th>
            <th>Nombre</th>
            <th>Email</th>
            <th>Teléfono</th>
            <th>Dirección</th>
        </tr>
    </thead>
    <tbody>
        @forelse($adoptantes as $row)
        <tr>
            <td>{{ $row->Usu_documento }}</td>
            <td>{{ $row->Usu_nombre }}</td>
            <td>{{ $row->Usu_email }}</td>
            <td>{{ $row->Usu_telefono }}</td>
            <td>{{ $row->Usu_direccion }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="5">No hay adoptantes registrados.</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection
