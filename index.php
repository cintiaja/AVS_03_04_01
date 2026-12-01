<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de productos</title>
    <link rel="stylesheet" href="styless.css">

    <style>
.contenedor {
    display: flex;
    justify-content: center;
    align-items: center;
    height: 50vh;
}
    </style>
</head>
<body>
    <main class="contenedor">
        <div>
    <h1>Gestión de productos</h1>
    <ul>
        <button onclick="window.location.href='ProductoInsertar.php'">Insertar producto</button>
        <br>
        <br>
        <button onclick="window.location.href='ProductoLista.php'">Ver lista de productos</button>
    </ul>
    </div>
</main>
</body>
</html>