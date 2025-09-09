@extends('autenticacion.app')
@section('Titulo', 'Sistema - Recuperar Contraseña')
@section('contenido')
<div class="card card-outline card-primary">
        <div class="card-header">
          <a
            href="/"
            class="link-dark text-center link-offset-2 link-opacity-100 link-opacity-50-hover">
            <h1 class="mb-0"><b>Sistema</b></h1>
          </a>
        </div>
        <div class="card-body login-card-body">
          <p class="login-box-msg">Ingrese su Email para recuperar su Contraseña</p>
          @if(@session('error'))
            <div class="alert alert-danger">
                {{session('error')}}
            </div>
          @endif
          <form action="{{route('password.send-link')}}" method="post">
            @csrf
              @if (Session::has('mensaje'))
                  <div class="alert alert-info alert-dismissible fade show mt-2">
                        {{Session::get('mensaje')}}
                        <button class="btn-close" type="button" data-bs-dismiss="alert" aria-label="Close"></button>
                  </div>
              @endif
            <div class="input-group mb-1">
              <div class="form-floating">
                <input id="loginEmail" type="email" name="email" class="form-control" value="{{old('email')}}" placeholder="" />
                <label for="loginEmail">Email</label>
              </div>
              <div class="input-group-text"><span class="bi bi-envelope"></span></div>
              @error('email')
                  <div class="invalid-feedback d-block">{{ $message }}</div>
              @enderror
            </div> 
            <!--begin::Row-->
            <div class="row">
              <!-- /.col -->
              <div class="col-4">
                <div class="d-grid gap-3">
                  <button type="submit" class="btn btn-primary">Enviar enlace de recuperacion</button>
                </div>
              </div>
              <!-- /.col -->
            </div>
            <!--end::Row-->
          </form>
          <!-- /.social-auth-links -->
        </div>
        <!-- /.login-card-body -->
</div>
@endsection