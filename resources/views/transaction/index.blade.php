@extends('layout')
@section('content')
    <div class="dx-page-head">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item active" aria-current="page">Gestion des transactions</li>
                </ol>
            </nav>
            <div class="dx-page-sub">Soldes du jour, saisie et suivi des opérations UV et cash.</div>
        </div>

        <div class="dx-filter">
            <label for="date_filter"><i class="far fa-calendar-alt mr-1"></i> Date</label>
            <input type="date" class="form-control" id="date_filter" style="width:auto">
            <button id="filter_btn" class="btn btn-primary"><i class="fas fa-sync-alt"></i> Actualiser</button>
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

    <style>
        .cash-bold { font-size: 25px; font-weight: bold; }
        .card-body .text-lg { font-size: 14px; }
        .card-body .h5 { font-size: 14px; }
        .negative-amount { background-color: #f8d7da; }
        .positive-amount { background-color: #d4edda; }
        .bg-orange { background-color: #ff9800 !important; }
        .bg-blue { background-color: #0077ff !important; }
        .bg-purple { background-color: #6f42c1 !important; }
        .bg-green { background-color: #28a745 !important; }
    </style>

    @if(in_array(auth()->user()->groupe, ['SC', 'SUW', 'SUO', 'SU']))
        <div class="dx-kpis mb-4">
            @if(auth()->user()->groupe == 'SC')
                <div class="dx-kpi dx-kpi-warn"><span>Cash en cours</span><strong id="cash_encours_autres"></strong></div>
            @endif
            @if(auth()->user()->groupe == 'SUW')
                <div class="dx-kpi dx-kpi-warn"><span>UV Wave en cours</span><strong id="uv_wave_encours_autres"></strong></div>
            @endif
            @if(auth()->user()->groupe == 'SUO' || auth()->user()->groupe == 'SU')
                <div class="dx-kpi dx-kpi-warn"><span>UV Orange en cours</span><strong id="uv_orange_encours_autres"></strong></div>
                <div class="dx-kpi dx-kpi-warn"><span>UV Djamo en cours</span><strong id="uv_djamo_encours_autres"></strong></div>
                <div class="dx-kpi dx-kpi-warn"><span>UV Push en cours</span><strong id="uv_push_encours_autres"></strong></div>
                <div class="dx-kpi dx-kpi-warn"><span>UV Trésor en cours</span><strong id="uv_tresor_encours_autres"></strong></div>
            @endif
        </div>
    @endif

    <div class="card mb-4">
        <div class="card-header bg-primary d-flex justify-content-between align-items-center">
            <span class="m-0 font-weight-bold text-white">Soldes du jour</span>
            <a href="{{route(('transactions.point'))}}" class="btn btn-sm btn-outline-primary" target="_blank" id="imprimerButton">
                <i class="fas fa-print"></i> Imprimer le point du jour
            </a>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table dx-solde mb-0">
                    <thead>
                    <tr>
                        <th>Compte</th>
                        <th class="text-right">Départ</th>
                        <th class="text-right">En cours</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr><td>Cash</td><td class="text-right" id="cash_depart">0</td><td class="text-right" id="cash_encours">0</td></tr>
                    <tr><td>UV Djamo</td><td class="text-right" id="uv_djamo_depart">0</td><td class="text-right" id="uv_djamo_encours">0</td></tr>
                    <tr><td>UV Orange</td><td class="text-right" id="uv_orange_depart">0</td><td class="text-right" id="uv_orange_encours">0</td></tr>
                    <tr><td>UV Push</td><td class="text-right" id="uv_push_depart">0</td><td class="text-right" id="uv_push_encours">0</td></tr>
                    <tr><td>UV Trésor</td><td class="text-right" id="uv_trmo_depart">0</td><td class="text-right" id="uv_trmo_encours">0</td></tr>
                    <tr><td>UV Wave</td><td class="text-right" id="uv_wave_depart">0</td><td class="text-right" id="uv_wave_encours">0</td></tr>
                    <tr><td>Dette</td><td class="text-right" id="dette_depart">0</td><td class="text-right" id="dette_encours">0</td></tr>
                    <tr><td>Avoir</td><td class="text-right" id="avoir_depart">0</td><td class="text-right" id="avoir_encours">0</td></tr>
                    </tbody>
                    <tfoot>
                    <tr><th>Total</th><th class="text-right" id="total_depart"></th><th class="text-right" id="total_encours"></th></tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <div id="alerte-solde" class="alert alert-warning" style="display: none;">
        Attention : veuillez recharger <strong id="elements-a-recharger"></strong>.
    </div>

    <div class="card mb-4">
        <div class="card-header bg-primary d-flex justify-content-between align-items-center flex-wrap" style="gap:.5rem">
            <span class="m-0 font-weight-bold text-white">Transactions</span>
            <div class="d-flex" style="gap:.5rem">
                @if(auth()->user()->groupe == 'SA'
    || auth()->user()->groupe == 'A'
    || auth()->user()->groupe == 'SC'
    || auth()->user()->groupe == 'SUW' || auth()->user()->groupe == 'SUO' || auth()->user()->groupe == 'SU')
                    @if(!in_array($typesUsers, ['SC']))
                        <button class="btn btn-primary" data-toggle="modal" data-target="#manageTransactionModalUV">
                            <i class="fas fa-plus"></i> Transaction UV
                        </button>
                    @endif
                    @if(!in_array($typesUsers, ['SUW','SUO','SU']))
                        <button class="btn btn-success" data-toggle="modal" data-target="#manageTransactionModalCash">
                            <i class="fas fa-plus"></i> Transaction cash
                        </button>
                    @endif
                @endif
            </div>
        </div>
        <div class="card-body">
            <div class="form-row dx-toolbar">
                <div class="form-group col-md-4 col-lg-3">
                    <label for="filter_type">Type de transaction</label>
                    <select id="filter_type" class="form-control">
                        <option value="">Tous</option>
                        <option value="AU">Achat UV</option>
                        <option value="RU">Retour UV</option>
                        <option value="EC">Encaissement Achat UV</option>
                        <option value="DC">Decaissement Retour UV</option>
                        <option value="DP">Depot</option>
                        <option value="RE">Retrait</option>
                    </select>
                </div>
                <div class="form-group col-md-4 col-lg-3">
                    <label for="filter_operateur">Opérateur</label>
                    <select id="filter_operateur" class="form-control">
                        <option value="">Tous</option>
                        <option value="orange">Orange Money</option>
                        <option value="wave">Wave</option>
                        <option value="djamo">Djamo</option>
                        <option value="push">Push</option>
                        <option value="trmo">Tresor Money</option>
                    </select>
                </div>
                <div class="form-group col-md-4 col-lg-3">
                    <label for="filter_agent">Agent</label>
                    <select id="filter_agent" class="form-control">
                        <option value="">Tous</option>
                        <option value="-1">BUREAU</option>
                        @foreach($agents as $agent)
                            <option value="{{ $agent->id }}">
                                {{ $agent->personnel }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table" id="transactions_table" style="width:100%">
                    <thead class="bg-primary">
                    <tr class="text-white">
                        <th>Heure</th>
                        <th>Client</th>
                        <th>Transaction</th>
                        <th class="text-center">Montant</th>
                        <th class="text-center">Operateur</th>
                        <th>Affiliation</th>
                        <th>Agent</th>
                        <th>Action</th>
                    </tr>
                    </thead>
                    <tfoot>
                    <tr>
                        <th colspan="3" class="text-right">Total</th>
                        <th id="total_amount" class="text-center font-weight-bold"></th>
                        <th colspan="4"></th>
                    </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>



    <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <form action="{{route('transactions.delete')}}" method="post">
            @csrf
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="deleteModalLabel">Confirmation de suppression</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="code_transaction" id="code_transaction">
                        Êtes-vous sûr de vouloir supprimer cet élément ?
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-danger">Supprimer</button>
                    </div>
                </div>
            </div>
        </form>

    </div>


    <div class="modal fade" id="manageTransactionModalUV" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
        <form id="manageTransactionForm" method="POST" action="{{route('transactions.store')}}">
            @csrf
            <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-primary">
                        <h5 class="modal-title text-white">Nouvelle transaction</h5>
                        <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">×</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-row">
                            <div class="form-group col-4">
                                <label for="transactionDate">Date et heure</label>
                                <input type="datetime-local" value="{{ date('Y-m-d H:i:s') }}" class="form-control" name="date_transaction" id="transactionDate" required>
                            </div>
                            <div class="form-group col-8 d-flex align-items-end">
                                <div class="w-100">
                                    <label for="type">Client</label>
                                    <div class="input-group">
                                        <input type="text" name="client" id="client" class="form-control" required readonly value="">
                                        <input type="hidden" name="code_client" id="code_client" class="form-control" value="">
                                        <div class="input-group-append">
                                            <button type="button" class="btn btn-outline-primary" data-toggle="modal" data-target="#clientSelectionModal">Choisir</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group col-8">
                                <label for="type">Type transaction</label>
                                <select class="form-control text-uppercase" name="type_transaction" id="type" required>
                                    @foreach($typesUV as $type)
                                        <option value="{{ $type['id'] }}">
                                            {{ $type['libelle'] }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-4">
                                <label for="montant">Montant</label>
                                <input type="text" class="form-control number-format" name="montant" id="montant" required>
                            </div>
                            <div class="form-group col-4">
                                <label for="agent">Agent recouvreur</label>
                                <select class="form-control" name="agent" id="agent">
                                    <option value="">Bureau</option>
                                    @foreach($agents as $agent)
                                        <option value="{{ $agent->id }}">
                                            {{ $agent->personnel }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-4">
                                <label for="operateur">Opérateur</label>
                                <select class="form-control" name="operateur" id="operateur">
                                    @foreach($operateurs as $operateur)
                                        <option value="{{ $operateur['id'] }}">
                                            {{ $operateur['libelle'] }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-4">
                                <label for="montant">Affiliation</label>
                                <input type="text" class="form-control" name="affiliation" id="affiliation">
                            </div>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-outline-secondary" type="button" data-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-primary">Enregistrer</button>
                    </div>
                </div>
            </div>
        </form>
    </div>



    <div class="modal fade" id="manageTransactionModalUVEdit" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
        <form id="manageTransactionForm" method="POST" action="{{route('transactions.update')}}">
            @csrf
            <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-primary">
                        <h5 class="modal-title text-white">Modifier transaction</h5>
                        <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">×</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-row">
                            <input type="hidden" name="code_transaction" id="code_transactionEdit">
                            <div class="form-group col-4">
                                <label for="transactionDate">Date et heure</label>
                                <input type="datetime-local" readonly class="form-control" name="date_transaction" id="transactionDateEdit" required>
                            </div>
                            <div class="form-group col-8 d-flex align-items-end">
                                <div class="w-100">
                                    <label for="type">Client</label>
                                    <div class="input-group">
                                        <input type="text" name="client" id="clientEdit" class="form-control" readonly value="">
                                        <input type="hidden" name="code_client" id="code_clientEdit" class="form-control" value="">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group col-8">
                                <label for="type">Type transaction</label>
                                <select class="form-control text-uppercase" name="type_transaction" id="typeEdit" readonly required>
                                    @foreach($typesUV as $type)
                                        <option value="{{ $type['id'] }}">
                                            {{ $type['libelle'] }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-4">
                                <label for="montant">Montant</label>
                                <input type="text" class="form-control number-format" name="montant" id="montantEdit" readonly required>
                            </div>
                            <div class="form-group col-4">
                                <label for="agent">Agent recouvreur</label>
                                <select class="form-control" name="agent" id="agentEdit">
                                    <option value="">Bureau</option>
                                    @foreach($agents as $agent)
                                        <option value="{{ $agent->id }}">
                                            {{ $agent->personnel }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-4">
                                <label for="operateur">Opérateur</label>
                                <select class="form-control" name="operateur" id="operateurEdit" disabled>
                                    @foreach($operateurs as $operateur)
                                        <option value="{{ $operateur['id'] }}">
                                            {{ $operateur['libelle'] }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-4">
                                <label for="montant">Affiliation</label>
                                <input type="text" class="form-control" name="affiliation" id="affiliationEdit" readonly>
                            </div>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-outline-secondary" type="button" data-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-primary">Enregistrer</button>
                    </div>
                </div>
            </div>
        </form>
    </div>



    <div class="modal fade" id="manageTransactionModalCash" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
        <form id="manageTransactionForm" method="POST" action="{{route('transactions.store')}}">
            @csrf
            <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-primary">
                        <h5 class="modal-title text-white">Nouvelle transaction</h5>
                        <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">×</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-row">
                            <div class="form-group col-4">
                                <label for="transactionDate">Date et heure</label>
                                <input type="datetime-local" value="{{ date('Y-m-d H:i:s') }}" class="form-control" name="date_transaction" id="transactionDate" required>
                            </div>
                            <div class="form-group col-8 d-flex align-items-end">
                                <div class="w-100">
                                    <label for="type">Client</label>
                                    <div class="input-group">
                                        <input type="text" name="client" id="client_cash" class="form-control" required readonly value="">
                                        <input type="hidden" name="code_client" id="code_client_cash" class="form-control" value="">
                                        <div class="input-group-append">
                                            <button type="button" class="btn btn-outline-primary" data-toggle="modal" data-target="#clientSelectionModal">Choisir</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group col-8">
                                <label for="type">Type transaction</label>
                                <select class="form-control text-uppercase" name="type_transaction" id="type" required>
                                    @foreach($typesCASH as $type)
                                        <option value="{{ $type['id'] }}">
                                            {{ $type['libelle'] }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-4">
                                <label for="montant">Montant</label>
                                <input type="text" class="form-control number-format" name="montant" id="montant" required>
                            </div>
                            <div class="form-group col-4">
                                <label for="agent">Agent recouvreur</label>
                                <select class="form-control" disabled name="agent" id="agent">
                                    <option value="">Bureau</option>
                                    @foreach($agents as $agent)
                                        <option value="{{ $agent->id }}">
                                            {{ $agent->personnel }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-4">
                                <label for="operateur">Opérateur</label>
                                <select class="form-control" name="operateur" id="operateur">
                                    @foreach($operateurs as $operateur)
                                        <option value="{{ $operateur['id'] }}">
                                            {{ $operateur['libelle'] }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-4">
                                <label for="montant">Affiliation</label>
                                <input type="text" class="form-control" name="affiliation" id="affiliation">
                            </div>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-outline-secondary" type="button" data-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-primary">Enregistrer</button>
                    </div>
                </div>
            </div>
        </form>
    </div>


    <div class="modal fade" id="manageTransactionModalCashEdit" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
        <form id="manageTransactionForm" method="POST" action="{{route('transactions.update')}}">
            @csrf
            <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-primary">
                        <h5 class="modal-title text-white">Modifier transaction</h5>
                        <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">×</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-row">
                            <input type="hidden" name="code_transaction" id="code_transactionEditCASH">
                            <div class="form-group col-4">
                                <label for="transactionDate">Date et heure</label>
                                <input type="datetime-local" readonly class="form-control" name="date_transaction" id="transactionDateEditCASH" required>
                            </div>
                            <div class="form-group col-8 d-flex align-items-end">
                                <div class="w-100">
                                    <label for="type">Client</label>
                                    <div class="input-group">
                                        <input type="text" name="client" id="clientEditCASH" class="form-control" readonly value="">
                                        <input type="hidden" name="code_client" id="code_clientEditCASH" class="form-control" value="">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group col-8">
                                <label for="type">Type transaction</label>
                                <select class="form-control text-uppercase" name="type_transaction" id="typeEditCASH" readonly required>
                                    @foreach($typesCASH as $type)
                                        <option value="{{ $type['id'] }}">
                                            {{ $type['libelle'] }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-4">
                                <label for="montant">Montant</label>
                                <input type="text" class="form-control number-format" name="montant" id="montantEditCASH" readonly required>
                            </div>
                            <div class="form-group col-4">
                                <label for="agent">Agent recouvreur</label>
                                <select class="form-control" name="agent" disabled id="agentEditCASH">
                                    <option value="">Bureau</option>
                                    @foreach($agents as $agent)
                                        <option value="{{ $agent->id }}">
                                            {{ $agent->personnel }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-4">
                                <label for="operateur">Opérateur</label>
                                <select class="form-control" name="operateur" id="operateurEditCASH" disabled>
                                    @foreach($operateurs as $operateur)
                                        <option value="{{ $operateur['id'] }}">
                                            {{ $operateur['libelle'] }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-4">
                                <label for="montant">Affiliation</label>
                                <input type="text" class="form-control" name="affiliation" id="affiliationEditCASH" readonly>
                            </div>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-outline-secondary" type="button" data-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-primary">Enregistrer</button>
                    </div>
                </div>
            </div>
        </form>
    </div>


    <div class="modal fade" id="clientSelectionModal" tabindex="-1" aria-labelledby="clientModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-primary">
                    <h5 class="modal-title text-white">Choisir le client</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped" id="dataTablePerso">
                                <thead class="bg-primary">
                                <tr class="text-white">
                                    <th>Identifiant</th>
                                    <th>Nom de l'entreprise</th>
                                    <th>Actions</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($clients as $client)
                                    <tr>
                                        <td>{{ $client->identifiant }}</td>
                                        <td>{{ $client->raison_sociale }}</td>
                                        <td><button type="button" class="btn btn-sm btn-primary select-client" data-name="{{ $client->raison_sociale }}" data-code="{{ $client->code }}">Sélectionner</button></td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>



@endsection

@section('js')
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            let today = new Date().toISOString().split('T')[0];
            document.getElementById("date_filter").value = today;

            const operatorMapping = {
                'moov': 'Moov',
                'orange': 'Orange',
                'mtn': 'MTN',
                'wave': 'Wave',
                'djamo': 'Djamo',
                'push': 'Push',
                'trmo': 'Tresor Monney'
            };

            function updateSoldes() {
                $.ajax({
                    url: "{{ route('transactions.soldes') }}",
                    type: "GET",
                    data: { date: $('#date_filter').val() }, // Prend la date du filtre
                    success: function(response) {
                        $('#cash_depart').text(response.cash_depart);
                        $('#cash_encours').text(response.cash_encours);
                        $('#cash_encours_autres').text(response.cash_encours);

                        $('#dette_depart').text(response.dette_depart);
                        $('#dette_encours').text(response.dette_encours);

                        $('#avoir_depart').text(response.avoir_depart);
                        $('#avoir_encours').text(response.avoir_encours);

                        $('#uv_djamo_depart').text(response.uv_djamo_depart);
                        $('#uv_djamo_encours').text(response.uv_djamo_encours);
                        $('#uv_djamo_encours_autres').text(response.uv_djamo_encours);

                        $('#uv_orange_depart').text(response.uv_orange_depart);
                        $('#uv_orange_encours').text(response.uv_orange_encours);
                        $('#uv_orange_encours_autres').text(response.uv_orange_encours);

                        $('#uv_push_depart').text(response.uv_push_depart);
                        $('#uv_push_encours').text(response.uv_push_encours);
                        $('#uv_push_encours_autres').text(response.uv_push_encours);

                        $('#uv_trmo_depart').text(response.uv_trmo_depart);
                        $('#uv_trmo_encours').text(response.uv_trmo_encours);
                        $('#uv_tresor_encours_autres').text(response.uv_trmo_encours);

                        $('#uv_wave_depart').text(response.uv_wave_depart);
                        $('#uv_wave_encours').text(response.uv_wave_encours);
                        $('#uv_wave_encours_autres').text(response.uv_wave_encours);

                        $('#total_depart').text(response.total_depart);
                        $('#total_encours').text(response.total_encours);

                        verifierSolde(response);
                    }
                });
            }

            // Fonction pour formater les nombres avec un séparateur de millier
            function formatNumber(number) {
                // Arrondir le nombre à l'entier le plus proche
                return Math.round(number).toLocaleString('fr-FR');
            }

            // Fonction pour formater les nombres avec un séparateur de millier


            function formatDateForDisplay(dateTime) {
                const d = new Date(dateTime);
                const day = String(d.getDate()).padStart(2, '0');
                const month = String(d.getMonth() + 1).padStart(2, '0'); // Les mois commencent à partir de 0
                const year = d.getFullYear();
                const hours = String(d.getHours()).padStart(2, '0');
                const minutes = String(d.getMinutes()).padStart(2, '0');
                const seconds = String(d.getSeconds()).padStart(2, '0');

                return `${day}-${month}-${year} ${hours}:${minutes}:${seconds}`;
            }

            let table = $('#transactions_table').DataTable({
                processing: true,
                serverSide: true,
                deferRender: true,
                //cache: true,
                ajax: {
                    url: "{{ route('transactions.data') }}",
                    data: function(d) {
                        d.date = $('#date_filter').val();
                        d.type_transaction = $('#filter_type').val();
                        d.operateur = $('#filter_operateur').val();
                        d.agent = $('#filter_agent').val();
                    },
                    dataSrc: function(json) {
                        // Mise à jour du total avec formatage des milliers
                        $('#total_amount').html(formatNumber(json.total));

                        // Retourner les données à afficher dans DataTables
                        return json.data.map(function(item) {
                            // Formater les montants avant de les renvoyer à DataTables
                            item.montant = formatNumber(item.montant);
                            item.date_transaction = formatDateForDisplay(item.date_transaction);

                            // Mapping des types de transactions
                            const transactionMap = {
                                'AU': 'Achat UV',
                                'RU': 'Retour UV',
                                'EC': 'Encaissement Achat UV',
                                'DC': 'Decaissement Retour UV',
                                'DP': 'Depot',
                                'RE': 'Retrait'
                            };

                            const operateurMap = {
                                'orange': 'Orange Money',
                                'wave': 'Wave',
                                'djamo': 'Djamo',
                                'push': 'Push',
                                'trmo': 'Tresor Money',
                            };

                            item.transaction = transactionMap[item.transaction] || item.transaction;
                            item.operateur = operateurMap[item.operateur] || item.operateur;

                            return item;
                        });
                    }
                },
                lengthMenu: [10],
                pageLength: 10,
                searching: true,
                paging: true,
                info: false,
                ordering:true,
                order: [[0, 'desc']],
                dom: '<"top"f>rt<"bottom"p><"clear">',
                columns: [
                    { data: 'date_transaction', name: 'date_transaction', searchable: false, orderable: true },
                    { data: 'client', name: 'client.raison_sociale', searchable: false, orderable: true },
                    { data: 'transaction', name: 'transaction', searchable: false, orderable: true },
                    { data: 'montant', name: 'montant', searchable: false, orderable: true },
                    { data: 'operateur', name: 'operateur', searchable: false, orderable: true },
                    { data: 'affiliation', name: 'affiliation', searchable: false, orderable: true },
                    { data: 'agent', name: 'agent', searchable: false, orderable: true },
                    { data: 'action', name: 'action', orderable: false, searchable: false }
                ],
                createdRow: function(row, data) {
                    // Appliquer des couleurs aux transactions
                    const transactionColors = {
                        'Achat UV': 'bg-success text-white font-weight-bold',
                        'Retour UV': 'bg-warning text-dark font-weight-bold',
                        'Encaissement Achat UV': 'bg-primary text-white font-weight-bold',
                        'Decaissement Retour UV': 'bg-danger text-white font-weight-bold',
                        'Depot': 'bg-info text-white font-weight-bold',
                        'Retrait': 'bg-secondary text-white font-weight-bold'
                    };

                    const operateurColors = {
                        'Orange Money': 'bg-orange text-white text-uppercase font-weight-bold',
                        'Wave': 'bg-blue text-white text-uppercase font-weight-bold',
                        'Djamo': 'bg-dark text-white text-uppercase font-weight-bold',
                        'Push': 'bg-green text-white text-uppercase font-weight-bold',
                        'Tresor Money': 'bg-purple text-white text-uppercase font-weight-bold'
                    };


                    if (transactionColors[data.transaction]) {
                        $('td', row).eq(2).addClass(transactionColors[data.transaction]);
                    }

                    if (operateurColors[data.operateur]) {
                        $('td', row).eq(4).addClass(operateurColors[data.operateur]);
                    }
                },
                language: {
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



            updateSoldes();

            // Filtrer lorsque l'utilisateur clique sur "Filtrer"
            $('#filter_btn').on('click', function() {
                table.ajax.reload();
                updateSoldes();
            });


            $('#filter_type, #filter_operateur,#filter_agent').change(function() {
                table.ajax.reload();
            });



            $('#dataTablePerso').DataTable({
                "ordering": false,
                "lengthMenu": [5], // Définit la pagination à 10 éléments par page, mais supprime le menu déroulant
                "pageLength": 5,   // Nombre d'éléments par page
                "searching": true,  // Activer la recherche
                "paging": true,     // Afficher la pagination
                "info": false,      // Masquer l'info de pagination (par exemple "1 à 10 sur 100")
                "dom": '<"top"f>rt<"bottom"p><"clear">',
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


            function formatNumberWithSpaces(number) {
                return number.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ' ');
            }

            // Supprimer les espaces pour récupérer la vraie valeur
            function unformatNumber(number) {
                return parseFloat(number.replace(/\s+/g, '')) || 0;
            }

            $('.number-format').on('input', function () {
                const unformattedValue = $(this).val().replace(/\s+/g, '');
                $(this).val(formatNumberWithSpaces(unformattedValue));
            });


            $(document).on("click", ".select-client", function() {
                let clientName = $(this).data("name");
                let clientCode = $(this).data("code");

                $("#client").val(clientName);
                $("#code_client").val(clientCode);
                $("#client_cash").val(clientName);
                $("#code_client_cash").val(clientCode);

                // Fermer la modale après la sélection
                $("#clientSelectionModal").modal("hide");
            });


            $(document).on("click", ".recu-btn", function() {
                let code_transaction = $(this).data("code");
                let baseUrl = "{{ route('transactions.recu', ':code') }}";
                let url = baseUrl.replace(':code', code_transaction);
                window.open(url, '_blank');
            });

            $(document).on("click", ".delete-btn", function() {
                let code_transaction = $(this).data("code");
                $("#code_transaction").val(code_transaction);
                $("#deleteModal").modal("show");
            });


            $(document).on("click", ".edit-btn", function() {
                let code_transaction = $(this).data("code");
                let transaction = $(this).data("type");
                let baseUrl = "{{ route('transactions.code', ':code') }}";
                let url = baseUrl.replace(':code', code_transaction);
                $.ajax({
                    url: url, // Route pour récupérer la transaction
                    type: 'GET',
                    success: function(data) {

                        if(transaction === 'AU' || transaction === 'RU'){
                            $('#code_transactionEdit').val(code_transaction);
                            $('#transactionDateEdit').val(data.date_transaction);
                            $('#clientEdit').val(data.raison_sociale);
                            $('#code_clientEdit').val(data.code_client);
                            $('#typeEdit').val(data.type_transaction);
                            $('#montantEdit').val(data.montant);
                            $('#agentEdit').val(data.id_agent);
                            $('#operateurEdit').val(data.operateur);
                            $('#affiliationEdit').val(data.affiliation);
                            $("#manageTransactionModalUVEdit").modal("show");
                        }else{
                            $('#code_transactionEditCASH').val(code_transaction);
                            $('#transactionDateEditCASH').val(data.date_transaction);
                            $('#clientEditCASH').val(data.raison_sociale);
                            $('#code_clientEditCASH').val(data.code_client);
                            $('#typeEditCASH').val(data.type_transaction);
                            $('#montantEditCASH').val(data.montant);
                            $('#agentEditCASH').val(data.id_agent);
                            $('#operateurEditCASH').val(data.operateur);
                            $('#affiliationEditCASH').val(data.affiliation);
                            $("#manageTransactionModalCashEdit").modal("show");
                        }
                    }
                });
            });


            function verifierSolde(response) {
                let seuil = 5000000; // 5 millions
                let elementsCritiques = [];


                response.cash_encours = parseFloat(response.cash_encours.replace(/\s+/g, ''));
                response.uv_djamo_encours = parseFloat(response.uv_djamo_encours.replace(/\s+/g, ''));
                response.uv_orange_encours = parseFloat(response.uv_orange_encours.replace(/\s+/g, ''));
                response.uv_push_encours = parseFloat(response.uv_push_encours.replace(/\s+/g, ''));
                response.uv_trmo_encours = parseFloat(response.uv_trmo_encours.replace(/\s+/g, ''));
                response.uv_wave_encours = parseFloat(response.uv_wave_encours.replace(/\s+/g, ''));




                if (response.cash_encours < seuil) elementsCritiques.push("CASH");
                if (response.uv_djamo_encours < seuil) elementsCritiques.push("UV DJAMO");
                if (response.uv_orange_encours < seuil) elementsCritiques.push("UV ORANGE");
                if (response.uv_push_encours < seuil) elementsCritiques.push("UV PUSH");
                if (response.uv_trmo_encours < seuil) elementsCritiques.push("UV TRESOR");
                if (response.uv_wave_encours < seuil) elementsCritiques.push("UV WAVE");

                let alerteDiv = $('#alerte-solde');
                let elementsRechargerSpan = $('#elements-a-recharger');

                if (elementsCritiques.length > 0) {
                    elementsRechargerSpan.text(elementsCritiques.join(", "));
                    alerteDiv.show();
                } else {
                    alerteDiv.hide();
                }
            }



        });










    </script>
@endsection
