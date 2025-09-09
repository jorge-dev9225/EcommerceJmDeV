<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <title>Sistema</title>
</head>
<body>
    <div class="container">
        <header>
        <h2>Registro de Entradas</h2>
        </header>
        <section class="mt-4">
            @if (session('success'))
            <div class="alert alert-success">
                {{session('success')}}
            </div>   
            @endif
            <form action="{{route('entrada.store')}}" method="POST">
                @csrf
                <div class="row">
                    <div class="form-grup col-12 col-md-6">
                        <label for="titulo">Titulo</label>
                        <input type="text" class="form-control" required name="titulo" placeholder="Ingrese el titulo">
                    </div>

                    <div class="form-grup col-12 col-md-6">
                        <label for="tag">Tag</label>
                        <input type="text" class="form-control" required name="tag" placeholder="Ingrese el tag">
                    </div>

                    <div class="form-grup col-12 col-md-6">
                        <label for="contenido">Contenido</label>
                        <input type="text" class="form-control" required name="contenido" placeholder="Ingrese el contenido">
                    </div>

                    <div class="center">
                        <button type="submit" class="btn btn-primary mt-4">Guardar</button>
                    </div>
                </div>
            </form>
            <br>
            @if($errors->any())
            <div class="alert alert-danger">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </div>
            @endif
        </section>
    </div>
</body>
</html>