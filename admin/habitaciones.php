<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reserva de habitaciones</title>
    <link rel="stylesheet" href="../css/styles.css">
<link rel="stylesheet" href="../css/habitaciones.css">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>

<body>
    <?php include("../includes/header.php"); ?>

<?php include("../includes/nav.php"); ?>
    <main class="panel">

        <!-- PORTADA -->
        <div class="portada">

            <div class="portada-texto">

                <span class="etiqueta">
                Panel interno del hotel
            </span>

                <h1>
                    Gestión de Habitaciones
                </h1>

                <p>
                    Mantén organizadas las habitaciones del hotel y supervisa su disponibilidad en tiempo real. <br> Sus comodidades son nuestra prioridad.
                </p>

            </div>

        </div>

        <!-- TARJETAS -->
        <div class="tarjetas">

            <div class="tarjeta disponible">

                <h2>0</h2>
                <p>Disponibles</p>

            </div>

            <div class="tarjeta ocupada">

                <h2>0</h2>
                <p>Ocupadas</p>

            </div>

            <div class="tarjeta limpieza">

                <h2>0</h2>
                <p>En limpieza</p>

            </div>

            <div class="tarjeta mantenimiento">

                <h2>0</h2>
                <p>Mantenimiento</p>

            </div>

        </div>

        <!-- RESERVAS -->
        <div class="reservas">

            <div class="reservas-titulo">

                <h2>
                    <i class="fa-solid fa-calendar-check"></i> Reservas Recibidas
                </h2>

                <p>
                    Este apartado recibirá automáticamente las reservas realizadas desde el sistema de reservas.
                </p>

            </div>

            <table>

                <thead>

                    <tr>

                        <th>Cliente</th>
                        <th>Habitación</th>
                        <th>Ingreso</th>
                        <th>Salida</th>
                        <th>Estado</th>

                    </tr>

                </thead>
            </table>

        </div>

        <!-- ALERTA -->
        <div class="alerta">

            <i class="fa-solid fa-triangle-exclamation"></i>

            <p>
                La habitación B del piso 2 se encuentra actualmente en limpieza.
            </p>

        </div>

        <!-- HABITACIONES -->
        <div class="habitaciones">

            <!-- PISO 1 -->
            <div class="habitacion">

                <div class="habitacion-texto">

                    <h2>Piso 1</h2>

                    <p>
                        Administración de habitaciones del piso 1
                    </p>

                </div>

                <div class="habitacion-opciones">

                    <select name="habitacion1" class="habitacion-select">
                </select>

                    <select name="estado1" class="estado disponible-select">
                </select>

                </div>

            </div>

            <!-- PISO 2 -->
            <div class="habitacion">

                <div class="habitacion-texto">

                    <h2>Piso 2</h2>

                    <p>
                        Administración de habitaciones del piso 2
                    </p>

                </div>

                <div class="habitacion-opciones">

                    <select name="habitacion2" class="habitacion-select">
                </select>

                    <select name="estado2" class="estado limpieza-select">
                </select>

                </div>

            </div>

            <!-- PISO 3 -->
            <div class="habitacion">

                <div class="habitacion-texto">

                    <h2>Piso 3</h2>

                    <p>
                        Administración de habitaciones del piso 3
                    </p>

                </div>

                <div class="habitacion-opciones">

                    <select name="habitacion3" class="habitacion-select">
                </select>

                    <select name="estado3" class="estado ocupada-select">
                </select>

                </div>

            </div>

            <!-- PISO 4 -->
            <div class="habitacion">

                <div class="habitacion-texto">

                    <h2>Piso 4</h2>

                    <p>
                        Administración de habitaciones del piso 4
                    </p>

                </div>

                <div class="habitacion-opciones">

                    <select name="habitacion4" class="habitacion-select">
                </select>

                    <select name="estado4" class="estado mantenimiento-select">
                </select>

                </div>

            </div>

        </div>

        <!-- TABLA -->
        <div class="tabla">

            <div class="tabla-titulo">

                <h2>
                    <i class="fa-solid fa-bed"></i> Estado General de Habitaciones
                </h2>

            </div>

            <table>

                <thead>

                    <tr>

                        <th>Piso</th>
                        <th>Habitación</th>
                        <th>Estado</th>

                    </tr>

                </thead>

                <tbody>
                </tbody>

            </table>

        </div>

    </main>
<?php include("../includes/footer.php"); ?>
</body>

</html>