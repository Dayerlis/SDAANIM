@extends('layouts.admin')

@section('title', 'Solicitudes de Mascotas')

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

    .badge {
        background: #ffcc00;
        padding: 5px 10px;
        border-radius: 4px;
        font-weight: bold;
    }
</style>
@endsection

@section('content')
<h2>Solicitudes de Mascotas (Adopciones enviadas)</h2>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Usuario</th>
            <th>Animal</th>
            <th>Fecha Solicitud</th>
            <th>Motivo</th>
            <th>Otras Mascotas</th>
            <th>Vivienda</th>
            <th>Seguimiento</th>
            <th>Estado Actual</th>
        </tr>
    </thead>
    <tbody>
        @forelse($solicitudes as $row)
        <tr>
            <td>{{ $row->Soli_id }}</td>
            <td>{{ $row->Usu_documento }}</td>
            <td>{{ $row->Anim_id }}</td>
            <td>{{ $row->Soli_fecha }}</td>
            <td>{{ $row->Soli_motivo }}</td>
            <td>{{ $row->Soli_otras_mascotas }}</td>
            <td>{{ $row->Soli_tipo_vivienda }}</td>
            <td>
                @if($row->Segui_estado == "Realizada")
                    <b>Fecha:</b> {{ $row->Segui_fecha_visita }}<br>
                    <b>Informe:</b> {{ $row->Segui_descripcion }}
                @else
                    <i>Aún no completado</i>
                @endif
            </td>
            <td>
                @if(empty($row->Segui_estado))
                    <a href="#">Asignar Voluntario</a>
                @elseif($row->Segui_estado == "Realizada")
                    <a href="#">Aprobar</a> | <a href="#">Rechazar</a>
                @else
                    <span class="badge">En seguimiento…</span>
                @endif
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="9">No hay solicitudes pendientes.</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection
