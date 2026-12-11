@extends('layouts.app')

@section('title', 'Détail Catégorie')

@section('content')
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1 text-dark">Détail de la catégorie</h1>
            <p class="text-secondary small mb-0">Informations complètes de la catégorie</p>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary rounded-3 px-3 py-2 d-inline-flex align-items-center gap-2">
                <i class="bi bi-arrow-left"></i>
                <span>Retour</span>
            </a>

            <a href="{{ route('categories.edit', $category) }}" class="btn btn-primary rounded-3 px-3 py-2 d-inline-flex align-items-center gap-2 shadow-sm">
                <i class="bi bi-pencil-square"></i>
                <span>Modifier</span>
            </a>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-12 col-md-8 col-lg-6">
            <div class="border rounded-3 p-4 bg-light bg-opacity-50" style="border-color: #e2e8f0 !important;">
                <div class="d-flex align-items-center gap-3 pb-3 mb-3 border-bottom" style="border-color: #e2e8f0 !important;">
                    <span class="bg-primary bg-opacity-10 text-primary rounded-3 d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width: 48px; height: 48px;">
                        <i class="bi bi-tag fs-4"></i>
                    </span>
                    <div>
                        <span class="text-secondary small d-block">Nom de la catégorie</span>
                        <h2 class="h5 fw-bold text-dark mb-0">{{ $category->nom }}</h2>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center">
                    <span class="text-secondary small">Identifiant (ID)</span>
                    <span class="badge bg-secondary bg-opacity-10 text-dark border px-3 py-2 rounded-pill">#{{ $category->id }}</span>
                </div>
            </div>
        </div>
    </div>
@endsection