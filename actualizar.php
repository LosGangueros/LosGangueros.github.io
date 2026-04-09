<?php
$Cedula= $_POST ['Cedula'];
$Nombre= $_POST ['Nombre'];
$Edad= $_POST ['Edad'];
$Ciudad= $_POST ['Ciudad'];
$Correo= $_POST ['Correo'];
$Telefono= $_POST ['Telefono'];

/* MySQL Conexion*/
$link=mysqli_connect("localhost","root","","credimaxmca");

 
    // Chequea coneccion
    if($link === false){
        die("ERROR: No pudo conectarse con la DB. " . mysqli_connect_error());
    }
    // Ejecuta la actualizacion del registro
    $sql ="update clientes set  Cedula='$Cedula', Nombre='$Nombre', Edad='$Edad', Ciudad='$Ciudad', Correo='$Correo', Telefono='$Telefono' where Cedula=$Cedula";
    if(mysqli_query($link, $sql)){

        echo "Registro actualizado.";
    } else {
        echo "ERROR: No se ejecuto $sql. " . mysqli_error($link);
    }
    // Cierra la conexion
    mysqli_close($link);
?>





     
