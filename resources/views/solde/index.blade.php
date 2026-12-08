@extends('layout')
@section('content')
    <div class="dx-page-head">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item active" aria-current="page">Gestion des soldes</li>
                </ol>
            </nav>
            <div class="dx-page-sub">Solde de départ et solde en cours de chaque journée.</div>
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
        .card-body .text-lg { font-size: 14px; } /* Texte plus petit */
        .card-body .h5 { font-size: 14px; } /* Taille ajustée pour une meilleure lisibilité */
    </style>

    @if(!isset($soldeJour))
        <div class="dx-empty mb-4">
            <div class="dx-empty-icon dx-empty-warn"><i class="fas fa-exclamation"></i></div>
            <h3>Le solde du jour n'est pas encore renseigné</h3>
            <p>Saisissez le solde de départ pour pouvoir enregistrer les transactions de la journée.</p>
            @if(!$transactionsExist)
                <button class="btn btn-primary" data-toggle="modal" data-target="#manageSoldeModal">
                    <i class="fas fa-plus"></i> Ajouter le solde du jour
                </button>
            @endif
        </div>
    @endif

    <div class="card mb-4">
        <div class="card-header bg-primary d-flex justify-content-between align-items-center flex-wrap" style="gap:.5rem">
            <span class="m-0 font-weight-bold text-white">Historique des soldes</span>
            <span class="dx-legend">
                <span><i class="dx-dot"></i> Départ</span>
                <span><i class="dx-dot dx-dot-encours"></i> En cours</span>
                <span><i class="dx-dot dx-dot-closed"></i> Journée clôturée</span>
            </span>
        </div>
        <div class="card-body">
    <div class="table-responsive">
        <table class="table table-bordered dx-solde-hist" id="dataTable">
            <thead class="bg-primary">
            <tr class="text-white text-center">
                <th rowspan="2">Date</th>
                <th rowspan="2">Cash</th>
                <th colspan="5">UV</th>
                <th rowspan="2">Dette</th>
                <th rowspan="2">Avoir</th>
                <th rowspan="2">Total</th>
                <th rowspan="2">Action</th>
            </tr>
            <tr class="text-white text-center">
                <th>Orange</th>
                <th>Wave</th>
                <th>Djamo</th>
                <th>Push</th>
                <th>Trésor Monney</th>
            </tr>
            </thead>
            <tbody>
            @php
                $total_depart = 0;
                $total_encours = 0;
            @endphp
            @foreach($soldes as $solde)
                @php
                    $depart = $solde['depart'];
                    $encours = $solde['encours'];
                    $total_depart = $depart->cash
                    + $depart->uv_orange
                    + $depart->uv_wave
                    + $depart->uv_djamo
                    + $depart->uv_push
                    + $depart->uv_trmo
                    + $depart->dette
                    - $depart->avoir ;

                           // Initialisation du total encours
        $total_encours = $encours['cash_encours'] + $depart->cash
        + $encours['dette_encours']
        - ($encours['avoir_encours'] );

        // Ajout des valeurs UV pour chaque opérateur
        foreach ($operateurs as $operateur) {
            $total_encours += $encours['uv_encours'][$operateur['id']] + $depart->{'uv_'.$operateur['id']};
        }



                @endphp
                <tr>
                    <td rowspan="2" class="{{$solde['cloturer'] == 1 ? 'bg-success text-white font-weight-bold' : ''}}" style="align-content: center">{{ date('d-m-Y', strtotime($solde['date_solde'])) }}</td>
                    <td>{{formatNumber($depart->cash)}}</td>
                    @foreach($operateurs as $operateur)
                        <td>{{formatNumber($depart->{'uv_'.$operateur['id']})}}</td>
                    @endforeach
                    <td>{{formatNumber($depart->dette)}}</td>
                    <td>{{formatNumber($depart->avoir)}}</td>
                    <td>{{formatNumber($total_depart)}}</td>

                    <td rowspan="2" style="align-content: center">

                        <div class="dx-actions">
                        @if(!TransactionsExists($solde['date_solde']))
                            <button class="btn btn-outline-primary btn-sm editSolde" data-id="{{ $solde['id_solde'] }}"
                                    data-date="{{ $solde['date_solde'] }}" data-cash="{{ $depart->cash }}"
                                    @foreach($operateurs as $operateur)
                                        data-uv_{{ $operateur['id'] }}="{{ $depart->{'uv_'.$operateur['id']} }}"
                                    @endforeach
                                    data-dette="{{ $depart->dette }}" data-avoir="{{ $depart->avoir }}">
                                <i class="fas fa-pen"></i> Modifier
                            </button>
                            <button class="btn btn-primary btn-sm CloturerSolde" data-id="{{$solde['date_solde'] }}"><i class="fas fa-lock"></i> Clôturer</button>
                            <button class="btn btn-outline-danger btn-sm deleteSolde" data-id="{{$solde['date_solde'] }}"><i class="fas fa-trash-alt"></i> Supprimer</button>
                        @else
                            @if($solde['cloturer'] == 1)
                                <button class="btn btn-outline-danger btn-sm deleteSolde" data-id="{{$solde['date_solde'] }}"><i class="fas fa-trash-alt"></i> Supprimer</button>
                            @else
                                <button class="btn btn-primary btn-sm CloturerSolde" data-id="{{$solde['date_solde'] }}"><i class="fas fa-lock"></i> Clôturer</button>
                            @endif

                        @endif
                        </div>

                    </td>
                </tr>

                <tr class="dx-row-encours">
                    <td>{{formatNumber($encours['cash_encours'] + $depart->cash)}}</td>
                    @foreach($operateurs as $operateur)
                        <td>{{formatNumber( $encours['uv_encours'][$operateur['id']] + $depart->{'uv_'.$operateur['id']} )}}</td>
                    @endforeach
                    <td>{{formatNumber($encours['dette_encours']  )}}</td>
                    <td>{{formatNumber($encours['avoir_encours'] )}}</td>
                    <td>{{formatNumber($total_encours)}}</td>
                </tr>

            @endforeach

            </tbody>
        </table>
    </div>
        </div>
    </div>



    <div class="modal fade" id="clotureModal" tabindex="-1" aria-labelledby="clotureModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-primary">
                    <h5 class="modal-title text-white text-uppercase font-weight-bold" id="clotureModalLabel">Confirmation de Clôture</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Fermer">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    Êtes-vous sûr de vouloir clôturer la journée ? <strong>Cette action est irréversible.</strong>
                </div>
                <form action="{{route('soldes.cloturer')}}" method="post">
                    @csrf
                    <div class="modal-footer">
                        <input type="hidden" name="soldeId" id="soldeIdClo">
                        <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-success" >
                            <i class="fas fa-check"></i> Confirmer
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>








    <!-- Modal de confirmation de suppression -->
    <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <form action="{{route('soldes.delete')}}" method="post">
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
                        <input type="hidden" name="soldeId" id="soldeIdDel">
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


    <div class="modal fade" id="manageSoldeModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <form id="manageSoldeForm" method="POST" action="{{ route('soldes.store') }}">
            @csrf
            <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-primary">
                        <h5 class="modal-title text-white" id="exampleModalLabel">Ajouter ou Modifier un Solde</h5>
                        <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">×</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-row">
                            <input type="hidden" name="soldeId" id="soldeId">
                            <div class="form-group col-3">
                                <label for="soldeDate">Date</label>
                                <input type="date" value="{{ date('Y-m-d') }}" class="form-control" name="date_solde" id="soldeDate" required>
                            </div>
                            <div class="form-group col-3">
                                <label for="cash">Cash</label>
                                <input type="text" class="form-control number-format" name="cash" id="cash" required>
                            </div>
                            @foreach($operateurs as $operateur)
                                <div class="form-group col-3">
                                    <label for="uv">UV {{ $operateur['libelle'] }}</label>
                                    <input type="text" class="form-control number-format" name="uv_{{ $operateur['id'] }}" id="uv_{{ $operateur['id'] }}" required>
                                </div>
                            @endforeach
                            <div class="form-group col-3">
                                <label for="dette">Dette</label>
                                <input type="text" readonly class="form-control number-format" name="dette" id="dette" required>
                            </div>
                            <div class="form-group col-3">
                                <label for="avoir">Avoir</label>
                                <input type="text" readonly class="form-control number-format" name="avoir" id="avoir">
                            </div>
                            <div class="form-group col-3">
                                <label for="total">Total</label>
                                <input type="text" class="form-control font-weight-bold text-danger" name="total" id="total" readonly>
                            </div>
                        </div>
                        <div id="errorFeedback" class="text-danger" style="display: none;">
                            Une transaction ou un solde existe déjà pour cette date.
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
@endsection

