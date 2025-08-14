<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('import/img/apple-icon.png') }}">
  <link rel="icon" type="image/png" href="{{ asset('import/img/favicon.png') }}">
  <title>SPA Marhaba Palace</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">

  <link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700,900|Roboto+Slab:400,700" />
  <link href="{{ asset('import/css/nucleo-icons.css') }}" rel="stylesheet" />
  <link href="{{ asset('import/css/nucleo-svg.css') }}" rel="stylesheet" />
  <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Round" rel="stylesheet">
  <link id="pagestyle" href="{{ asset('import/css/material-dashboard.css') }}" rel="stylesheet" />
  <script defer data-site="YOUR_DOMAIN_HERE" src="https://api.nepcha.com/js/nepcha-analytics.js"></script>
</head>

<body class="g-sidenav-show bg-gray-200">

  <aside class="sidenav navbar navbar-vertical navbar-expand-xs border-0 border-radius-xl my-3 fixed-start ms-3 bg-gradient-dark" id="sidenav-main">
    <div class="sidenav-header">
      <i class="fas fa-times p-3 cursor-pointer text-white opacity-5 position-absolute end-0 top-0 d-none d-xl-none" aria-hidden="true" id="iconSidenav"></i>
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
          <div class="d-flex justify-content-end mb-3">
            <a href="{{ route('services.create') }}" class="btn btn-primary">
              Ajouter un service
            </a>
          </div>
          <div class="card my-4">
            <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
              <div class="bg-gradient-primary shadow-primary border-radius-lg pt-4 pb-3">
                <h6 class="text-white text-capitalize ps-3">Liste des services</h6>
              </div>
            </div>
            <div class="card-body px-0 pb-2">
              <div class="table-responsive p-0">
                <table class="table align-items-center mb-0">
                  <thead>
                    <tr>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Nom service</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Catégorie</th>
                      <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Prix</th>
                      <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Color</th>
                      <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Durée</th>
                      <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Actions</th>
                      <th class="text-secondary opacity-7"></th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach($services as $service)
                    <tr>
                      <td>
                        <div class="d-flex px-2 py-1">
                          <div class="d-flex flex-column justify-content-center">
                            <h6 class="mb-0 text-sm">{{$service->nomS}}</h6>
                          </div>
                        </div>
                      </td>
                      <td class="align-middle text-center">
                        <span class="text-secondary text-xs font-weight-bold">{{$service->categorieService->nomCat}}</span>
                      </td>
                      <td class="align-middle text-center">
                        <span class="text-secondary text-xs font-weight-bold">{{$service->prix}}</span>
                      </td>
                      <td class="align-middle text-center">
                        <span class="text-secondary text-xs font-weight-bold">{{$service->color}}</span>
                      </td>
                      <td class="align-middle text-center">
                        <span class="text-secondary text-xs font-weight-bold">{{ $service->heure }} heures {{ $service->minutes }} minutes</span>
                      </td>
                      <td class="align-middle">
                        <div class="d-flex justify-content-center">
                            <a href="{{route('services.edit', $service)}}" class="text-secondary font-weight-bold text-xs me-2" data-toggle="tooltip" data-original-title="Modifier le service">
                                Modifier
                            </a>
                            <form action="{{ route('services.destroy', $service) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce services ?');" class="text-secondary font-weight-bold text-xs me-2">
                              @csrf
                              @method('DELETE')
                              <button type="submit" class="text-danger font-weight-bold fs-1 text-xs me-2 border-0 bg-transparent " data-toggle="tooltip" data-original-title="Supprimer le service">
                                  Supprimer
                              </button>
                          </form>
                            <a href="{{route('services.show', $service)}}" class="text-info font-weight-bold text-xs" data-toggle="tooltip" data-original-title="Voir les détails du service">
                                Détails
                            </a>
                        </div>
                    </td>
                    
                    </tr>
                    @endforeach
                  </tbody>
                </table>

                 <!-- Ajouter la pagination -->
            <div class="d-flex justify-content-center">
              {{ $services->links('pagination::bootstrap-5') }}
            </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      @include('partager.footer')
    </div>
  </main>

  <!--   Core JS Files   -->
  <script src="{{ asset('import/js/core/popper.min.js') }}"></script>
  <script src="{{ asset('import/js/core/bootstrap.min.js') }}"></script>
  <script src="{{ asset('import/js/plugins/perfect-scrollbar.min.js') }}"></script>
  <script src="{{ asset('import/js/plugins/smooth-scrollbar.min.js') }}"></script>
  <script>
    var win = navigator.platform.indexOf('Win') > -1;
    if (win && document.querySelector('#sidenav-scrollbar')) {
      var options = {
        damping: '0.5'
      }
      Scrollbar.init(document.querySelector('#sidenav-scrollbar'), options);
    }
  </script>
  <script async defer src="https://buttons.github.io/buttons.js"></script>
  <script src="{{ asset('import/js/material-dashboard.min.js') }}"></script>
</body>
</html>
