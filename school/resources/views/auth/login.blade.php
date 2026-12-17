{{-- @extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Login') }}</div>

                <div class="card-body">
                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="row mb-3">
                            <label for="phone" class="col-md-4 col-form-label text-md-end">{{ __('Phone Number') }}</label>

                            <div class="col-md-6">
                                <input id="phone" type="text" class="form-control @error('phone') is-invalid @enderror" name="phone" value="{{ old('phone') }}" required autofocus autofocus>

                                @error('phone')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="password" class="col-md-4 col-form-label text-md-end">{{ __('Password') }}</label>

                            <div class="col-md-6">
                                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">

                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6 offset-md-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>

                                    <label class="form-check-label" for="remember">
                                        {{ __('Remember Me') }}
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="row mb-0">
                            <div class="col-md-8 offset-md-4">
                                <button type="submit" class="btn btn-primary">
                                    {{ __('Login') }}
                                </button>

                                @if (Route::has('password.request'))
                                    <a class="btn btn-link" href="{{ route('password.request') }}">
                                        {{ __('Forgot Your Password?') }}
                                    </a>
                                @endif
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection --}}



<!DOCTYPE html>
<html class="loading" lang="fr" data-textdirection="ltr">
<!-- BEGIN: Head-->

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <meta name="description" content="Connectez-vous à Mobischo, votre plateforme de gestion scolaire.">
    <meta name="keywords" content="Mobischo, gestion scolaire, connexion, établissement scolaire">
    <meta name="author" content="Mobischo">
    <title>Se connecter — Mobischo</title>
    <link rel="apple-touch-icon" href="{{  url('/app-assets/images/ico/apple-icon-120.png')}}">
    <link rel="shortcut icon" type="image/x-icon" href="{{  url('/app-assets/images/ico/favicon.ico')}}">
    <link href="https://fonts.googleapis.com/css?family=Rubik:300,400,500,600%7CIBM+Plex+Sans:300,400,500,600,700" rel="stylesheet">

    <!-- BEGIN: Vendor CSS-->
    <link rel="stylesheet" type="text/css" href="{{  url('/app-assets/vendors/css/vendors.min.css') }}">
    <!-- END: Vendor CSS-->

    <!-- BEGIN: Theme CSS-->
    <link rel="stylesheet" type="text/css" href="{{  url('/app-assets/css/bootstrap.css') }}">
    <link rel="stylesheet" type="text/css" href="{{  url('/app-assets/css/bootstrap-extended.css') }}">
    <link rel="stylesheet" type="text/css" href="{{  url('/app-assets/css/colors.css') }}">
    <link rel="stylesheet" type="text/css" href="{{  url('/app-assets/css/components.css') }}">
    <link rel="stylesheet" type="text/css" href="{{  url('/app-assets/css/themes/dark-layout.css') }}">
    <link rel="stylesheet" type="text/css" href="{{  url('/app-assets/css/themes/semi-dark-layout.css') }}">
    <!-- END: Theme CSS-->

    <!-- BEGIN: Page CSS-->
    <link rel="stylesheet" type="text/css" href="{{  url('/app-assets/css/core/menu/menu-types/vertical-menu.css') }}">
    <link rel="stylesheet" type="text/css" href="{{  url('/app-assets/css/pages/authentication.css') }}">
    <!-- END: Page CSS-->

    <!-- BEGIN: Custom CSS-->
    <link rel="stylesheet" type="text/css" href="{{  url('/assets/css/style.css') }}">
    <!-- END: Custom CSS-->
    <style>
        body.login-screen {
            background: #f5faf7 !important;
            background-image: none !important;
        }

        #auth-login .card.bg-authentication {
            background-color: #fff !important;
        }

        #auth-login label {
            color: #263a30;
        }

        #auth-login .form-control {
            border-color: #aab8ae;
            color: #263a30;
            background-color: #fff;
        }

        #auth-login .form-control::placeholder {
            color: #68766d;
            opacity: 1;
        }

        #auth-login .form-control:focus {
            border-color: #138052 !important;
            box-shadow: 0 0 0 .2rem rgba(19, 128, 82, .22) !important;
        }

        #auth-login input[type="checkbox"] {
            accent-color: #138052;
        }

        #auth-login input[type="checkbox"]:focus-visible {
            outline: 2px solid #0d6942;
            outline-offset: 2px;
        }

        #auth-login .btn-primary,
        #auth-login .btn-primary:disabled,
        #auth-login .btn-primary.disabled {
            border-color: #138052 !important;
            background-color: #138052 !important;
            color: #fff !important;
        }

        #auth-login .btn-primary:hover,
        #auth-login .btn-primary.hover {
            border-color: #0d6942 !important;
            background-color: #0d6942 !important;
            color: #fff !important;
        }

        #auth-login .btn-primary:focus,
        #auth-login .btn-primary.focus {
            border-color: #0d6942 !important;
            background-color: #0d6942 !important;
            box-shadow: 0 0 0 .2rem rgba(19, 128, 82, .3) !important;
        }

        #auth-login .btn-primary:active,
        #auth-login .btn-primary.active {
            border-color: #0a5c3b !important;
            background-color: #0a5c3b !important;
            color: #fff !important;
        }

        #auth-login .btn-primary:focus-visible {
            outline: 2px solid #0d6942;
            outline-offset: 2px;
        }

        #auth-login .btn-primary.glow {
            box-shadow: 0 2px 4px rgba(13, 105, 66, .28) !important;
        }

        #auth-login .btn-primary:disabled,
        #auth-login .btn-primary.disabled {
            border-color: #c7e2d1 !important;
            background-color: #e7f4ec !important;
            color: #426452 !important;
        }

        #auth-login .card-link,
        #auth-login .btn-link,
        #auth-login .text-center a {
            color: #0d6942 !important;
        }

        #auth-login .card-link:hover,
        #auth-login .btn-link:hover,
        #auth-login .text-center a:hover {
            color: #138052 !important;
            text-decoration: underline;
        }

        #auth-login .card-link:focus-visible,
        #auth-login .btn-link:focus-visible,
        #auth-login .text-center a:focus-visible {
            outline: 2px solid #138052;
            outline-offset: 2px;
        }

        #auth-login .invalid-feedback {
            color: #b42318;
        }
    </style>
