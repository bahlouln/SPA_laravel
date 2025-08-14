<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('import/img/apple-icon.png') }}">
  <link rel="icon" type="image/png" href="{{ asset('import/img/favicon.png') }}">
  <title>Ajouter Catégorie de Service</title>
  <link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700,900|Roboto+Slab:400,700" />
  <link href="{{ asset('import/css/nucleo-icons.css') }}" rel="stylesheet" />
  <link href="{{ asset('import/css/nucleo-svg.css') }}" rel="stylesheet" />
  <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Round" rel="stylesheet">
  <link id="pagestyle" href="{{ asset('import/css/material-dashboard.css') }}" rel="stylesheet" />
</head>

<body class="g-sidenav-show bg-gray-200">

  <aside class="sidenav navbar navbar-vertical navbar-expand-xs border-0 border-radius-xl my-3 fixed-start ms-3 bg-gradient-dark" id="sidenav-main">
    <div class="sidenav-header">
      <i class="fas fa-times p-3 cursor-pointer text-white opacity-5 position-absolute end-0 top-0 d-none d-xl-none" aria-hidden="true" id="iconSidenav"></i>
      <a class="navbar-brand m-0" href="#">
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
                    <div class="alert alert-success">{{ session('success') }}</div>
                @elseif (session('fail'))
                    <div class="alert alert-danger">{{ session('fail') }}</div>
                @endif

                <!-- Formulaire pour ajouter une catégorie de service -->
                <form action="{{ route('categorieService.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="nomCat" class="form-label  fs-5">Nom de la catégorie :</label>
                        <input type="text" class="form-control border border-secondary ps-2" id="nomCat" name="nomCat" required placeholder="Nom" >
                    </div>

                    <!-- Affichage des erreurs de validation -->
                    @if ($errors->has('nomCat'))
                        <div class="alert alert-danger">{{ $errors->first('nomCat') }}</div>
                    @endif

                    <button type="submit" class="btn btn-primary">Ajouter</button>
                </form>

                <a href="{{ route('categorieService.index') }}" class="btn btn-secondary mt-3">Retour à la liste des catégories</a>
              </div>
            </div>
          </div>
        </div>
      </div>
      @include('partager.footer')
    </div>
  </main>

  <!-- Core JS Files -->
  <script src="{{ asset('import/js/core/popper.min.js') }}"></script>
  <script src="{{ asset('import/js/core/bootstrap.min.js') }}"></script>
  <script src="{{ asset('import/js/plugins/perfect-scrollbar.min.js') }}"></script>
  <script src="{{ asset('import/js/plugins/smooth-scrollbar.min.js') }}"></script>
  <script async defer src="https://buttons.github.io/buttons.js"></script>
  <script src="{{ asset('import/js/material-dashboard.min.js') }}"></script>
</body>
</html>
