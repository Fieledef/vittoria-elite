<?php
$pagina_actual = basename($_SERVER['PHP_SELF']);
?>
<aside class="sidebar">
    <nav class="menu">
        <a href="clientes.php" class="<?php echo $pagina_actual == 'clientes.php' ? 'activo' : ''; ?>">
            <i class="fa-solid fa-users"></i>
            <span>Clientes</span>
        </a>

        <a href="habitaciones.php" class="<?php echo $pagina_actual == 'habitaciones.php' ? 'activo' : ''; ?>">
            <i class="fa-solid fa-bed"></i>
            <span>Habitaciones</span>
        </a>

        <a href="reserva.php" class="<?php echo $pagina_actual == 'reserva.php' ? 'activo' : ''; ?>">
            <i class="fa-solid fa-calendar-check"></i>
            <span>Reservas</span>
        </a>
    </nav>
</aside>


