<?php
//conexion a la base de datos
$conn = new mysqli("localhost", "root", "", "ecoconecta");
if($conn->connect_error){
    die("Error de conexion: " . $conn->connect_error);
}

//Insertar nuevo post si se envió el formulario
if($_SERVER["REQUEST_METHOD"] == "POST") {
    $autor = $conn->real_escape_string($_POST['autor']);
    $contenido = $conn->real_escape_string($_POST['mensaje']);
    $conn->query("INSERT INTO posts (autor, mensaje) VALUES ('$autor', '$contenido')");
    header("Location: foro.php");
    exit();
}
//Obtener todos los posts
$result = $conn->query("SELECT * FROM posts ORDER BY fecha DESC");

session_start();
if(!isset($_SESSION["usuario"])){
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Foro de Discusión - EcoConecta</title>
    <link rel="stylesheet" href="index.css">
    <style>
        .foro-container{max-width: 800px; margin: auto; text-align: left;}
        .post{border: 1px solid #ccc; padding: 10px; margin-bottom: 15px; background: #fff; border-radius: 8px;}
        form{margin-top: 20px; display: flex; flex-direction: column;}
        input, textarea{margin-bottom: 10px; padding: 10px; font-size: 16px;}
        button{background: rgb(94,129, 81); color: white; padding: 10px; border: none; cursor: ponter; border-radius: 5px;}
        button:hover{background: rgb(107, 79, 42);}
    </style>
</head>
<body>
    <header>
        <?php include 'header.php'; ?>
    </header>
    <main>
        <p>Bienvenido, <?= $_SESSION["usuario"]?> | <a href="logout.php">Cerrar sesión</a></p>
        <h1>Foro EcoConecta</h1>
        <div class="foro-container">
            <?php while($row=$result->fetch_assoc()): ?>
                <div class="post">
                    <p><strong><?=htmlspecialchars($row["autor"])?></strong> (<?=htmlspecialchars($row["fecha"])?>)</p>
                    <p><?=nl2br(htmlspecialchars($row["mensaje"]))?></p>
                </div>
            <?php endwhile; ?>
            <h2>Nuevo mensaje</h2>
            <form method="post">
                <input type="text" name="autor" placeholder="Nombre" required>
                <textarea name="mensaje" placeholder="Mensaje" required></textarea>
                <button type="submit">Publicar</button>
            </form>
        </div>

    </main>
    <script src="app.js"></script>
</body>
</html>