@extends('layouts.admin')

@section('title', 'Citas Agendadas')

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

    .badge-pend {
        background: #ffcc00;
        padding: 5px 10px;
        border-radius: 4px;
        font-weight: bold;
    }

    .badge-ok {
        background: #4caf50;
        color: white;
        padding: 5px 10px;
        border-radius: 4px;
        font-weight: bold;
    }
</style>
@endsection

@section('content')
<h2>📅 Historial de Citas Agendadas</h2>

<table>
    <thead>
        <tr>
            <th>ID Cita</th>
            <th>Mascota</th>
            <th>Veterinario Asignado</th>
            <th>Fecha</th>
            <th>Motivo / Descripción</th>
            <th>Estado</th>
        </tr>
    </thead>
    <tbody>
        @forelse($citas as $row)
        <tr>
            <td>#{{ $row->Cita_id }}</td>
            <td>{{ $row->Anim_nombre }}</td>
            <td>{{ $row->Veterinario_nombre }}</td>
            <td>{{ \Carbon\Carbon::parse($row->Cita_fecha)->format('d/m/Y') }}</td>
            <td>{{ $row->Cita_motivo }}</td>
            <td>
                @if($row->Cita_estado == 'Pendiente')
                    <span class="badge-pend">Pendiente</span>
                @else
                    <span class="badge-ok">{{ $row->Cita_estado }}</span>
                @endif
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="6">No hay citas registradas en el sistema.</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection
