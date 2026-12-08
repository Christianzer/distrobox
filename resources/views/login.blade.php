<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connexion · Distribox</title>
    <link rel="icon" type="image/png" href="{{asset('front/logoEmaster.png')}}"/>
    <link href="{{asset('front/vendor/fontawesome-free/css/all.min.css')}}" rel="stylesheet" type="text/css">
    <link href="{{asset('front/css/sb-admin-2.css')}}" rel="stylesheet">
    <link href="{{asset('front/css/premium.css')}}" rel="stylesheet">
    <style>
        body { min-height: 100vh; background: var(--dx-bg); }
        .lx { display: flex; min-height: 100vh; }
        .lx-aside {
            flex: 1 1 50%; display: none; position: relative; overflow: hidden; color: #fff;
            background: radial-gradient(120% 80% at 0% 0%, #12407a 0%, var(--dx-sidebar) 55%, #061326 100%);
            padding: 3rem 3.5rem; flex-direction: column; justify-content: space-between;
        }
        .lx-aside::after {
            content: ""; position: absolute; right: -120px; bottom: -120px; width: 420px; height: 420px;
            border-radius: 50%; border: 1px solid rgba(255,255,255,.08);
            box-shadow: 0 0 0 60px rgba(255,255,255,.025), 0 0 0 120px rgba(255,255,255,.02);
        }
        .lx-aside h1 { color: #fff; font-size: 2.1rem; font-weight: 700; line-height: 1.2; max-width: 440px; letter-spacing: -.02em; }
        .lx-aside p { color: rgba(255,255,255,.68); max-width: 420px; font-size: .95rem; }
        .lx-feat { list-style: none; padding: 0; margin: 1.75rem 0 0; }
        .lx-feat li { display: flex; align-items: center; gap: .75rem; color: rgba(255,255,255,.85); font-size: .9rem; margin-bottom: .8rem; }
        .lx-feat i { width: 32px; height: 32px; border-radius: 8px; background: rgba(255,255,255,.1); display: inline-flex; align-items: center; justify-content: center; color: #8ec2ff; font-size: .85rem; }
        .lx-main { flex: 1 1 50%; display: flex; align-items: center; justify-content: center; padding: 2rem 1.25rem; }
        .lx-card { width: 100%; max-width: 400px; }
        .lx-logo { width: 72px; height: 72px; border-radius: 16px; box-shadow: var(--dx-shadow); background: #fff; padding: 4px; }
        .lx-card h2 { font-size: 1.55rem; font-weight: 700; margin: 1.5rem 0 .35rem; letter-spacing: -.02em; }
        .lx-card .lead { color: var(--dx-muted); font-size: .92rem; font-weight: 400; margin-bottom: 1.75rem; }
        .lx-field { position: relative; }
        .lx-field > i { position: absolute; left: .9rem; top: 50%; transform: translateY(-50%); color: var(--dx-muted); font-size: .85rem; pointer-events: none; }
        .lx-field .form-control { height: 46px; padding-left: 2.5rem; font-size: .92rem; }
        .lx-eye { position: absolute; right: .4rem; top: 50%; transform: translateY(-50%); border: 0; background: transparent; color: var(--dx-muted); width: 36px; height: 36px; border-radius: 8px; }
        .lx-eye:hover { background: #f1f4f9; color: var(--dx-text); }
        .lx-submit { height: 46px; font-size: .92rem; width: 100%; }
        .lx-foot { margin-top: 2rem; font-size: .75rem; color: var(--dx-muted); }
        @media (min-width: 992px) { .lx-aside { display: flex; } }
    </style>
</head>
<body>

<div class="lx">
    <aside class="lx-aside">
        <div class="d-flex align-items-center" style="gap:.7rem">
            <span class="dx-brand-logo"><img src="{{ asset('front/logoEmaster.png') }}" alt=""></span>
            <span class="dx-brand-text"><strong>DISTRIBOX</strong><span>Entreprise de distribution</span></span>
        </div>
        <div style="position:relative;z-index:1">
            <h1>Pilotez votre distribution en toute sérénité.</h1>
            <p>Stock, ventes, caisse et recouvrement réunis dans un seul espace de travail.</p>
            <ul class="lx-feat">
                <li><i class="fas fa-box"></i> Suivi du stock par entrepôt</li>
                <li><i class="fas fa-coins"></i> Tenue de caisse quotidienne</li>
                <li><i class="fas fa-hand-holding-usd"></i> Recouvrement et soldes clients</li>
            </ul>
        </div>
        <small style="color:rgba(255,255,255,.4)">© {{ date('Y') }} Distribox Entreprise · Abidjan</small>
    </aside>

    <main class="lx-main">
        <div class="lx-card">
            <img class="lx-logo" src="{{ asset('front/logoEmaster.png') }}" alt="Distribox">
            <h2>Connexion</h2>
            <p class="lead">Entrez vos identifiants pour accéder à la plateforme.</p>

            <form action="{{route('connecter')}}" method="post" id="loginForm" novalidate>
                @csrf
                @if(Session::has('success'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ Session::get('success') }}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Fermer">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif

                <div class="form-group">
                    <label for="username">Nom d'utilisateur</label>
                    <div class="lx-field">
                        <i class="fas fa-user"></i>
                        <input class="form-control" type="text" name="username" id="username"
                               autocomplete="username" autofocus required placeholder="Votre identifiant">
                    </div>
                    <div class="invalid-feedback d-block" id="usernameError" style="display:none !important">Entrez votre nom d'utilisateur.</div>
                </div>

                <div class="form-group">
                    <label for="password">Mot de passe</label>
                    <div class="lx-field">
                        <i class="fas fa-lock"></i>
                        <input class="form-control" type="password" name="password" id="password"
                               autocomplete="current-password" required placeholder="••••••••" style="padding-right:2.75rem">
                        <button type="button" class="lx-eye" id="togglePass" aria-label="Afficher le mot de passe" tabindex="-1">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    <div class="invalid-feedback d-block" id="passwordError" style="display:none !important">Entrez votre mot de passe.</div>
                </div>

                <button class="btn btn-primary lx-submit mt-2" type="submit" id="loginBtn">
                    Se connecter <i class="fas fa-arrow-right"></i>
                </button>
            </form>

            <p class="lx-foot">Problème de connexion ? Contactez votre administrateur.</p>
        </div>
    </main>
</div>

<script src="{{asset('front/vendor/jquery/jquery.min.js')}}"></script>
<script src="{{asset('front/vendor/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
<script>
    (function () {
        var pass = document.getElementById('password');
        document.getElementById('togglePass').addEventListener('click', function () {
            var show = pass.type === 'password';
            pass.type = show ? 'text' : 'password';
            this.innerHTML = show ? '<i class="fas fa-eye-slash"></i>' : '<i class="fas fa-eye"></i>';
            pass.focus();
        });

        document.getElementById('loginForm').addEventListener('submit', function (e) {
            var ok = true;
            [['username', 'usernameError'], ['password', 'passwordError']].forEach(function (p) {
                var input = document.getElementById(p[0]);
                var err = document.getElementById(p[1]);
                var empty = !input.value.trim();
                input.classList.toggle('is-invalid', empty);
                err.style.setProperty('display', empty ? 'block' : 'none', 'important');
                if (empty && ok) { input.focus(); ok = false; }
            });
            if (!ok) { e.preventDefault(); return; }
            var btn = document.getElementById('loginBtn');
            setTimeout(function () {
                btn.disabled = true;
                btn.innerHTML = '<span class="dx-spin"></span> Connexion…';
            }, 0);
        });
    })();
</script>
</body>
</html>
