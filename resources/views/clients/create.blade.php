<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('import/img/apple-icon.png') }}">
  <link rel="icon" type="image/png" href="{{ asset('import/img/favicon.png') }}">
  <title>Créer Client - SPA Marhaba Palace</title>
  <link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700,900|Roboto+Slab:400,700" />
  <link href="{{ asset('import/css/nucleo-icons.css') }}" rel="stylesheet" />
  <link href="{{ asset('import/css/nucleo-svg.css') }}" rel="stylesheet" />
  <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
  <link href="{{ asset('import/css/material-dashboard.css') }}" rel="stylesheet" />
  <script defer data-site="YOUR_DOMAIN_HERE" src="https://api.nepcha.com/js/nepcha-analytics.js"></script>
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
                <h6 class="text-white text-capitalize ps-3">Créer un nouveau client</h6>
              </div>
            </div>
            <div class="card-body px-0 pb-2">
               <!-- Bloc d'affichage des erreurs -->
               @if ($errors->any())
               <div class="alert alert-danger mx-4 my-3">
                 <ul>
                   @foreach ($errors->all() as $error)
                     <li>{{ $error }}</li>
                   @endforeach
                 </ul>
               </div>
             @endif
             
              <form action="{{ route('clients.store') }}" method="POST">
                @csrf

                <div class="row p-3">
                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="nom" class="form-control-label fs-5">Nom</label>
                      <input class="form-control border border-secondary ps-2" type="text" id="nom" name="nom" required placeholder=" Nom" >
                    </div>
                  </div>

                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="prenom" class="form-control-label  fs-5">Prénom</label>
                      <input class="form-control border border-secondary ps-2" type="text" id="prenom" name="prenom" required placeholder=" Prénom" >
                    </div>
                  </div>

                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="telephone" class="form-control-label  fs-5">Téléphone</label>
                      <input class="form-control border border-secondary ps-2" type="text" id="telephone" name="telephone" required placeholder=" Téléphone" >
                    </div>
                  </div>

                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="email" class="form-control-label  fs-5">Email</label>
                      <input class="form-control border border-secondary ps-2" type="email" id="email" name="email" required placeholder=" Email" >
                    </div>
                  </div>

                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="genre" class="form-control-label fs-5">Genre</label>
                      <select class="form-select border border-secondary ps-2" id="genre" name="genre" required >
                        <option value="" disabled selected > Choisissez un genre</option>
                        <option value="Homme">Homme</option>
                        <option value="Femme">Femme</option>
                      </select>
                    </div>
                  </div>
                  
                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="adresse" class="form-control-label  fs-5">Adresse</label>
                      <input class="form-control border border-secondary ps-2" type="text" id="adresse" name="adresse" required placeholder=" Adresse" >
                    </div>
                  </div>

                  <div class="col-12 p-5">
                    <div class="d-flex justify-content-end">
                      <button type="submit" class="btn bg-gradient-primary">Enregistrer</button>
                      <a href="{{ route('clients.index') }}" class="btn bg-gradient-secondary ms-2">Annuler</a>
                    </div>
                  </div>
                </div>
              </form>
              <a href="{{ route('clients.index') }}" class="btn btn-secondary mt-1 ms-3">Retour à la liste des clients</a>

            </div>
          </div>
        </div>
      </div>
      @include('partager.footer')
    </div>
  </main>

  <script src="{{ asset('import/js/core/popper.min.js') }}"></script>
  <script src="{{ asset('import/js/core/bootstrap.min.js') }}"></script>
  <script src="{{ asset('import/js/plugins/perfect-scrollbar.min.js') }}"></script>
  <script src="{{ asset('import/js/plugins/smooth-scrollbar.min.js') }}"></script>
  <script>
    var win = navigator.platform.indexOf('Win') > -1;
    if (win && document.querySelector('#sidenav-scrollbar')) {
      var options = { damping: '0.5' }
      Scrollbar.init(document.querySelector('#sidenav-scrollbar'), options);
    }
  </script>
  <script async defer src="https://buttons.github.io/buttons.js"></script>
  <script src="{{ asset('import/js/material-dashboard.min.js') }}"></script>
</body>
</html>
