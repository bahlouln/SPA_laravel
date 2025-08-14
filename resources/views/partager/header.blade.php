
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('import/img/apple-icon.png') }}">
  <link rel="icon" type="image/png" href="{{ asset('import/img/favicon.png') }}">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">
  <link rel="preload" href="https://fonts.gstatic.com/s/roboto/v32/KFOmCnqEu92Fr1Mu4mxK.woff2" as="font" type="font/woff2" crossorigin="anonymous">

  <title>
    SPA Marhaba Palace
  </title>
  <!--     Fonts and icons     -->
  <link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700,900|Roboto+Slab:400,700" />
   <!-- Nucleo Icons -->
   <link href="{{ asset('import/css/nucleo-icons.css') }}" rel="stylesheet" />
   <link href="{{ asset('import/css/nucleo-svg.css') }}" rel="stylesheet" />
  <!-- Font Awesome Icons -->
  <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
  <!-- Material Icons -->
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Round" rel="stylesheet">
  <!-- CSS Files -->
  <link id="pagestyle" href="{{ asset('import/css/material-dashboard.css') }}" rel="stylesheet" />
  <!-- Nepcha Analytics (nepcha.com) -->
  <!-- Nepcha is a easy-to-use web analytics. No cookies and fully compliant with GDPR, CCPA and PECR. -->
  <script defer data-site="YOUR_DOMAIN_HERE" src="https://api.nepcha.com/js/nepcha-analytics.js"></script>

<!-- importation bootstrap
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
 -->
</head>

