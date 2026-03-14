@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Listado de Tareas</span>
                @can('crear tareas')
                    <a href="{{ route('tasks.create') }}" class="btn btn-primary btn-sm">+ Nueva Tarea</a>
                @endcan
            </div>
            <div class="card-body">
                @if($tasks->isEmpty())
                    <p class="text-muted">No hay tareas registradas.</p>
                @else
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Título</th>
                                <th>Descripción</th>
                                <th>Estado</th>
                                <th>Fecha</th>
                                @canany(['editar tareas', 'eliminar tareas'])
                                    <th>Acciones</th>
                                @endcanany
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($tasks as $task)
                            <tr>
                                <td>{{ $task->id }}</td>
                                <td>{{ $task->title }}</td>
                                <td>{{ Str::limit($task->description, 50) }}</td>
                                <td>
                                    @php
                                        $statusColors = [
                                            'pendiente' => 'warning',
                                            'en_progreso' => 'info',
                                            'completada' => 'success',
                                        ];
                                    @endphp
                                    <span class="badge bg-{{ $statusColors[$task->status] ?? 'secondary' }}">
                                        {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                                    </span>
                                </td>
                                <td>{{ $task->created_at->format('d/m/Y') }}</td>
                                @canany(['editar tareas', 'eliminar tareas'])
                                <td>
                                    @can('editar tareas')
                                        <a href="{{ route('tasks.edit', $task) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                                    @endcan
                                    @can('eliminar tareas')
                                        <form action="{{ route('tasks.destroy', $task) }}" method="POST" class="d-inline"
                                              onsubmit="return confirm('¿Eliminar esta tarea?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger">Eliminar</button>
                                        </form>
                                    @endcan
                                </td>
                                @endcanany
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
