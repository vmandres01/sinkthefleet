<!DOCTYPE html>
<html lang="ca">
    <head>
        <title>First Project at Laravel</title>
        <meta charset="UTF-8">
        <meta name="description" content="Primer Proyecto Laravel">
        <meta name="keywords" content="HTML, CSS, JavaScript, Bootstrap, jQuery, php, Laravel">
        <meta name="author" content="Andrés Villalobos">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="icon" type="images/x-icon" href="images/favicon.ico">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous"> 
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script> 
        <!-- <script src="https://code.jquery.com/jquery-4.0.0.js" integrity="sha256-9fsHeVnKBvqh3FB2HYu7g2xseAZ5MlN6Kz/qnkASV8U=" crossorigin="anonymous"></script> -->
        @yield('head')
    </head>
    <body>
        <div class="container">
            <nav class="navbar navbar-expand-lg bg-body-tertiary">
                <div class="container-fluid">
                    <a class="navbar-brand" href="/">
                        <img src="/images/logo.jpg">
                    </a>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarNavDropdown">
                        <ul class="navbar-nav">
                            <!-- <li class="nav-item">
                                <a class="nav-link active" aria-current="page" href="#">Home</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#">Features</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#">Pricing</a>
                            </li> -->
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    Nuevas Versiones
                                </a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="/calculadora">Calculadora</a></li>                                
                                    <li><a class="dropdown-item" href="/temperaturas">Temperaturas</a></li>                                    
                                </ul>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    Traductor
                                </a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="/diccionario">Diccionario</a></li>
                                    <li><a class="dropdown-item" href="/traductor">Traductor</a></li>                                        
                                </ul>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    Biblioteca
                                </a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="/books">Libros</a></li> 
                                    <li><a class="dropdown-item" href="/authors">Autores</a></li> 
                                    <li><a class="dropdown-item" href="/themes">Temas</a></li> 
                                    <li><a class="dropdown-item" href="/editorials">Editoriales</a></li>                                   
                                </ul>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    Juegos
                                </a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="#">Puzzle Deslizante</a></li>
                                    <li><a class="dropdown-item" href="/hundirlaflota">Hundir la Flota</a></li>
                                    <li><a class="dropdown-item" href="#">3 en Raya</a></li>
                                </ul>
                            </li>                            
                        </ul>
                    </div>
                </div>
            </nav>

        @yield('content')

        </div>
    </body>
</html>