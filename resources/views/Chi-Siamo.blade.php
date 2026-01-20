<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Bootstrap demo</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
        <link rel="stylesheet" href="/style.css">
    </head>
    <body>
        <nav class="navbar navbar-expand-lg bg-body-tertiary">
            <div class="container-fluid">
                <a class="navbar-brand" href="#">Navbar</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link active" aria-current="page" href="{{route('homepage')}}">Homepage</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{route('chi-siamo')}}">Chi Siamo</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{route('servizi')}}">Servizi</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
        <header class="container-fluid">
            <div class="row vh-100 header-custom">
                <div class="col-12 d-flex justify-content-center align-items-center">
                    <h1 class="text-center fw-bold">Chi siamo</h1>
                </div>
            </div>
        </header>
        <section class="container-fluid">
            <div class="row section-custom">
                <div class="col-12 p-5">
                    <h2 class="text-center title-custom">Lista dei dipendenti</h2>
                </div>
                @foreach($employeers as $impiegato)
                    <div class="co-12 col-md-3 p-5">
                        <div class="card" style="width: 18rem;">
                            <img src="https://picsum.photos/300" class="card-img-top" alt="...">
                            <div class="card-body">
                                <h5 class="card-title">{{$impiegato['name']}} {{$impiegato['surname']}}</h5>
                                <h6>{{$impiegato['role']}}</h6>
                                <a href="{{route('about-us-detail', ['name' => $impiegato['name'] ])}}" class="btn btn-primary">Go somewhere</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    </body>
</html>