<body class="g-sidenav-show  bg-gray-200">

    <aside class="sidenav navbar navbar-vertical navbar-expand-xs border-0 border-radius-xl my-3 fixed-start ms-3 bg-gradient-dark" id="sidenav-main">
        <div class="sidenav-header">
            <!-- Header content -->
        </div>
        <hr class="horizontal light mt-0 mb-2">
        <div class="collapse navbar-collapse w-auto " id="sidenav-collapse-main">
            <ul class="navbar-nav">
                <!-- Dashboard -->
              
                <li class="nav-item">
                    <a class="nav-link text-white {{ request()->routeIs('home') ? 'active bg-gradient-primary' : '' }}" href="{{ route('home') }}">
                        <div class="text-white text-center me-2 d-flex align-items-center justify-content-center">
                            <i class="material-icons opacity-10">dashboard</i>
                        </div>
                        <span class="nav-link-text ms-1">Dashboard</span>
                    </a>
                </li>
                

                <!-- Paramétrage -->
                <li class="nav-item">
                    <a class="nav-link text-white {{ request()->is('settings*') ? 'active bg-gradient-primary' : '' }}" data-bs-toggle="collapse" href="#settingsMenu" role="button" aria-expanded="false" aria-controls="settingsMenu">
                        <div class="text-white text-center me-2 d-flex align-items-center justify-content-center">
                            <i class="material-icons opacity-10">settings</i>
                        </div>
                        <span class="nav-link-text ms-1">Paramétrage</span>
                    </a>
                    <div class="collapse {{ request()->is('settings*') ? 'show' : '' }}" id="settingsMenu">
                        <ul class="navbar-nav">
                            <!-- Personnels -->
                            
                            <li class="nav-item">
                                <a class="nav-link text-white {{ request()->is('personnels*') ? 'active bg-gradient-primary' : '' }}" data-bs-toggle="collapse" href="#personnelsMenu" role="button" aria-expanded="false" aria-controls="personnelsMenu">
                                    <div class="text-white text-center me-2 d-flex align-items-center justify-content-center">
                                        <i class="material-icons opacity-10">group</i>
                                    </div>
                                    <span class="nav-link-text ms-2">Personnels</span>
                                </a>
                               <div class="collapse {{ request()->is('personnels*') ? 'show' : '' }}" id="personnelsMenu">
                                    <ul class="navbar-nav">
                                        <li class="nav-item">
                                            <a class="nav-link text-white" href="{{ route('personnels.index') }}">
                                                <span class="nav-link-text ms-2">Liste des personnels</span>
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link text-white" href="{{ route('personnels.create') }}">
                                                <span class="nav-link-text ms-2">Ajouter personnel</span>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </li> 

                            <!--Utilisateur-->
                            <li class="nav-item">
                                <a class="nav-link text-white {{ request()->is('users *') ? 'active bg-gradient-primary' : '' }}" data-bs-toggle="collapse" href="#usersMenu" role="button" aria-expanded="false" aria-controls="usersMenu">
                                    <div class="text-white text-center me-2 d-flex align-items-center justify-content-center">
                                        <i class="material-icons opacity-10">category</i>
                                    </div>
                                    <span class="nav-link-text ms-2">Utilisateurs</span>
                                </a>
                                <div class="collapse {{ request()->is('users*') ? 'show' : '' }}" id="usersMenu">
                                    <ul class="navbar-nav">
                                        <li class="nav-item">
                                            <a class="nav-link text-white" href="{{ route('users.index') }}">
                                                <span class="nav-link-text ms-2">Liste des utilisateurs</span>
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link text-white" href="{{ route('users.create') }}">
                                                <span class="nav-link-text ms-2">Ajouter un utilisateur</span>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </li>
                            
                            <!-- Catégorie de service -->
                            <li class="nav-item">
                                <a class="nav-link text-white {{ request()->is('categorieService *') ? 'active bg-gradient-primary' : '' }}" data-bs-toggle="collapse" href="#categoriesMenu" role="button" aria-expanded="false" aria-controls="categoriesMenu">
                                    <div class="text-white text-center me-2 d-flex align-items-center justify-content-center">
                                        <i class="material-icons opacity-10">category</i>
                                    </div>
                                    <span class="nav-link-text ms-2">Catégorie de service</span>
                                </a>
                                <div class="collapse {{ request()->is('categorieService*') ? 'show' : '' }}" id="categoriesMenu">
                                    <ul class="navbar-nav">
                                        <li class="nav-item">
                                            <a class="nav-link text-white" href="{{ route('categorieService.index') }}">
                                                <span class="nav-link-text ms-2">Liste des catégories</span>
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link text-white" href="{{ route('categorieService.create') }}">
                                                <span class="nav-link-text ms-2">Ajouter catégorie</span>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </li>
                            <!-- Services -->
                            <li class="nav-item">
                                <a class="nav-link text-white {{ request()->is('services*') ? 'active bg-gradient-primary' : '' }}" data-bs-toggle="collapse" href="#servicesMenu" role="button" aria-expanded="false" aria-controls="servicesMenu">
                                    <div class="text-white text-center me-2 d-flex align-items-center justify-content-center">
                                        <i class="material-icons opacity-10">table_view</i>
                                    </div>
                                    <span class="nav-link-text ms-2">Services</span>
                                </a>
                                <div class="collapse {{ request()->is('services*') ? 'show' : '' }}" id="servicesMenu">
                                    <ul class="navbar-nav">
                                        <li class="nav-item">
                                            <a class="nav-link text-white" href="{{ route('services.index') }}">
                                                <span class="nav-link-text ms-2">Liste des services</span>
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link text-white" href="{{ route('services.create') }}">
                                                <span class="nav-link-text ms-2">Ajouter service</span>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </li>
                        </ul>
                    </div>
                </li>
                <!-- Clients -->
                <li class="nav-item">
                    <a class="nav-link text-white {{ request()->is('clients*') ? 'active bg-gradient-primary' : '' }}" data-bs-toggle="collapse" href="#clientsMenu" role="button" aria-expanded="false" aria-controls="clientsMenu">
                        <div class="text-white text-center me-2 d-flex align-items-center justify-content-center">
                            <i class="material-icons opacity-10">people</i>
                        </div>
                        <span class="nav-link-text ms-1">Clients</span>
                    </a>
                    <div class="collapse {{ request()->is('clients*') ? 'show' : '' }}" id="clientsMenu">
                        <ul class="navbar-nav">
                            <li class="nav-item">
                                <a class="nav-link text-white" href="{{ route('clients.index') }}">
                                    <span class="nav-link-text ms-2">Liste des clients</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link text-white" href="{{ route('clients.create') }}">
                                    <span class="nav-link-text ms-2">Ajouter client</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                <!-- Rendez-vous -->
                {{-- <li class="nav-item">
                    <a class="nav-link text-white {{ request()->is('appointments*') ? 'active bg-gradient-primary' : '' }}" data-bs-toggle="collapse" href="#appointmentsMenu" role="button" aria-expanded="false" aria-controls="appointmentsMenu">
                        <div class="text-white text-center me-2 d-flex align-items-center justify-content-center">
                            <i class="material-icons opacity-10">schedule</i>
                        </div>
                        <span class="nav-link-text ms-1">Rendez-vous</span>
                    </a>
                    <div class="collapse {{ request()->is('appointments*') ? 'show' : '' }}" id="appointmentsMenu">
                        <ul class="navbar-nav">
                            <li class="nav-item">
                                <a class="nav-link text-white" href="{{ route('appointments.index') }}">
                                    <span class="nav-link-text ms-2">Liste des rendez-vous</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link text-white" href="{{ route('appointments.create') }}">
                                    <span class="nav-link-text ms-2">Ajouter rendez-vous</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link text-white" href="{{ route('appointments.agenda') }}">
                                    <span class="nav-link-text ms-2">Agenda</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li> --}}
                <!-- Autres éléments de menu -->
            </ul>
        </div>
    </aside>
    
  <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">
    <!-- Navbar -->
    <nav class="navbar navbar-main navbar-expand-lg px-0 mx-4 shadow-none border-radius-xl" id="navbarBlur" data-scroll="true">
      <div class="container-fluid py-1 px-3">
        
        <div class="collapse navbar-collapse mt-sm-0 mt-2 me-md-0 me-sm-4" id="navbar">
          <div class="ms-md-auto pe-md-3 d-flex align-items-center">
            <div class="input-group input-group-outline">
              <label class="form-label">Type here...</label>
              <input type="text" class="form-control">
            </div>
          </div>
          <ul class="navbar-nav  justify-content-end">
           
            
            <li class="nav-item d-xl-none ps-3 d-flex align-items-center">
              <a href="javascript:;" class="nav-link text-body p-0" id="iconNavbarSidenav">
                <div class="sidenav-toggler-inner">
                  <i class="sidenav-toggler-line"></i>
                  <i class="sidenav-toggler-line"></i>
                  <i class="sidenav-toggler-line"></i>
                </div>
              </a>
            </li>
            <li class="nav-item px-3 d-flex align-items-center">
              <a href="javascript:;" class="nav-link text-body p-0">
                <i class="fa fa-cog fixed-plugin-button-nav cursor-pointer"></i>
              </a>
            </li>
            <li class="nav-item dropdown pe-2 d-flex align-items-center">
              <a href="javascript:;" class="nav-link text-body p-0" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="fa fa-bell cursor-pointer"></i>
              </a>
             
            </li>
            <nav>
                <ul>
                    @auth
                       
                        <p>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit">Logout</button>
                            </form>
                        </p>
                    @else
                        <!-- Display Sign In link if not authenticated -->
                        <li><a href="{{ route('login') }}">Sign In</a></li>
                    @endauth
                </ul>
            </nav>
            
          </ul>
        </div>
      </div>
    </nav>
    <!-- End Navbar -->
      <!-- Core JS Files -->
      <script src="{{ asset('import/js/core/popper.min.js') }}"></script>
      <script src="{{ asset('import/js/core/bootstrap.min.js') }}"></script>
      <script src="{{ asset('import/js/plugins/perfect-scrollbar.min.js') }}"></script>
      <script src="{{ asset('import/js/plugins/smooth-scrollbar.min.js') }}"></script>
      <script src="{{ asset('import/js/plugins/chartjs.min.js') }}"></script>

       <!-- Github buttons -->
  <script async defer src="https://buttons.github.io/buttons.js"></script>
  <!-- Control Center for Material Dashboard: parallax effects, scripts for the example pages etc -->
  <script src="{{ asset('import/js/material-dashboard.min.js') }}"></script>
  </main>
</body>
</html>