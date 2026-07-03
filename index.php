<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>BikeStore</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="assets/css/style.css">

</head>

<body>


<!-- ================= NAVBAR ================= -->

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow">

<div class="container">

<a class="navbar-brand fw-bold" href="#">
    <i class="bi bi-bicycle"></i> LaBicitienda
</a>

<button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu">

<span class="navbar-toggler-icon"></span>

</button>

<div class="collapse navbar-collapse" id="menu">

<ul class="navbar-nav mx-auto">

<li class="nav-item">
<a class="nav-link active" href="#">Inicio</a>
</li>

<li class="nav-item">
<a class="nav-link" href="#">Bicicletas</a>
</li>

<li class="nav-item">
<a class="nav-link" href="#">Repuestos</a>
</li>

<li class="nav-item">
<a class="nav-link" href="#">Accesorios</a>
</li>

<li class="nav-item">
<a class="nav-link" href="#">Ofertas</a>
</li>

<li class="nav-item">
<a class="nav-link" href="#">Contacto</a>
</li>

</ul>


<form class="d-flex me-3">

<input class="form-control" type="search" placeholder="Buscar">

</form>

<a href="carrito.php" class="btn btn-outline-light me-2">

<i class="bi bi-cart3"></i>

</a>

<a href="login.php" class="btn btn-outline-info me-2">

Login

</a>

<a href="registro.php" class="btn btn-info">

Registro

</a>

</div>

</div>

</nav>



<!-- ================= HERO ================= -->

<section class="bg-light py-5">

<div class="container">

<div class="row align-items-center">

<div class="col-lg-6">

<h1 class="display-4 fw-bold">

Encuentra la bicicleta perfecta

</h1>

<p class="lead">

Las mejores bicicletas de montaña, ruta, urbanas y eléctricas.

Además contamos con repuestos y accesorios originales.

</p>

<a href="#" class="btn btn-primary btn-lg me-3">

Comprar Bicicletas

</a>

<a href="#" class="btn btn-outline-primary btn-lg">

Ver Repuestos

</a>

</div>

<div class="col-lg-6 text-center">

<img src="assets/img/hero-bike.png"
class="img-fluid"
alt="Bicicleta">

</div>

</div>

</div>

</section>



<!-- ================= CATEGORIAS ================= -->

<section class="container py-5">

<h2 class="text-center mb-5">

Categorías

</h2>

<div class="row g-4">

<div class="col-md-3">

<div class="card text-center shadow h-100">

<div class="card-body">

<i class="bi bi-bicycle display-3 text-primary"></i>

<h4 class="mt-3">

MTB

</h4>

<p>

Bicicletas de montaña.

</p>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card text-center shadow h-100">

<div class="card-body">

<i class="bi bi-lightning-charge-fill display-3 text-warning"></i>

<h4 class="mt-3">

Eléctricas

</h4>

<p>

Mayor potencia y autonomía.

</p>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card text-center shadow h-100">

<div class="card-body">

<i class="bi bi-gear-fill display-3 text-success"></i>

<h4 class="mt-3">

Repuestos

</h4>

<p>

Todo tipo de piezas.

</p>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card text-center shadow h-100">

<div class="card-body">

<i class="bi bi-shield-check display-3 text-danger"></i>

<h4 class="mt-3">

Accesorios

</h4>

<p>

Cascos, guantes, luces y más.

</p>

</div>

</div>

</div>

</div>

</section>



<!-- ================= PRODUCTOS ================= -->

<section class="bg-light py-5">

<div class="container">

<h2 class="text-center mb-5">

Productos Destacados

</h2>

<div class="row g-4">

<?php

for($i=1;$i<=4;$i++){

?>

<div class="col-lg-3 col-md-6">

<div class="card shadow">

<img src="assets/img/producto.jpg" class="card-img-top">

<div class="card-body">

<h5>

Mountain Bike XTR

</h5>

<p class="text-primary fw-bold">

S/. 2,499

</p>

<p>

<i class="bi bi-star-fill text-warning"></i>
<i class="bi bi-star-fill text-warning"></i>
<i class="bi bi-star-fill text-warning"></i>
<i class="bi bi-star-fill text-warning"></i>
<i class="bi bi-star-fill text-warning"></i>

</p>

<a href="#" class="btn btn-primary w-100">

Agregar al carrito

</a>

</div>

</div>

</div>

<?php

}

?>

</div>

</div>

</section>



<!-- ================= BENEFICIOS ================= -->

<section class="container py-5">

<div class="row text-center">

<div class="col-md-3">

<i class="bi bi-truck display-3 text-primary"></i>

<h4>

Envíos rápidos

</h4>

</div>

<div class="col-md-3">

<i class="bi bi-credit-card display-3 text-success"></i>

<h4>

Pago Seguro

</h4>

</div>

<div class="col-md-3">

<i class="bi bi-award display-3 text-warning"></i>

<h4>

Garantía

</h4>

</div>

<div class="col-md-3">

<i class="bi bi-headset display-3 text-danger"></i>

<h4>

Soporte 24/7

</h4>

</div>

</div>

</section>



<!-- ================= PROMOCION ================= -->

<section class="bg-primary text-white py-5">

<div class="container text-center">

<h2>

Hasta 30% de descuento

</h2>

<p>

Solo por tiempo limitado.

</p>

<a href="#" class="btn btn-light btn-lg">

Comprar ahora

</a>

</div>

</section>



<!-- ================= FOOTER ================= -->

<footer class="bg-dark text-white py-4">

<div class="container">

<div class="row">

<div class="col-md-4">

<h4>

BikeStore

</h4>

<p>

Las mejores bicicletas del país.

</p>

</div>

<div class="col-md-4">

<h5>

Enlaces

</h5>

<ul class="list-unstyled">

<li><a href="#" class="text-white">Inicio</a></li>

<li><a href="#" class="text-white">Productos</a></li>

<li><a href="#" class="text-white">Contacto</a></li>

</ul>

</div>

<div class="col-md-4">

<h5>

Síguenos

</h5>

<i class="bi bi-facebook fs-3 me-2"></i>

<i class="bi bi-instagram fs-3 me-2"></i>

<i class="bi bi-whatsapp fs-3"></i>

</div>

</div>

<hr>

<p class="text-center">

© 2026 BikeStore - Todos los derechos reservados

</p>

</div>

</footer>



<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>