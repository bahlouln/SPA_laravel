<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Formulaire de connexion</title>
    
    <!-- Lien vers les fichiers CSS -->
    <link rel="stylesheet" type="text/css" href="{{ asset('/import/vendor/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('/import/css_l/main.css') }}">
</head>
<body style="background-color: #666666;">
    <div class="limiter">
        <div class="container-login100">
            <div class="wrap-login100">
                <!-- Formulaire de connexion -->
                <form action="{{ route('login') }}" method="POST" class="login100-form validate-form">
                    @csrf
                    <span class="login100-form-title p-b-43">
                        Connectez-vous pour continuer
                    </span>

                    <!-- Nom d'utilisateur -->
                    <div class="wrap-input100 validate-input" data-validate="Un nom valide est requis">
                        <label for="username" class="label-input100">Nom d'utilisateur :</label>
                        <input class="input100" type="text" name="Username" id="username" placeholder="Entrez votre nom" value="{{ old('Username') }}">
                        <span class="focus-input100"></span>
                        @error('Username')
                            <p style="color: red;">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Mot de passe -->
                    <div class="wrap-input100 validate-input" data-validate="Le mot de passe est requis">
                        <label for="password" class="label-input100">Mot de passe :</label>
                        <input class="input100" type="password" name="password" id="password" placeholder="Entrez votre mot de passe">
                        <span class="focus-input100"></span>
                        @error('password')
                            <p style="color: red;">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Bouton de connexion -->
                    <div class="container-login100-form-btn">
                        <button type="submit" class="login100-form-btn">
                            Se connecter
                        </button>
                    </div>
                </form>

                <div class="login100-more" style="background-image: url('/import/images/spaaaaa.png');"></div>
            </div>
        </div>
    </div>

    <!-- Lien vers les fichiers JS -->
    <script src="{{ asset('/import/vendor/jquery/jquery-3.2.1.min.js') }}"></script>
    <script src="{{ asset('/import/vendor/bootstrap/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('/import/js/main.js') }}"></script>
</body>
</html>
