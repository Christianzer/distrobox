@extends('layout')
@section('content')
    @php
        $dxGroupes = ['SC' => 'Commercial', 'SP' => 'Superviseur', 'SA' => 'Super Admin', 'FO' => 'Fournisseur', 'CL' => 'Client', 'GE' => 'Gérant', 'DM' => 'Client DMG'];
    @endphp

    <div class="dx-page-head">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item active" aria-current="page">Gestion du personnel</li>
                </ol>
            </nav>
            <div class="dx-page-sub">Comptes utilisateurs, rôles et entrepôts affectés.</div>
        </div>
    </div>

    @if (session()->has('message'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session()->get('message') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if (session()->has('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session()->get('error') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="card mb-4">
        <div class="card-header bg-primary">
            <span class="m-0 font-weight-bold text-white">{{ isset($editUser) ? 'Modifier un personnel' : 'Ajouter un nouveau personnel' }}</span>
        </div>
        <div class="card-body">
            <form action="{{ isset($editUser) ? route('users.update', $editUser->id) : route('users.store') }}" method="post" enctype="multipart/form-data">
                @csrf
                @if(isset($editUser))
                    @method('PUT')
                @endif

                <div class="dx-section-title">Identité</div>
                <div class="form-row">
                    <div class="form-group col-md-5">
                        <label>Nom et prénoms</label>
                        <input type="text" class="form-control" required name="nom" placeholder="Ex. Kouassi Jean" value="{{ isset($editUser) ? $editUser->personnel : '' }}">
                    </div>
                    <div class="form-group col-md-4">
                        <label>Téléphone</label>
                        <input type="text" class="form-control" name="telephone" placeholder="07 00 00 00 00" value="{{ isset($editUser) ? $editUser->telephone : '' }}" required>
                    </div>
                    <div class="form-group col-md-3">
                        <label>Photo</label>
                        <input type="file" class="form-control" name="photo" accept="image/*">
                    </div>
                    <div class="form-group col-md-5">
                        <label>Email</label>
                        <input type="email" class="form-control" name="mail" placeholder="nom@exemple.com" value="{{ isset($editUser) ? $editUser->email : '' }}">
                    </div>
                </div>

                <div class="dx-section-title">Accès</div>
                <div class="form-row">
                    <div class="form-group col-md-4">
                        <label>Nom d'utilisateur</label>
                        <input type="text" class="form-control" required name="username" autocomplete="off" value="{{ isset($editUser) ? $editUser->username : '' }}">
                    </div>
                    <div class="form-group col-md-4">
                        <label>Mot de passe</label>
                        <input type="password" class="form-control" @if(!isset($editUser)) required @endif name="password" value="" autocomplete="new-password">
                        @if(isset($editUser))
                            <small class="form-text text-muted">Laissez vide pour conserver le mot de passe actuel.</small>
                        @endif
                    </div>
                    <div class="form-group col-md-4">
                        <label>Type d'utilisateur</label>
                        <select class="form-control" required name="groupe">
                            @if (auth()->user()->groupe == 'GE')
                                <option value="SC" {{ isset($editUser) && $editUser->groupe == 'SC' ? 'selected' : '' }}>Commercial</option>
                                <option value="DM" {{ isset($editUser) && $editUser->groupe == 'DM' ? 'selected' : '' }}>Client DMG</option>
                                <option value="CL" {{ isset($editUser) && $editUser->groupe == 'CL' ? 'selected' : '' }}>Client</option>
                            @else
                                <option value="SC" {{ isset($editUser) && $editUser->groupe == 'SC' ? 'selected' : '' }}>Commercial</option>
                                <option value="SP" {{ isset($editUser) && $editUser->groupe == 'SP' ? 'selected' : '' }}>Superviseur</option>
                                <option value="SA" {{ isset($editUser) && $editUser->groupe == 'SA' ? 'selected' : '' }}>Super Admin</option>
                                <option value="FO" {{ isset($editUser) && $editUser->groupe == 'FO' ? 'selected' : '' }}>Fournisseur</option>
                                <option value="CL" {{ isset($editUser) && $editUser->groupe == 'CL' ? 'selected' : '' }}>Client</option>
                                <option value="GE" {{ isset($editUser) && $editUser->groupe == 'GE' ? 'selected' : '' }}>Gerant</option>
                                <option value="DM" {{ isset($editUser) && $editUser->groupe == 'DM' ? 'selected' : '' }}>Client DMG</option>
                            @endif
                        </select>
                    </div>
                </div>

                <div class="dx-section-title">Affectation</div>
                <div class="form-row">
                    <div class="form-group col-md-8">
                        <label>Entrepôts</label>
                        <select
                            class="form-control select2"
                            name="entrepot_id[]"
                            @if(auth()->user()->groupe != 'GE' && auth()->user()->groupe != 'SP')
                                multiple
                            @endif
                        >
                            @if(auth()->user()->groupe != 'GE' && auth()->user()->groupe != 'SP')
                                <option value=""></option> <!-- Valeur nulle possible -->
                            @endif
                            @php
                                // Décoder JSON des entrepots sélectionnés si édition
                                $selectedEntrepots = isset($editUser) ? json_decode($editUser->entrepot_id ?? '[]', true) : [];
                            @endphp
                            @foreach($entrepots as $entrepot)
                                <option value="{{ $entrepot->id_entrepot }}"
                                    {{ in_array($entrepot->id_entrepot, $selectedEntrepots) ? 'selected' : '' }}>
                                    {{ $entrepot->nom }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group col-md-4">
                        <label>Dépenses</label>
                        <input type="text" class="form-control" name="depenses" value="{{ isset($editUser) ? $editUser->depense : 0 }}">
                    </div>
                </div>

                <div align="right">
                    <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">Annuler</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> {{ isset($editUser) ? 'Mettre à jour' : 'Enregistrer' }}
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header bg-primary">
            <span class="m-0 font-weight-bold text-white">Liste des utilisateurs</span>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table" id="dataTable">
                    <thead class="bg-primary">
                    <tr class="text-white">
                        <th>Utilisateur</th>
                        <th>Email</th>
                        <th>Téléphone</th>
                        <th>Rôle</th>
                        <th>Entrepôts</th>
                        <th class="text-right">Dépense</th>
                        <th class="text-right">Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($users as $user)
                        @php
                            $uParts = preg_split('/\s+/', trim((string) $user->personnel));
                            $uInit = mb_strtoupper(mb_substr($uParts[0] ?? '', 0, 1) . mb_substr($uParts[1] ?? '', 0, 1));
                        @endphp
                        <tr>
                            <td>
                                <div class="dx-person">
                                    @if ($user->photo)
                                        <img src="{{ asset('public/photos/' . $user->photo) }}" alt="Photo de {{ $user->personnel }}" class="dx-person-img">
                                    @else
                                        <span class="dx-avatar">{{ $uInit ?: '?' }}</span>
                                    @endif
                                    <div>
                                        <div class="dx-person-name">{{ ucwords(mb_strtolower($user->personnel)) }}</div>
                                        <div class="dx-person-sub">{{ $user->username }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->telephone }}</td>
                            <td><span class="dx-chip dx-chip-brand">{{ $dxGroupes[$user->groupe] ?? $user->groupe }}</span></td>
                            <td>
                                @foreach($user->entrepots as $entrepot)
                                    <span class="dx-chip">{{ $entrepot->nom }}</span>
                                @endforeach
                            </td>
                            <td class="text-right">{{ $user->depense }}</td>
                            <td class="text-right text-nowrap">
                                <a href="{{ route('users.edit', $user->id) }}" class="btn btn-sm btn-outline-primary"><i class="fas fa-pen"></i> Modifier</a>
                                <form action="{{ route('users.destroy', $user->id) }}" method="post" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash-alt"></i> Supprimer</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

@endsection
@section('js')
    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <!-- Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        // Call the dataTables jQuery plugin
        $(document).ready(function() {
            $('#dataTable').DataTable({
                "ordering": false,
                "language": {
                    "sEmptyTable": "Aucune donnée disponible dans le tableau",
                    "sInfo": "Affichage de l'élément _START_ à _END_ sur _TOTAL_ éléments",
                    "sInfoEmpty": "Affichage de l'élément 0 à 0 sur 0 élément",
                    "sInfoFiltered": "(filtré à partir de _MAX_ éléments au total)",
                    "sLengthMenu": "Afficher _MENU_ éléments",
                    "sLoadingRecords": "Chargement...",
                    "sProcessing": "Traitement...",
                    "sSearch": "Rechercher :",
                    "sZeroRecords": "Aucun élément correspondant trouvé",
                    "oPaginate": {
                        "sFirst": "Premier",
                        "sLast": "Dernier",
                        "sNext": "Suivant",
                        "sPrevious": "Précédent"
                    }
                }
            });
        });



        $(document).ready(function() {
            $('.select2').select2({
                placeholder: "Sélectionnez un ou plusieurs entrepôts",
                allowClear: true,
                width: '100%'
            });
        });


    </script>
@endsection
