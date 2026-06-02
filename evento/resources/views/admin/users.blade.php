@extends('layouts.app')

@section('title', 'Gestion des Utilisateurs')

@section('content')
<div class="card border-0 shadow-sm bg-white">
    <div class="card-header bg-white py-3 border-bottom-0 d-flex justify-content-between align-items-center">
        <h5 class="fw-bold text-navy mb-0">Liste des utilisateurs</h5>
        <div class="input-group w-25">
            <input type="text" class="form-control form-control-sm" placeholder="Rechercher...">
            <button class="btn btn-navy btn-sm"><i class="bi bi-search"></i></button>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="px-4">Nom</th>
                        <th>Email</th>
                        <th>Rôle</th>
                        <th>Inscriptions</th>
                        <th>Date d'inscription</th>
                        <th class="px-4 text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                    <tr>
                        <td class="px-4">
                            <div class="d-flex align-items-center">
                                <div class="rounded-circle bg-navy text-white d-flex align-items-center justify-content-center fw-bold me-3" style="width: 32px; height: 32px; font-size: 12px;">
                                    {{ strtoupper(substr($user->nom, 0, 1)) }}
                                </div>
                                <div class="fw-bold text-navy">{{ $user->nom }}</div>
                            </div>
                        </td>
                        <td>{{ $user->email }}</td>
                        <td>
                            @if($user->role === 'admin')
                                <span class="badge bg-navy text-white">Administrateur</span>
                            @else
                                <span class="badge bg-light text-navy border">Utilisateur</span>
                            @endif
                        </td>
                        <td>
                            <span class="fw-bold">{{ $user->participations_count }}</span>
                        </td>
                        <td class="small text-muted">{{ $user->created_at->format('d/m/Y') }}</td>
                        <td class="px-4 text-end">
                            <button class="btn btn-light btn-sm"><i class="bi bi-pencil"></i></button>
                            <button class="btn btn-light btn-sm text-danger"><i class="bi bi-trash"></i></button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="mt-4 d-flex justify-content-center">
    {{ $users->links() }}
</div>
@endsection
