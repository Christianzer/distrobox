@extends('layout')
@section('content')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item text-primary font-weight-bold text-uppercase active" aria-current="page">Mot de passe</li>
        </ol>
    </nav>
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
    <div class="card mb-4" style="max-width: 520px">
        <div class="card-header bg-primary">
            <span class="m-0 font-weight-bold text-white">Nouveau mot de passe</span>
        </div>
        <div class="card-body">
            <form action="{{route('admin_modifier')}}" class="forms-sample" method="POST">
                @csrf
                <input type="hidden" name="id_users" value="{{ucfirst(Auth()->user()->id)}}">
                <div class="form-group">
                    <label for="newPassword">Mot de passe</label>
                    <div class="input-group">
                        <input type="password" class="form-control" required autocomplete="new-password" name="password" id="newPassword" placeholder="Saisissez le nouveau mot de passe">
                        <div class="input-group-append">
                            <button type="button" class="btn btn-outline-secondary" aria-label="Afficher le mot de passe"
                                    onclick="var i=document.getElementById('newPassword');i.type=i.type==='password'?'text':'password';this.firstElementChild.className=i.type==='password'?'fas fa-eye':'fas fa-eye-slash';">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                    <small class="form-text text-muted">Vous serez identifié avec ce mot de passe à la prochaine connexion.</small>
                </div>
                <div align="right">
                    <a href="{{route('dashboard')}}" class="btn btn-outline-secondary">Retour</a>
                    <button class="btn btn-primary" type="submit"><i class="fas fa-check"></i> Modifier</button>
                </div>

            </form>

        </div>
    </div>

@endsection
