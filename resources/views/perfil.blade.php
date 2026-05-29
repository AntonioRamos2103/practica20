<x-app-layout>

<div class="container mt-5">

    <h1>PERFIL DEL USUARIO</h1>

    <hr>

    <p>
        <strong>Nombre:</strong>
        {{ auth()->user()->name }}
    </p>

    <p>
        <strong>Email:</strong>
        {{ auth()->user()->email }}
    </p>

    <p>
        <strong>Rol:</strong>
        {{ auth()->user()->role }}
    </p>

</div>

</x-app-layout>
