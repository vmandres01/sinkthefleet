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
            

        @yield('content')

        </div>
    </body>
</html>