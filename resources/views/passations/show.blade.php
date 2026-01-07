@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="max-w-4xl mx-auto">
        <div class="bg-white rounded-lg shadow-lg p-6">
            <!-- Header -->
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-semibold text-gray-800">Détails de la passation</h1>
                <a href="{{ route('passations.index') }}" 
                   class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition-colors duration-150">
                    Retour à la liste
                </a>
            </div>

            <!-- Content -->
            <div class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="text-sm font-medium text-gray-600">Nom du patient</label>
                        <p class="text-lg text-gray-800">{{ $passation->nom_patient }}</p>
                    </div>

                    @if($passation->prenom)
                    <div>
                        <label class="text-sm font-medium text-gray-600">Prénom</label>
                        <p class="text-lg text-gray-800">{{ $passation->prenom }}</p>
                    </div>
                    @endif

                    @if($passation->cin)
                    <div>
                        <label class="text-sm font-medium text-gray-600">CIN</label>
                        <p class="text-lg text-gray-800">{{ $passation->cin }}</p>
                    </div>
                    @endif

                    @if($passation->ip)
                    <div>
                        <label class="text-sm font-medium text-gray-600">IP</label>
                        <p class="text-lg text-gray-800">{{ $passation->ip }}</p>
                    </div>
                    @endif

                    <div>
                        <label class="text-sm font-medium text-gray-600">Salle</label>
                        <p class="text-lg text-gray-800">{{ $passation->salle->nom ?? 'Non spécifiée' }}</p>
                    </div>

                    <div>
                        <label class="text-sm font-medium text-gray-600">Médecin</label>
                        <p class="text-lg text-gray-800">{{ $passation->user->name ?? 'Inconnu' }}</p>
                    </div>

                    <div>
                        <label class="text-sm font-medium text-gray-600">Date de passation</label>
                        <p class="text-lg text-gray-800">{{ \Carbon\Carbon::parse($passation->date_passation)->format('d/m/Y H:i') }}</p>
                    </div>
                </div>

                @if($passation->description)
                <div class="mt-6">
                    <label class="text-sm font-medium text-gray-600">Description</label>
                    <div class="mt-2 p-4 bg-gray-50 rounded-lg">
                        {!! nl2br(e($passation->description)) !!}
                    </div>
                </div>
                @endif

                @if($passation->file_attachment)
                <div class="mt-6">
                    <label class="text-sm font-medium text-gray-600">Fichier joint</label>
                    <div class="mt-2">
                        <a href="{{ route('passations.download', $passation) }}" 
                           class="inline-flex items-center px-4 py-2 bg-blue-500 hover:bg-blue-600 text-white rounded-lg transition-colors duration-150">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            Télécharger le fichier
                        </a>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection