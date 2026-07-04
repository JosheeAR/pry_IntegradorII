<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Usuario | BikeStore</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <link rel="stylesheet" href="../../../assets/register.css">

    

</head>

<body>

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-lg-8">

            <div class="card shadow-lg">

                <div class="card-body p-5">

                    <div class="text-center mb-4">

                        <i class="bi bi-bicycle logo"></i>

                        <h2 class="fw-bold mt-3">
                            Crear Cuenta
                        </h2>

                        <p class="text-muted">
                            Registra un nuevo usuario
                        </p>

                    </div>

                    <form action="../../controllers/AuthController.php" method="POST">

                        <div class="row">

                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    Nombres
                                </label>

                                <input
                                    type="text"
                                    name="nombre"
                                    class="form-control"
                                    required>

                            </div>

                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    Apellidos
                                </label>

                                <input
                                    type="text"
                                    name="apellido"
                                    class="form-control"
                                    required>

                            </div>

                        </div>

                        <div class="row">

                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    DNI
                                </label>

                                <input
                                    type="text"
                                    maxlength="8"
                                    name="dni"
                                    class="form-control"
                                    required>

                            </div>

                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    Teléfono
                                </label>

                                <input
                                    type="text"
                                    name="telefono"
                                    class="form-control">

                            </div>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Correo electrónico
                            </label>

                            <input
                                type="email"
                                name="correo"
                                class="form-control"
                                required>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Nombre de usuario
                            </label>

                            <input
                                type="text"
                                name="usuario"
                                class="form-control"
                                required>

                        </div>

                        <div class="row">

                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    Contraseña
                                </label>

                                <div class="input-group">

                                    <input
                                        type="password"
                                        id="password"
                                        name="password"
                                        class="form-control"
                                        required>

                                    <button
                                        type="button"
                                        class="btn btn-outline-secondary"
                                        onclick="mostrarPassword('password',this)">

                                        <i class="bi bi-eye"></i>

                                    </button>

                                </div>

                            </div>

                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    Confirmar contraseña
                                </label>

                                <div class="input-group">

                                    <input
                                        type="password"
                                        id="confirmar"
                                        class="form-control"
                                        required>

                                    <button
                                        type="button"
                                        class="btn btn-outline-secondary"
                                        onclick="mostrarPassword('confirmar',this)">

                                        <i class="bi bi-eye"></i>

                                    </button>

                                </div>

                            </div>

                        </div>

                        <div class="mb-4">

                            <label class="form-label">
                                Rol
                            </label>

                            <select
                                class="form-select"
                                name="rol">

                                <option value="Cliente">Cliente</option>
                                <option value="Administrador">Administrador</option>
                                <option value="Técnico">Técnico</option>

                            </select>

                        </div>

                        <div class="form-check mb-4">

                            <input
                                class="form-check-input"
                                type="checkbox"
                                required>

                            <label class="form-check-label">

                                Acepto los términos y condiciones.

                            </label>

                        </div>

                        <div class="d-grid">

                            <button
                                type="submit"
                                class="btn btn-success">

                                <i class="bi bi-person-plus-fill"></i>

                                Registrar Usuario

                            </button>

                        </div>

                    </form>

                    <hr>

                    <div class="text-center">

                        ¿Ya tienes una cuenta?

                        <a href="login.php">

                            Iniciar Sesión

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<script>

function mostrarPassword(id, boton){

    let input=document.getElementById(id);
    let icono=boton.querySelector("i");

    if(input.type==="password"){

        input.type="text";

        icono.classList.remove("bi-eye");
        icono.classList.add("bi-eye-slash");

    }else{

        input.type="password";

        icono.classList.remove("bi-eye-slash");
        icono.classList.add("bi-eye");

    }

}

</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>