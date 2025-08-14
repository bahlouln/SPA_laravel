<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('import/img/apple-icon.png') }}">
    <link rel="icon" type="image/png" href="{{ asset('import/img/favicon.png') }}">
    <title>Ajouter Service</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('import/css/material-dashboard.css') }}" rel="stylesheet" />
</head>
<body class="g-sidenav-show bg-gray-200">

    <aside class="sidenav navbar navbar-vertical navbar-expand-xs border-0 border-radius-xl my-3 fixed-start ms-3 bg-gradient-dark" id="sidenav-main">
        <div class="sidenav-header">
            <a class="navbar-brand m-0" href="https://demos.creative-tim.com/material-dashboard/pages/dashboard" target="_blank">
                <img src="{{ asset('import/img/logo-ct.png') }}" class="navbar-brand-img h-100" alt="main_logo">
                <span class="ms-1 font-weight-bold text-white">SPA Marhaba Palace</span>
            </a>
        </div>
        <hr class="horizontal light mt-0 mb-2">
        <div class="collapse navbar-collapse w-auto" id="sidenav-collapse-main">
            <ul class="navbar-nav">
                <!-- Add your nav items here -->
            </ul>
        </div>
    </aside>

    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">
        @include('partager.header')

        <div class="container-fluid py-4">
            <div class="row">
                <div class="col-12">
                  <div class="card my-4">
                    <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                      <div class="bg-gradient-primary shadow-primary border-radius-lg pt-4 pb-3">
                        <h6 class="text-white text-capitalize ps-3">Ajouter une nouvelle catégorie de service</h6>
                      </div>
                    </div>
                    <div class="card-body px-0 pb-2">
                      <div class="px-3">
                    <!-- Affichage des messages de succès ou d'erreur -->
                    @if (session('success'))
                        <p style="color:green;">{{ session('success') }}</p>
                    @elseif (session('fail'))
                        <p style="color:red;">{{ session('fail') }}</p>
                    @endif

                    <!-- Formulaire pour ajouter un service -->
                    <form action="{{ route('services.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="nomS" class="form-label"  >Nom du service :</label>
                            <input type="text" id="nomS" name="nomS" class="form-control border border-secondary ps-2"required>
                        </div>

                        <div class="mb-3">
                            <label for="idCatServ" class="form-label " >Catégorie :</label>
                            <select id="idCatServ" name="idCatServ" class="form-select border border-secondary ps-2"required>
                                <option value="" >Choisissez une catégorie</option>
                                @foreach ($categories as $categorie)
                                    <option value="{{ $categorie->idCatServ }}">{{ $categorie->nomCat }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="prix" class="form-label " >Prix :</label>
                            <input type="number" id="prix" name="prix" class="form-control border border-secondary ps-2" step="0.01" required>
                        </div>

                        <div class="mb-3">
                            <label for="color" class="form-control ">Couleur</label>
                            <input type="color" name="color" id="color" class="form-control border border-secondary ps-2" value="#ff0000" required>
                        </div>

                        <div class="mb-3">
                            <label for="heure" class="form-control ">Heures</label>
                            <input type="number" name="heure" id="heure" class="form-control border border-secondary ps-2"min="0" required>
                        </div>

                        <div class="mb-3">
                            <label for="minutes" class="form-label">Minutes</label>
                            <input type="number" name="minutes" id="minutes" class="form-control border border-secondary ps-2" min="0" max="59" required>
                        </div>

                        <!-- Affichage des erreurs de validation -->
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <button type="submit" class="btn btn-primary">Ajouter le service</button>
                    </form>

                    <a href="{{ route('services.index') }}" class="btn btn-secondary mt-3">Retour à la liste des services</a>
                </div>
                    </div>
                  </div>
            </div>
        </div>
        @include('partager.footer')
    </main>

    <script src="{{ asset('import/js/core/popper.min.js') }}"></script>
    <script src="{{ asset('import/js/core/bootstrap.min.js') }}"></script>
    <script src="{{ asset('import/js/material-dashboard.min.js') }}"></script>
</body>
</html>