@section('js')
    <script>
        $(document).ready(function () {



            // Fonction pour ajouter des séparateurs de milliers
            function formatNumberWithSpaces(number) {
                return number.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ' ');
            }

            // Supprimer les espaces pour récupérer la vraie valeur
            function unformatNumber(number) {
                return parseFloat(number.replace(/\s+/g, '')) || 0;
            }

            // Recalcul du total en soustrayant la dette
            function recalculateTotal() {
                let total = 0;
                $('.number-format').each(function () {
                    let fieldId = $(this).attr('id');
                    let value = unformatNumber($(this).val());
                    if (fieldId === 'avoir') {
                        total -= value; // Soustraction de "avoir"
                    } else {
                        total += value;
                    }
                });
                $('#total').val(formatNumberWithSpaces(total.toFixed(0)));
            }

            // Ajout du formatage en temps réel sur les champs numériques
            $('.number-format').on('input', function () {
                let unformattedValue = $(this).val().replace(/\s+/g, '');
                $(this).val(formatNumberWithSpaces(unformattedValue));
                recalculateTotal();
            });

            // Préparer les champs pour le backend lors de l'envoi
            $('#manageSoldeForm').on('submit', function () {
                $('.number-format').each(function () {
                    let unformattedValue = unformatNumber($(this).val());
                    $(this).val(unformattedValue);
                });
            });

            // Gestion du bouton "Modifier"
            $('body').on('click', '.editSolde', function () {
                $('#soldeId').val($(this).data('id'));
                $('#soldeDate').val($(this).data('date'));
                $('#cash').val(formatNumberWithSpaces($(this).data('cash')));

                @foreach($operateurs as $operateur)
                $('#uv_{{ $operateur['id'] }}').val(formatNumberWithSpaces($(this).data('uv_{{ $operateur['id'] }}')));
                @endforeach

                $('#dette').val(formatNumberWithSpaces($(this).data('dette')));
                $('#avoir').val(formatNumberWithSpaces($(this).data('avoir')));
                recalculateTotal();

                $('#manageSoldeModal').modal('show');
            });


            $('.deleteSolde').click(function() {
                // Récupérer l'ID de l'élément à supprimer
                $('#soldeIdDel').val($(this).data('id'));
                $('#deleteModal').modal('show');
            });


            $('.CloturerSolde').click(function() {
                // Récupérer l'ID de l'élément à supprimer
                $('#soldeIdClo').val($(this).data('id'));
                $('#clotureModal').modal('show');
            });


            // Initialisation de DataTable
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
    </script>
@endsection
