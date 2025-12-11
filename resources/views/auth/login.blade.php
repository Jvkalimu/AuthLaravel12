@extends('base')

@section('title', 'Connexion')

@section('content')
<div class="bg-red-500 text-white p-5 mt-10">
    TAILWIND FONCTIONNE 🎉
</div>

<div class="max-w-md mx-auto p-6 bg-white shadow rounded mt-6">
    <h1 class="text-2xl font-bold mb-4">Connexion</h1>

    <form action="" method="post">
        @csrf
        <input type="email" name="email"
            class="border p-2 w-full mb-4 rounded"
            placeholder="Email">

        <input type="password" name="password"
            class="border p-2 w-full mb-4 rounded"
            placeholder="Mot de passe">

        <button class="bg-blue-600 text-white px-4 py-2 rounded w-full">
            Se connecter
        </button>
    </form>
</div>
@endsection