</head>
<!-- END: Head-->

<!-- BEGIN: Body-->

<body class="login-screen vertical-layout vertical-menu-modern semi-dark-layout 1-column  navbar-sticky footer-static bg-full-screen-image  blank-page blank-page" data-open="click" data-menu="vertical-menu-modern" data-col="1-column" data-layout="semi-dark-layout">
    <!-- BEGIN: Content-->
    <div class="app-content content">
        <div class="content-overlay"></div>
        <div class="content-wrapper">
            <div class="content-header row">
            </div>
            <div class="content-body">
                <!-- login page start -->
                <section id="auth-login" class="row flexbox-container">
                    <div class="col-xl-8 col-11">
                        <div class="card bg-authentication mb-0">
                            <div class="row m-0">
                                <!-- left section-login -->
                                <div class="col-md-6 col-12 px-0">
                                    <div class="card disable-rounded-right mb-0 p-2 h-100 d-flex justify-content-center">
                                        <div class="card-header pb-1">
                                            <div class="card-title">
                                                <h4 class="text-center mb-2">Bienvenue</h4>
                                            </div>
                                        </div>
                                        <div class="card-content">
                                            <div class="card-body">
                                                

                                                <div class="divider">
                                                    <div class="divider-text text-uppercase text-muted"><small>Connectez-vous à votre compte</small>
                                                    </div>
                                                </div>

                                                <form action="{{ route('login', [], false) }}" method="POST">
                                                    @csrf

                                                    <div class="form-group mb-50">
                                                        <label class="text-bold-600" for="exampleInputEmail1">Nom d'utilisateur</label>
                                                        <input id="login" type="text" class="form-control @error('login') is-invalid @enderror" name="login" value="{{ old('login') }}" required autofocus autofocus>
                                                    </div>
                                                        @error('login')
                                                            <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    <div class="form-group">
                                                        <label class="text-bold-600" for="exampleInputPassword1">Mot de passe</label>
                                                        <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">
                                                    {{-- </div> --}}
                                                        @error('password')
                                                            <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                    <div class="form-group d-flex flex-md-row flex-column justify-content-between align-items-center">
                                                        <div class="text-left">
                                                            <div class="checkbox checkbox-sm">
                                                                <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                                            
                                                                <label class="checkboxsmall" for="exampleCheck1"><small>Rester connecté</small></label>
                                                            </div>
                                                        </div>
                                                        <div class="text-right"><a href="{{ route('password.request') }}" class="card-link"><small>Mot de passe oublié ?</small></a></div>
                                                    </div>
                                                    <button type="submit" class="btn btn-primary glow w-100 position-relative">Se connecter<i id="icon-arrow" class="bx bx-right-arrow-alt"></i></button>
                                                </form>

                                                <hr>
                                                <div class="text-center"><small class="mr-25">Vous n’avez pas encore de compte ?</small><a href="{{ route('register') }}"><small>Créer un compte</small></a></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- right section image -->
                                <div class="col-md-6 d-md-block d-none text-center align-self-center p-3">
                                    <div class="card-content">
                                        <img class="img-fluid" src="../../../app-assets/images/pages/login.png" alt="Illustration de connexion Mobischo">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
                <!-- login page ends -->

            </div>
        </div>
    </div>
    <!-- END: Content-->


    <!-- BEGIN: Vendor JS-->
    <script src="{{  url('/app-assets/vendors/js/vendors.min.js')}}"></script>
    <script src="{{  url('/app-assets/fonts/LivIconsEvo/js/LivIconsEvo.tools.js')}}"></script>
    <script src="{{  url('/app-assets/fonts/LivIconsEvo/js/LivIconsEvo.defaults.js')}}"></script>
    <script src="{{  url('/app-assets/fonts/LivIconsEvo/js/LivIconsEvo.min.js')}}"></script>
    <!-- BEGIN Vendor JS-->

    <!-- BEGIN: Page Vendor JS-->
    <!-- END: Page Vendor JS-->

    <!-- BEGIN: Theme JS-->
    <script src="{{  url('/app-assets/js/scripts/configs/vertical-menu-dark.js')}}"></script>
    <script src="{{  url('/app-assets/js/core/app-menu.js')}}"></script>
    <script src="{{  url('/app-assets/js/core/app.js')}}"></script>
    <script src="{{  url('/app-assets/js/scripts/components.js')}}"></script>
    <script src="{{  url('/app-assets/js/scripts/footer.js')}}"></script>
    <!-- END: Theme JS-->

    <!-- BEGIN: Page JS-->

</body>
<!-- END: Body-->

</html>