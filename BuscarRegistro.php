<?php
//include("conexionfinal.php");
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "credimaxmca";




$conexion=mysqli_connect($servername,$username,$password)or die("Error en la conexion");


//$conexion=mysqli_connect("localhost","root","")or die("No hay conexion ok");
//$bd=mysqli_select_db($conexion,"biblioteca") or die ("No existe la base de datos ");
//$mysqli = new mysqli("localhost", "root", "", "biblioteca");
//$mysqli->set_charset("utf8");

$cedula=$_GET['cedula'];
mysqli_select_db($conexion,$dbname)or die("Error al conectar credimaxmca");
$registros=$conexion->query("SELECT * FROM clientes WHERE Cedula='$cedula'");

$conexion->set_charset("utf8");
 while($f = $registros->fetch_object()){

   echo "<tr>
                    <td>".$f->Cedula."</td>
                    <td>".$f->Nombre."</td>
                    <td>".$f->Edad."</td>
                    <td>".$f->Ciudad."</td>
                    <td>".$f->Correo."</td>
                    <td>".$f->Telefono."</td>
                  </tr>";
        }
    

    
//$registro = $conexion->query($registros);
//$row = $registros->fetch_array(MYSQLI_ASSOC);


?>