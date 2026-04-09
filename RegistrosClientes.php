<html>
<body>
<?php
$connect=mysqli_connect("localhost","root","","credimaxmca");
if ($connect) {
		echo "conexion exitosa. <br />";
		
		$cedula= $_POST ['Cedula'];
		$nombre= $_POST ['Nombre'];
		$edad= $_POST ['Edad'];
		$ciudad= $_POST ['Ciudad'];
		$correo= $_POST ['Correo'];
		$telefono= $_POST ['Telefono'];



  		$consulta="insert into clientes values ('$$cedula','$nombre','$edad','$ciudad','$correo','$telefono')";

		$resultado=mysqli_query($connect,$consulta);

		if ($resultado) {
			echo "Datos Almacenados. <br />";
		}
		else {
			echo "error en la ejecuci�n de la consulta. <br />";
		}

		if (mysqli_close($connect)){
			echo "desconexion realizada. <br />";
		}
		else {
			echo "error en la desconexi�n";
		}
}
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "credimaxmca";
function mostrarDatos ($resultados) {
if ($resultados !=NULL) {
echo "Cedula".$resultados['Cedula']."<br/> ";
echo "Nombre: ".$resultados['Nombre']."<br/>";
echo "Edad".$resultados['Edad']."<br/> ";
echo "Ciudad".$resultados['Ciudad']."<br/> ";
echo "Correo".$resultados['Correo']."<br/> ";
echo "Telefono: ".$resultados['Telefono']."<br/>";	


echo "**********************************<br/>";}
else {echo "<br/>No hay m�s datos!!! <br/>";}
}
$link = mysqli_connect($servername,$username,$password);
mysqli_select_db($link, $dbname);
$tildes = $link->query("SET NAMES 'utf8'"); //Para que se muestren las tildes correctamente
$result = mysqli_query($link, "SELECT * FROM clientes");
while ($fila = mysqli_fetch_array($result)){
mostrarDatos($fila);
}
mysqli_free_result($result);
mysqli_close($link);




?>
<br><br>
<a href="http://localhost/programacion%20web/RegistroClientes.htm">DEVOLVER A EL FORMULARIO </a>
<body/>
<html/>
