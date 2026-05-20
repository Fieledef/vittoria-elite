<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Panel de Administración</title>
    <link rel="stylesheet" href="../css/styles.css">
<link rel="stylesheet" href="../css/clientes.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>

<body>
<?php include("../includes/header.php"); ?>

<?php include("../includes/nav.php"); ?>




        <!-- CONTENIDO -->

        <main class="contenido">

            <!-- HEADER -->

            <section class="header">

                <div class="header-texto">
                    <h1>Panel de Administración</h1>
                    <p>Gestiona usuarios y controla el sistema desde un solo lugar.</p>
                </div>

                <div class="admin-user">

                    <div class="admin-img">
                        <i class="fa-solid fa-user-shield"></i>
                    </div>

                    <div>
                        <strong></strong>
                        <p></p>
                    </div>

                </div>

            </section>

            <!-- ESTADISTICAS -->

            <section class="estadisticas">

                <div class="card azul">
                    <p>Total Usuarios</p>
                    <h2>0</h2>
                </div>

                <div class="card verde">
                    <p>Usuarios Activos</p>
                    <h2>0</h2>
                </div>

                <div class="card rojo">
                    <p>Usuarios Bloqueados</p>
                    <h2>0</h2>
                </div>

                <div class="card naranja">
                    <p>Solicitudes Nuevas</p>
                    <h2>0</h2>
                </div>

            </section>

            <!-- GRID -->

            <section class="grid">

                <!-- TABLA -->

                <div class="usuarios">

                    <div class="titulo">
                        <h2>Usuarios Registrados</h2>

                        <button class="btn">
                        Ver Todos
                    </button>
                    </div>

                    <table>

                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Correo</th>
                                <th>Rol</th>
                                <th>Estado</th>
                            </tr>
                        </thead>

                        <tbody>
                        </tbody>

                    </table>

                </div>

                <!-- FORMULARIO -->

                <div class="formulario">

                    <h2>Crear Usuario</h2>

                    <form>

                        <div class="input-box">
                            <label>Nombre completo</label>

                            <input type="text" name="nombre" placeholder="Ingrese el nombre">
                        </div>

                        <div class="input-box">
                            <label>Correo electrónico</label>

                            <input type="email" name="correo" placeholder="Ingrese el correo">
                        </div>

                        <div class="input-box">
                            <label>Contraseña</label>

                            <input type="password" name="password" placeholder="Ingrese la contraseña">
                        </div>

                        <div class="input-box">
                            <label>Rol</label>

                            <select name="rol">
                            <option>Administrador</option>
                            <option>Moderador</option>
                            <option>Usuario</option>
                        </select>
                        </div>

                        <button class="btn-crear">
                        Crear Usuario
                    </button>

                    </form>

                    <div class="alerta">
                        <i class="fa-solid fa-circle-info"></i> Los nuevos usuarios recibirán acceso automáticamente al sistema.
                    </div>

                </div>

            </section>

        </main>

    </div>
<?php include("../includes/footer.php"); ?>
</body>

</html>