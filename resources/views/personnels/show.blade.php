<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Détails du Personnel - SPA Marhaba Palace</title>
    <link href="{{ asset('import/css/nucleo-icons.css') }}" rel="stylesheet" />
    <link href="{{ asset('import/css/nucleo-svg.css') }}" rel="stylesheet" />
    <link id="pagestyle" href="{{ asset('import/css/material-dashboard.css') }}" rel="stylesheet" />
</head>

<body class="g-sidenav-show bg-gray-200">
    <aside class="sidenav navbar navbar-vertical navbar-expand-xs border-0 border-radius-xl my-3 fixed-start ms-3 bg-gradient-dark" id="sidenav-main">
        @include('partager.header')
    </aside>

    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">
        <div class="container-fluid py-4">
            <h6 class="mb-4">Détails du Personnel : {{ $personnel->nom }} {{ $personnel->prenom }}</h6>
            <div class="card">
                <div class="card-body">
                    <h5>Informations</h5>
                    <p><strong>Nom :</strong> {{ $personnel->nom }}</p>
                    <p><strong>Prénom :</strong> {{ $personnel->prenom }}</p>
                    <p><strong>Service :</strong> {{ $personnel->service->nomS ?? 'Non assigné' }}</p>
*                    <p><strong>Email :</strong> {{ $personnel->email }}</p>
                    <p><strong>Téléphone :</strong> {{ $personnel->telephone }}</p>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('personnels.edit', $personnel->id_personnel) }}" class="btn btn-warning">Modifier</a>
                        <form action="{{ route('personnels.destroy', $personnel->id_personnel) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce personnel ?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Supprimer</button>
                        </form>
                        <a href="{{ route('personnels.index') }}" class="btn btn-secondary">Retour à la liste</a>
                    </div>
                </div>
            </div>
        </div>
        @include('partager.footer')
    </main>
</body>

</html>
