@extends('app.inicio')
@section('title')
Registro
@endsection
@section('contenedor')
<div class="container vh-100 d-flex justify-content-center align-items-center">
    <div class="col-md-6 col-lg-4">
        <div class="card shadow-lg p-4 text-white rounded-4" 
             style="background: linear-gradient(135deg, #1d2b64, #f8cdda);">
            

<form action="{{ route ('hacer-registro') }}" method="POST">
  @csrf
  <!-- Email input -->
  <div data-mdb-input-init class="form-outline mb-4">
    <input name ="name"type="text" id="form2Example1" class="form-control" />
    <label class="form-label" for="form2Example1">Nombre</label>
      @error('nombre')
                    <p class ="text-danger">
                        {{ $message }}
                    </p>
      @enderror
  </div>
<!-- NOMBRE input -->
  <div data-mdb-input-init class="form-outline mb-4">
    <input name ="email" type="email" id="form2Example1" class="form-control" />
    <label class="form-label" for="form2Example1">Correo electronico</label>
     @error('email')
      <p class ="text-danger">
          {{ $message }}
      </p>
      @enderror
  </div>
  <!-- Password input -->
  <div data-mdb-input-init class="form-outline mb-4">           
   
    <input name="password" type="password" id="form2Example2" class="form-control" />
     <label class="form-label" for="form2Example2">Contraseña</label>
     @error('password')
      <p class ="text-danger">
          {{ $message }}
      </p>
      @enderror
  </div>
   <!-- confirmarPassword input -->
  <div data-mdb-input-init class="form-outline mb-4">
    <input name ="password_confirmation"type="password" id="password_confirmation" class="form-control" />
    <label class="form-label" for="form2Example2">Confirmar Contraseña</label>
     @error('password_confirmation')
      <p class ="text-danger">
          {{ $message }}
      </p>
      @enderror
  </div>

  <!-- 2 column grid layout for inline styling -->
  

    

  <!-- Submit button -->
  <button  type="submit" data-mdb-button-init data-mdb-ripple-init class="btn btn-primary btn-block mb-4">Aceptar</button>
  


    
  </div>
  </div>
</form>
@endsection