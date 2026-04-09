<?php
$server="localhost";
$username="root";
$password="";
$dbname="credimaxmca";

$conn=new mysqli($server,$username,$password,$dbname);
if($conn->connect_error) {
    die("Conexion Fallida".$conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD']=='POST'){


$nombre = $_POST['nombre'];
$password = $_POST['password'];

$stmt =$conn->prepare("SELECT * from sesion where nombre =?");
$stmt->bind_param("s",$nombre);
$stmt->execute();
$result = $stmt->get_result();
$user= $result ->fetch_assoc();

}

if($password === $user['password'] && $nombre === $user['nombre']){
    echo "Bienvenidos a la Aplicacion PC && System";
     header("location: index.html");
     
}else{
    
     echo "Favor volver a conectarte";
     echo "<script>
     alert('Intentar Nuevamente Conectarte');
     //window.location= 'url.php'
</script>";
     
}