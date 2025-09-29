<?php
session_start();
$conn=new mysqli("localhost", "root", "", "ecoconecta");
if($conn->connect_error){die("Error: ".$conn->connect_error);}

if(!isset($_SESSION["usuario"])){
    header("Location: login.php");
    exit();
}

//obtener lista de talleres
$talleres=$conn->query("SELECT*FROM talleres ORDER BY fecha ASC");

//hacer reserva
if($_SERVER["REQUEST_METHOD"]=="POST"){
    $usuario_id = $_SESSION["usuario_id"]; //guardado en login
    $taller_id = $_POST["taller_id"];

    //comprobar si quedan plazas
    $check=$conn->query("SELECT plazas FROM talleres WHERE id=$taller_id");
    $row = $check->fetch_assoc();

    if($row["plazas"]>0){
        //insertar reserva
        $conn->query("INSERT INTO reservas ('usuario_id', 'taller_id') VALUES ('$usuario_id', '$taller_id')");
        //restar una plaza
        $conn->query("UPDATE talleres SET plazas=plazas-1 WHERE id=$taller_id");
        $mensaje = "Reserva realizada con éxito.";
        header("Location: talleres.php");
        exit();
    } else{
        $mensaje = "Lo sentimos, no quedan plazas disponibles.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>Talleres - EcoConecta</title>
        <link rel="stylesheet" href="index.css">
    </head>
    <body>
        <header>
           <?php include 'header.php'; ?>
        </header>
        <main>
            <h1>Talleres disponibles</h1>
            <?php if(isset($mensaje)) echo "<p style='color:red'>$mensaje</p>"; ?>
            <div class="talleres-container">
                <?php while($row=$talleres->fetch_assoc()): ?>
                    <div class ="taller">
                <h3><?=htmlspecialchars($row["titulo"])?></h3>
                <p><?=htmlspecialchars($row["descripcion"])?></p>

                <?php if($row["plazas"]>0): ?>
                    <form method="post">
                        <input type="hidden" name="taller_id" value="<?=$row["id"]?>">
                        <button type="submit">Reservar plaza</button>
                    </form>
                <?php else: ?>
                    <p style="color:red">No quedan plazas disponibles</p>
                <?php endif; ?>
            </div>
            <?php endwhile; ?>
                </div>
        </main>
    </body>
    </html>