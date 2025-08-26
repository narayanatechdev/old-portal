@extends('layouts.login')

@section('content')
<div class="login-box">
  <div class="card card-outline card-primary">
    <div class="card-header text-center">
      <a href="#" class="text-center">
        <img src="{{ asset('img/iaamonline.png') }}" alt="IAAM Logo"
             class="brand-image img-circle" style="width: 8rem; opacity: .8">
      </a>
      <p class="login-box-msg">Set Your Password</p>
    </div>

    <div class="card-body">
      <form method="POST" action="{{ route('password.set.post') }}">
        @csrf
        <input type="hidden" name="email" value="{{ request('email') }}">
        <input type="hidden" name="token" value="{{ request('token') }}">

        <div class="input-group mb-3">
          <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="New Password" required>
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-lock"></span>
            </div>
          </div>
          @error('password')
            <span class="invalid-feedback d-block" role="alert">
              <strong>{{ $message }}</strong>
            </span>
          @enderror
        </div>

        <div class="input-group mb-3">
          <input type="password" name="password_confirmation" class="form-control" placeholder="Confirm Password" required>
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-lock"></span>
            </div>
          </div>
        </div>

        <div class="row">
          <div class="col-12">
            <button type="submit" class="btn btn-primary btn-block">Set Password</button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
