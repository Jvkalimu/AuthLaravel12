@extends("base")


@section('title',"Inscription")

@section('content')

    <div class="max-w-lg mx-auto p-6 bg-white rounded-lg shadow-md">

        @if(session('success'))
            <div class="bg-red-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4(role='alert')">
                     <strong class="font-bold">Success !</strong>
                <span class="block sm:inline">{{ session('success')}}</span>

            </div>
        @endif

            <form action="{{ route('registration.register') }}" method="POST" class="mt-6">

                @csrf

                <div class="mb-4">
                    <label for="name" class="block text-sm font-medium text-gray-700">Nom</label>
                    <input type="text" name="name" id="name" class="mt-1 p-3 block w-full border-gray-300 outline-none
                    rounded-md shadow-md" value="{{ old('name') }}">

                    @error('name')
                    <span class="text-red-500 text-sm">{{$message}}</span>
                    @enderror
                </div>
                <div class="mb-4">
                    <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                    <input type="email" name="email" id="email" class="mt-1 p-3 block w-full border-gray-300 outline-none
                    rounded-md shadow-md" value="{{ old('email') }}">

                    @error('email')
                    <span class="text-red-500 text-sm">{{$message}}</span>
                    @enderror
                </div>
                <div class="mb-4">
                    <label for="password" class="block text-sm font-medium text-gray-700">Mot de passe</label>
                    <input type="password" name="password" id="password" class="mt-1 p-3 block w-full border-gray-300 outline-none
                    rounded-md shadow-md" value="{{ old('password') }}">

                    @error('password')
                    <span class="text-red-500 text-sm">{{$message}}</span>
                    @enderror
                </div>
                <div class="mb-4">
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Confirmez votre mot de passe</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" class="mt-1 p-3 block w-full border-gray-300 outline-none
                    rounded-md shadow-md">

                <button type="submit" class="w-full py-2 px-4 bg-purple-700 hover:bg-purple-500 text-white rounded-md">
                    S'inscrire
                </button>
                <p class="my-2">
                    Déjà un compte !
                    <a href="{{route('login')}}" class="text-red-500">
                       Se connecter
                    </a>
                </p>

            </form>
    </div>

@endsection

