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
    <p>Aula de Reservas</p>
    </header>
    <div class="login-contenedor">
        <h1>Acceso a la gestión de salas</h1>
        <form action="index.php" method="post">
            <div class="grupo-formulario">
            <label for="username">Usuario:</label>
            <input type="text" id="username" name="username" required>
            <br>
            </div>

            <div class="grupo-formulario">
            <label for="password">Contraseña:</label>
            <input type="password" id="password" name="password" required>
            </div>

            <div class="grupo-formulario recordar">
            <input type="checkbox" id="miCasilla" name="opcion" value="valor">
            <label for="miCasilla">Recordar mi usuario</label>
            </div>

            <div class="acciones-formulario">
            <button type="submit">Entrar</button>
            </div>
            </form>
    </div>
</body>
</html>