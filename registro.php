<?php
// Conexión a la base de datos
$conexion = new mysqli("localhost", "root", "", "empresa");

// Verificar conexión
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Obtener la cédula enviada desde el formulario
$cedula = $_POST['cedula'];

// Consulta segura con prepared statement
$sql = "SELECT nombre, direccion, telefono, edad, profesion 
        FROM clientes 
        WHERE cedula = ?";

$stmt = $conexion->prepare($sql);
$stmt->bind_param("s", $cedula);
$stmt->execute();
$resultado = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultado de Búsqueda</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
            text-align: center;
        }
        table {
            margin: 20px auto;
            border-collapse: collapse;
            width: 70%;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 10px;
        }
        th {
            background-color: #007BFF;
            color: white;
        }
        .btn {
            display: inline-block;
            margin-top: 15px;
            padding: 8px 15px;
            background-color: #007BFF;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
    </style>
</head>
<body>

<h2>Resultado de la Consulta</h2>

<?php
if ($resultado->num_rows > 0) {
    echo "<table>";
    echo "<tr>
            <th>Nombre</th>
            <th>Dirección</th>
            <th>Teléfono</th>
            <th>Edad</th>
            <th>Profesión</th>
          </tr>";

    while($fila = $resultado->fetch_assoc()) {
        echo "<tr>
                <td>".$fila["nombre"]."</td>
                <td>".$fila["direccion"]."</td>
                <td>".$fila["telefono"]."</td>
                <td>".$fila["edad"]."</td>
                <td>".$fila["profesion"]."</td>
              </tr>";
    }

    echo "</table>";
} else {
    echo "<p>No se encontró ningún cliente con esa cédula.</p>";
}

$stmt->close();
$conexion->close();
?>

<br>
<a href="index.html" class="btn">Nueva Consulta</a>

</body>
</html>