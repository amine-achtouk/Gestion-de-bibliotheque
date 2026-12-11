@extends('layouts.app')

@section('title', 'Nouvelle Catégorie')

@section('content')
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1 text-dark">Nouvelle Catégorie</h1>
            <p class="text-secondary small mb-0">Ajouter une nouvelle catégorie au système</p>
        </div>

        <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary rounded-3 px-3 py-2 d-inline-flex align-items-center gap-2">
            <i class="bi bi-arrow-left"></i>
            <span>Retour</span>
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-12 col-md-8 col-lg-6">
            <form action="{{ route('categories.store') }}" method="POST" novalidate>
                @csrf

                <div class="mb-4">
                    <label for="nom" class="form-label fw-medium text-dark">
                        Nom de la catégorie <span class="text-danger">*</span>
                    </label>
                    <div class="input-group">
                        <span class="input-group-text bg-light text-secondary border-end-0">
                            <i class="bi bi-tag"></i>
                        </span>
                        <input
                            type="text"
                            id="nom"
                            name="nom"
                            value="{{ old('nom') }}"
                            class="form-control border-start-0 ps-0 @error('nom') is-invalid @enderror"
                            placeholder="Ex: Développement Web"
                            autofocus
                            required
                        >
                        @error('nom')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 pt-2">
                    <a href="{{ route('categories.index') }}" class="btn btn-light border rounded-3 px-4 py-2 text-secondary">
                        Annuler
                    </a>
                    <button type="submit" class="btn btn-primary rounded-3 px-4 py-2 d-inline-flex align-items-center gap-2 shadow-sm">
                        <i class="bi bi-check-lg"></i>
                        <span>Enregistrer</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection