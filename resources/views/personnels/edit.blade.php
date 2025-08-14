<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('import/img/apple-icon.png') }}">
  <link rel="icon" type="image/png" href="{{ asset('import/img/favicon.png') }}">
  <title>Modifier Personnel - SPA Marhaba Palace</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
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
      <a class="navbar-brand m-0" href="https://demos.creative-tim.com/material-dashboard/pages/dashboard" target="_blank">
        <img src="{{ asset('import/img/logo-ct.png') }}" class="navbar-brand-img h-100" alt="main_logo">
        <span class="ms-1 font-weight-bold text-white">SPA Marhaba Palace</span>
      </a>
    </div>
    <hr class="horizontal light mt-0 mb-2">
    <div class="collapse navbar-collapse w-auto" id="sidenav-collapse-main">
      <ul class="navbar-nav">
        <!-- Navigation items -->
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
                <h6 class="text-white text-capitalize ps-3">Modifier le personnel</h6>
              </div>
            </div>
            <div class="card-body px-0 pb-2">
              <div class="p-3">
                <form action="{{ route('personnels.update', $personnel->id_personnel) }}" method="POST">
                  @csrf
                  @method('PUT')

                  <div class="form-group mb-3">
                    <label for="nom" class="form-label">Nom :</label>
                    <input type="text" class="form-control border border-secondary ps-2" id="nom" name="nom" value="{{ $personnel->nom }}" required>
                  </div>

                  <div class="form-group mb-3">
                    <label for="prenom" class="form-label">Prénom :</label>
                    <input type="text" class="form-control border border-secondary ps-2" id="prenom" name="prenom" value="{{ $personnel->prenom }}" required>
                  </div>

                  <div class="form-group mb-3">
                    <label for="idService" class="form-label">Service :</label>
                    <select id="idService" name="idService" class="form-select border border-secondary ps-2" required>
                      @foreach ($services as $service)
                      <option value="{{ $service->idService }}" {{ $service->idService == $personnel->idService ? 'selected' : '' }}>
                        {{ $service->nomS }}
                      </option>
                      @endforeach
                    </select>
                  </div>

                  

                  <div class="form-group mb-3">
                    <label for="email" class="form-label">Email :</label>
                    <input type="email" class="form-control border border-secondary ps-2" id="email" name="email" value="{{ $personnel->email }}" required>
                  </div>

                  <div class="form-group mb-3">
                    <label for="telephone" class="form-label">Téléphone :</label>
                    <input type="text" class="form-control border border-secondary ps-2" id="telephone" name="telephone" value="{{ $personnel->telephone }}" required>
                  </div>

                  <button type="submit" class="btn btn-primary">Mettre à jour</button>
                  <a href="{{ route('personnels.index') }}" class="btn btn-secondary">Retour à la liste</a>
                </form>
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
