@extends('cms.layout')

@section('title', $mode === 'create' ? 'Crear usuario' : 'Editar usuario')

@section('content')
    <div class="page-head">
        <div>
            <p class="eyebrow">Usuarios</p>
            <h1>{{ $mode === 'create' ? 'Crear usuario' : 'Editar usuario' }}</h1>
            <p class="page-copy">Los administradores gestionan usuarios, Visa, banco e historial. Los usuarios gestionan historial y banco.</p>
        </div>
        <a class="ghost-button" href="{{ route('cms.users') }}">Regresar</a>
    </div>

    <section class="card card-pad">
        <form method="post" action="{{ $mode === 'create' ? route('cms.users.store') : route('cms.users.update', $user) }}">
            @csrf
            @if($mode === 'edit')
                @method('put')
            @endif

            <div class="form-grid">
                <div class="field">
                    <label for="name">Nombre</label>
                    <input id="name" name="name" value="{{ old('name', $user->name) }}" required>
                </div>

                <div class="field">
                    <label for="email">Correo</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required>
                </div>

                <div class="field">
                    <label for="role">Rol</label>
                    <select id="role" name="role" required>
                        <option value="user" @selected(old('role', $user->role) === 'user')>User</option>
                        <option value="admin" @selected(old('role', $user->role) === 'admin')>Admin</option>
                    </select>
                </div>

                <div class="field">
                    <label for="password">Contraseña {{ $mode === 'edit' ? '(opcional)' : '' }}</label>
                    <input id="password" name="password" type="password" @required($mode === 'create')>
                </div>

                <div class="field">
                    <label for="password_confirmation">Confirmar contraseña</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" @required($mode === 'create')>
                </div>
            </div>

            <div class="form-actions">
                <button class="button" type="submit">{{ $mode === 'create' ? 'Crear usuario' : 'Guardar cambios' }}</button>
                <a class="ghost-button" href="{{ route('cms.users') }}">Cancelar</a>
            </div>
        </form>
    </section>
@endsection
