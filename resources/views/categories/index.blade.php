@extends('layouts.app')

@section('title', 'Catégories')

@section('content')
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1 text-dark">Catégories</h1>
            <p class="text-secondary small mb-0">Gestion de la liste des catégories</p>
        </div>

        <a href="{{ route('categories.create') }}" class="btn btn-primary rounded-3 px-3 py-2 d-inline-flex align-items-center gap-2 shadow-sm">
            <i class="bi bi-plus-lg"></i>
            <span>Nouvelle Catégorie</span>
        </a>
    </div>

    <div class="table-responsive rounded-3 border" style="border-color: #e2e8f0 !important;">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light text-secondary small text-uppercase">
                <tr>
                    <th class="py-3 ps-4">Nom</th>
                    <th class="py-3 pe-4 text-end" style="width: 240px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categories as $categorie)
                    <tr>
                        <td class="ps-4 fw-medium text-dark">
                            <span class="d-inline-flex align-items-center gap-2">
                                <span class="bg-primary bg-opacity-10 text-primary rounded-2 d-inline-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                                    <i class="bi bi-tag"></i>
                                </span>
                                {{ $categorie->nom }}
                            </span>
                        </td>
                        <td class="pe-4 text-end">
                            <div class="d-inline-flex align-items-center justify-content-end gap-2">
                                <a href="{{ route('categories.show', $categorie) }}" class="btn btn-sm btn-outline-secondary rounded-2" title="Voir">
                                    <i class="bi bi-eye"></i>
                                    <span class="d-none d-md-inline ms-1">Voir</span>
                                </a>

                                <a href="{{ route('categories.edit', $categorie) }}" class="btn btn-sm btn-outline-primary rounded-2" title="Modifier">
                                    <i class="bi bi-pencil-square"></i>
                                    <span class="d-none d-md-inline ms-1">Modifier</span>
                                </a>

                                <form method="POST" action="{{ route('categories.destroy', $categorie) }}" class="d-inline" onsubmit="return confirm('Supprimer cette catégorie ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-2" title="Supprimer">
                                        <i class="bi bi-trash"></i>
                                        <span class="d-none d-md-inline ms-1">Supprimer</span>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="2" class="text-center py-5 text-secondary">
                            <i class="bi bi-inbox fs-2 d-block mb-2 opacity-50"></i>
                            Aucune catégorie trouvée.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection