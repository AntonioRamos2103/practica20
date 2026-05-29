<x-app-layout>

<div class="container mt-4">

<h1>ADMINISTRADOR</h1>

<a href="{{ route('users.create') }}"
class="btn btn-primary mb-3">

Nuevo Usuario

</a>

<table class="table table-bordered">

<tr>
<th>ID</th>
<th>Nombre</th>
<th>Email</th>
<th>Rol</th>
<th>Acciones</th>
</tr>

@foreach($users as $user)

<tr>

<td>{{ $user->id }}</td>
<td>{{ $user->name }}</td>
<td>{{ $user->email }}</td>
<td>{{ $user->role }}</td>

<td>

<a href="{{ route('users.edit',
$user) }}"
class="btn btn-warning">

Editar

</a>

<form action="{{ route('users.destroy',
$user) }}"
method="POST"
style="display:inline">

@csrf
@method('DELETE')

<button class="btn btn-danger">

Eliminar

</button>

</form>

</td>

</tr>

@endforeach

</table>

</div>

</x-app-layout>