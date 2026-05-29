<x-app-layout>

<div class="container mt-4">

<h1>Editar Usuario</h1>

<form action="{{ route('users.update',
$user) }}"
method="POST">

@csrf
@method('PUT')

<input type="text"
name="name"
value="{{ $user->name }}"
class="form-control mb-2">

<input type="email"
name="email"
value="{{ $user->email }}"
class="form-control mb-2">

<select name="role"
class="form-control mb-2">

<option value="usuario">

Usuario

</option>

<option value="admin">

Administrador

</option>

</select>

<button class="btn btn-primary">

Actualizar

</button>

</form>

</div>

</x-app-layout>