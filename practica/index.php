<?php
session_start();

if(!isset($_SESSION['usuario'])){
    header('Location: login.php');
    exit;
}

$proximaReserva = null;
$fecha = date('Y-m-d');

if (isset($_SESSION['reservas'])) {
    foreach ($_SESSION['reservas'] as $reserva) {

        if ($reserva['usuario'] === $_SESSION['usuario'] && $reserva['fecha'] >= $fecha) {

            if ($proximaReserva === null || $reserva['fecha'] < $proximaReserva['fecha']) {
                $proximaReserva = $reserva;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aula de reservas</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="logo">
            <p>Aula de Reservas</p>
        </div>
        <div class="sesion">
            Sesión: <?php echo $_SESSION['usuario']; ?> · 
            <a href="login.php">Cerrar sesión</a>
        </div>
    </header>
    <p>Hola, <?php echo ucfirst($_SESSION['usuario']); ?></p>
    <br>
    <p>¿Qué quieres hacer?</p>
    <nav>
    <ul class="menu">
        <li><a href="salas.php">Consultar salas disponibles</a></li>
        <li><a href="mis_reservas.php">Ver mis reservas</a></li>
  </ul>
</nav>
<?php if ($proximaReserva !== null): ?>
    <p>
        Próxima reserva: <?php echo $proximaReserva['sala']; ?> · 
        <?php echo date('d/m/Y', strtotime($proximaReserva['fecha'])); ?> · 
        <?php echo $proximaReserva['hora']; ?>
    </p>
<?php else: ?>
    <p>No tienes reservas próximas</p>
<?php endif; ?>
    <br><br>
    <p>Aviso: las reservas de esta demo se conservan solo mientras dura la sesión.</p>
    <br><br>
        
</body>
</html>