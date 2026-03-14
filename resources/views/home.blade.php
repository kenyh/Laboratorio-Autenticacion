@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">Panel de Control</div>
            <div class="card-body">
                <h5>Bienvenido, {{ Auth::user()->name }}!</h5>
                <p>Tu rol:
                    @foreach(Auth::user()->roles as $role)
                        <span class="badge badge-role badge-{{ $role->name }}">
                            {{ ucfirst($role->name) }}
                        </span>
                    @endforeach
                </p>
                <hr>
                <p>Tus permisos:</p>
                <ul>
                    @foreach(Auth::user()->getAllPermissions() as $permission)
                        <li>{{ $permission->name }}</li>
                    @endforeach
                </ul>
                <a href="{{ route('tasks.index') }}" class="btn btn-primary">Ir a Tareas</a>
            </div>
        </div>
    </div>
</div>
@endsection
