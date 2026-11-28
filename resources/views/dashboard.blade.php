@extends('layout.app')

@section('content')
    <h4 class="mb-4">Bienvenue, {{ Auth::user()->name }} 👋</h4>
    <p>Ceci est ton tableau de bord.</p>
@endsection
