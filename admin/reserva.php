<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservas Hotel</title>
    <link rel="stylesheet" href="../css/styles.css">

    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body>
<?php include("../includes/header.php"); ?>

<?php include("../includes/nav.php"); ?>
    <main class="panel">
    <h2>1. Registrar Reserva</h2>
    
    <form class="form-reservas">
        <div class="form-grid">
            <div class="form-group">
                <label for="cliente">Cliente:</label>
                <select id="cliente">
                </select>
            </div>

            <div class="form-group">
                <label for="habitacion">Habitación:</label>
                <select id="habitacion">
                </select>
            </div>

            <div class="form-group">
                <label for="ingreso">Fecha de Ingreso:</label>
                <input type="date" id="ingreso">
            </div>

            <div class="form-group">
                <label for="salida">Fecha de Salida:</label>
                <input type="date" id="salida">
            </div>

            <div class="form-group">
                <label for="estado">Estado:</label>
                <select id="estado">
                </select>
            </div>
        </div>
        <div class="form-group">
    <label for="huespedes">Número de huéspedes:</label>
    <input type="number" id="huespedes" name="num_huespedes" min="1" max="4">
</div>

        <div class="form-botones">
            <button type="submit" class="btn btn-registrar">Registrar</button>
            <button type="button" class="btn btn-editar">Editar</button>
            <button type="button" class="btn btn-cancelar">Cancelar</button>
        </div>
    </form>

    <h2>2. Disponibilidad de Habitaciones</h2>
    <div class="tabla-contenedor">
        <table class="tabla-datos">
            <thead>
                <tr>
                    <th>Habitación</th>
                    <th>Tipo</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
            </tbody>
        </table>
    </div>

    <h2>3. Reservas Activas</h2>
    <div class="tabla-contenedor">
        <table class="tabla-datos">
            <thead>
                <tr>
                    <th>Cliente</th>
                    <th>Habitación</th>
                    <th>Ingreso</th>
                    <th>Salida</th>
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
