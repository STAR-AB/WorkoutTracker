@extends('layout.app')

@section('content')
    {{-- Titre + bouton qui ouvre / ferme le formulaire --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">Clients</h4>
        <button class="btn btn-primary" type="button"
                data-bs-toggle="collapse" data-bs-target="#formClient">
            + Ajouter un client
        </button>
    </div>

    {{-- Message de succès --}}
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Erreurs (validation ou suppression) --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Formulaire caché. Il reste ouvert s'il y a des erreurs, pour corriger. --}}
    <div class="collapse {{ $errors->hasAny(['name', 'email', 'password', 'birth_date', 'role']) ? 'show' : '' }}" id="formClient">
        <div class="card mb-4">
            <div class="card-body">
                <form action="{{ route('clients.store') }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="name">Nom</label>
                            <input type="text" id="name" name="name" value="{{ old('name') }}" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="email">Email</label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="password">Mot de passe</label>
                            <input type="password" id="password" name="password" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="birth_date">Date de naissance</label>
                            <input type="date" id="birth_date" name="birth_date" value="{{ old('birth_date') }}" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="role">Rôle</label>
                            <select id="role" name="role" class="form-select">
                                <option value="user" @selected(old('role') === 'user')>User</option>
                                <option value="admin" @selected(old('role') === 'admin')>Admin</option>
                            </select>
                        </div>
                    </div>
                    <div class="mt-4">
                        <button type="submit" class="btn btn-success">Enregistrer</button>
                        <button type="button" class="btn btn-outline-secondary"
                                data-bs-toggle="collapse" data-bs-target="#formClient">Annuler</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Tableau des utilisateurs --}}
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nom</th>
                        <th>Email</th>
                        <th>Date de naissance</th>
                        <th>Rôle</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td>{{ $user->id }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->birth_date ?? '-' }}</td>
                            <td>
                                <span class="badge {{ $user->role === 'admin' ? 'bg-label-danger' : 'bg-label-primary' }}">
                                    {{ $user->role }}
                                </span>
                            </td>
                            <td class="text-end">
                                {{-- Pas de bouton Supprimer sur son propre compte --}}
                                @if ($user->id != auth()->id())
                                    <form action="{{ route('clients.destroy', $user) }}" method="POST"
                                          onsubmit="return confirm('Supprimer ce client ?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">Supprimer</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">Aucun client.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $users->links() }}
    </div>
@endsection
