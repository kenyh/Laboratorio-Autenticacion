@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card border-danger">
            <div class="card-header bg-danger text-white">Acceso Denegado</div>
            <div class="card-body text-center">
                <h1 class="display-1 text-danger">403</h1>
                <p class="lead">No tienes permisos para acceder a esta sección.</p>
                <p>Tu rol actual no incluye los permisos necesarios para realizar esta acción.</p>
                <a href="{{ route('tasks.index') }}" class="btn btn-primary">Volver a Tareas</a>
            </div>
        </div>
    </div>
</div>
@endsection
