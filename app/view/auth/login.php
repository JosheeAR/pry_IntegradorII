
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body{
            background: linear-gradient(135deg,#0d6efd,#0a58ca);
            min-height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
        }

        .login-card{
            width:100%;
            max-width:420px;
            border:none;
            border-radius:20px;
            overflow:hidden;
        }

        .logo{
            font-size:60px;
            color:#0d6efd;
        }

        .btn-login{
            width:100%;
            border-radius:10px;
        }

        .form-control{
            height:48px;
        }

        a{
            text-decoration:none;
        }
    </style>
</head>

<body>

<div class="card shadow-lg login-card">

    <div class="card-body p-5">

        <div class="text-center mb-4">

            <i class="bi bi-bicycle logo"></i>

            <h2 class="fw-bold mt-3">
                LaBicitienda
            </h2>

            <p class="text-muted">
                Inicia sesión para continuar
            </p>

        </div>

        <form action="../../controllers/AuthController.php" method="POST">

            <!-- Usuario -->

            <div class="mb-3">

                <label class="form-label">
                    Nombre de usuario
                </label>

                <div class="input-group">

                    <span class="input-group-text">
                        <i class="bi bi-person-fill"></i>
                    </span>

                    <input
                        type="text"
                        name="usuario"
                        class="form-control"
                        placeholder="Ingrese su usuario"
                        required>

                </div>

            </div>

            <!-- Contraseña -->

            <div class="mb-3">

                <label class="form-label">
                    Contraseña
                </label>

                <div class="input-group">

                    <span class="input-group-text">
                        <i class="bi bi-lock-fill"></i>
                    </span>

                    <input
                        type="password"
                        name="password"
                        id="password"
                        class="form-control"
                        placeholder="Ingrese su contraseña"
                        required>

                    <button
                        type="button"
                        class="btn btn-outline-secondary"
                        onclick="mostrarPassword()">

                        <i id="icono" class="bi bi-eye"></i>

                    </button>

                </div>

            </div>

            <div class="d-flex justify-content-between mb-4">

                <div class="form-check">

                    <input
                        class="form-check-input"
                        type="checkbox"
                        id="recordar">

                    <label class="form-check-label" for="recordar">
                        Recordarme
                    </label>

                </div>

                <a href="#">
                    ¿Olvidaste tu contraseña?
                </a>

            </div>

            <button
                type="submit"
                class="btn btn-primary btn-login">

                <i class="bi bi-box-arrow-in-right"></i>

                Iniciar Sesión

            </button>

        </form>

        <hr>

        <div class="text-center">

            ¿No tienes una cuenta?

            <a href="registro.php">
                Regístrate aquí
            </a>

        </div>

    </div>

</div>

<script>

function mostrarPassword(){

    let password=document.getElementById("password");
    let icono=document.getElementById("icono");

    if(password.type==="password"){

        password.type="text";
        icono.classList.remove("bi-eye");
        icono.classList.add("bi-eye-slash");

    }else{

        password.type="password";
        icono.classList.remove("bi-eye-slash");
        icono.classList.add("bi-eye");

    }

}

</script>

</body>
</html>
```
