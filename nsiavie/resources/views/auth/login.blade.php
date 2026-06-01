@extends('layouts.guest')

@section('content')
<div class="page-header align-items-start min-vh-100" style="background-image: url('https://images.unsplash.com/photo-1497294815431-9365093b7331?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1950&q=80');">
    <span class="mask bg-gradient-dark opacity-6"></span>
    <div class="container my-auto">
        <div class="row">
            <div class="col-lg-4 col-md-8 mx-auto">
                @if($errors->has('email'))
                    <div class="alert alert-danger text-white text-center" role="alert">
                        <strong>{{ $errors->first('email') }}</strong>
                    </div>
                @endif

                @if($errors->has('password'))
                    <div class="alert alert-danger text-white text-center" role="alert">
                        <strong>{{ $errors->first('password') }}</strong>
                    </div>
                @endif
            </div>
        </div>
        <div class="row" style="margin-top: 50px;">
            <div class="col-lg-4 col-md-8 col-12 mx-auto">
                <div class="card z-index-0 fadeIn3 fadeInBottom">

                    <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                        <div class="bg-gradient-info shadow-primary border-radius-lg py-3 pe-1">
                            <h4 class="text-white font-weight-bolder text-center mt-2 mb-0">Connexion</h4>
                        </div>
                    </div>
                    <div class="card-body">
                        <form role="form" class="text-start" method="POST" action="{{ route('login') }}">
                            @csrf

                            <div class="input-group input-group-outline my-3" style="display: flex; align-items: center; justify-content: center;">
                                <img src="{{asset('assets/img/mqash.jpeg')}}" alt="" srcset="" width="80%">
                            </div>
                            <div class="input-group input-group-outline my-3">
                                <label class="form-label" for="email">Adresse E-Mail</label>
                                <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required autofocus>
                            </div>
                            <div class="input-group input-group-outline mb-3">
                                <label class="form-label" for="password">Mot de passe</label>
                                <input type="password" class="form-control" id="password" name="password" required>
                            </div>
                            <div class="form-check form-switch d-flex align-items-center mb-3">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                <label class="form-check-label mb-0 ms-3" for="rememberMe">Conserver ma session</label>
                            </div>
                            <div class="text-center">
                                <button type="submit" class="btn bg-gradient-info w-100 my-4 mb-2">Se connecter</button>
                            </div>
                            <p class="mt-4 text-sm text-center">
                                Mot de passe oublié?
                                <a href="{{ route('password.request') }}" class="text-success text-gradient font-weight-bold">Cliquer ici.</a>
                            </p>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
