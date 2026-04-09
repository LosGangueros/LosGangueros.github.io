<html>
<body>
<?php
$connect=mysqli_connect("localhost","root","","credimaxmca");
if ($connect) {
		echo "conexion exitosa. <br />";
		
		$Nombre= $_POST ['Nombre'];
		$Cedula= $_POST ['Cedula'];
		$Monto= $_POST ['Monto'];
		$Plaso= $_POST ['Plaso'];
		



  		$consulta="insert into credito values ('$Nombre','$Cedula','$Monto','$Plaso')";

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

echo "Nombre: ".$resultados['Nombre']."<br/>";
echo "Cedula".$resultados['Cedula']."<br/> ";
echo "Monto".$resultados['Monto']."<br/> ";
echo "Plaso".$resultados['Plaso']."<br/> ";
	


echo "**********************************<br/>";}
else {echo "<br/>No hay m�s datos!!! <br/>";}
}
$link = mysqli_connect($servername,$username,$password);
mysqli_select_db($link, $dbname);
$tildes = $link->query("SET NAMES 'utf8'"); //Para que se muestren las tildes correctamente
$result = mysqli_query($link, "SELECT * FROM credito");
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
