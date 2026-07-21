@extends('cms.layout')

@section('title', 'Usuarios')

@section('content')
    @php($displayTimezone = config('app.display_timezone', 'America/Guatemala'))

    <div class="page-head">
        <div>
            <p class="eyebrow">Administración</p>
            <h1>Usuarios</h1>
            <p class="page-copy">Crea, edita o elimina usuarios con rol admin o user.</p>
        </div>
        <a class="button" href="{{ route('cms.users.create') }}">Crear usuario</a>
    </div>

    <section class="card card-pad">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Correo</th>
                        <th>Rol</th>
                        <th>Creado</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        <tr>
                            <td><strong>{{ $user->name }}</strong></td>
                            <td>{{ $user->email }}</td>
                            <td><span class="status {{ $user->role === 'admin' ? 'approved' : 'pending' }}">{{ $user->role }}</span></td>
                            <td>{{ $user->created_at?->copy()->timezone($displayTimezone)->format('d/m/Y H:i') }}</td>
                            <td>
                                <div class="form-actions" style="margin: 0;">
                                    <a class="ghost-button" href="{{ route('cms.users.edit', $user) }}">Editar</a>
                                    @if($user->id !== auth()->id())
                                        <form method="post" action="{{ route('cms.users.destroy', $user) }}" onsubmit="return confirm('¿Eliminar este usuario?')">
                                            @csrf
                                            @method('delete')
                                            <button class="ghost-button danger" type="submit">Eliminar</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5">No hay usuarios.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">
            {{ $users->links('vendor.pagination.cms') }}
        </div>
    </section>
@endsection
