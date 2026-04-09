<?php

 

$conexion = new mysqli("localhost","root","","credimaxmca");

 

if($conexion->connect_error){

    die("Error de conexion: " . $conexion->connect_error);

}

 

$cedula = $_POST['cedula'];

 

$sql = "DELETE FROM clientes WHERE cedula='$cedula'";

 

if($conexion->query($sql) === TRUE){

    echo "Registro eliminado correctamente";

}else{

    echo "Error al eliminar: " . $conexion->error;

}

 

$conexion->close();

 

?>