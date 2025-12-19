@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-900">

    <div class="bg-gray-800 p-10 rounded-xl shadow-lg w-full max-w-md">
        <h1 class="text-3xl font-bold text-red-700 mb-6 text-center">Connexion Admin</h1>

        @if($errors->any())
            <div class="bg-red-700 text-white p-3 rounded mb-4">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login') }}">
            @csrf

            <div class="mb-4">
                <label class="block text-white mb-1">Email</label>
                <input type="email" name="email"
                       class="w-full p-2 rounded bg-gray-700 text-white"
                       required>
            </div>

            <div class="mb-4">
                <label class="block text-white mb-1">Mot de passe</label>
                <input type="password" name="password"
                       class="w-full p-2 rounded bg-gray-700 text-white"
                       required>
            </div>

            <button type="submit"
                    class="w-full bg-red-700 hover:bg-red-800 text-white font-bold py-2 px-4 rounded">
                Se connecter
            </button>
        </form>
    </div>

</div>
@endsection
