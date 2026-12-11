<?php
ini_set('display_error',1);
error_reporting(E_ALL);

require_once __DIR__ .'/datos.php'; // Carga de los vectores

$mensaje = '';
$extio = false;

if($_SERVER['REQUEST_METHOD'] === 'POST') {
	$idAula = (int)($_POST['aula'] ?? 0);
	$idHorario = (int)($_POST['horario'] ?? 0);
	$fecha = $_POST['fecha'] ?? date('Y-m-d');

	if ($idAula > 0 && $idHorario > 0 && $fecha !== '') {
		$nuevoId = empty($status) ? 1: max(array_keys($status))+1;
		$status[$nuevoId] = [
			'ID_Horario' => $idHorario,
			'ID_Aula' => $idAula,
			'Fecha' => $fecha,
			'Estado' => 'Ocupado'
		];

		$contenido = "<?php\n\n";
		$contenido .= '$aulas = '.var_export($aulas, true).";\n\n";
		$contenido .= '$horarios = '.var_export($horarios, true).";\n\n";
		$contenido .= '$status = '.var_export($status, true).";\n";

		file_put_contents(__DIR__.'/datos.php', $contenido, LOCK_EX);

		header('Location: ../index.php');
		exit;
	}
}
?>
<!DOCTYPE html>
<head>
	<meta charset="UTF-8">
	<title></title>
</head>
<body>
	<h2><?php echo $exito ? '✅ Reserva completada' : '❌ No se pudo reservar'; ?></h2>
    
    <p><?php echo $mensaje; ?></p>

    <!-- Muestra el contenido actual de $status para comprobar que se añadió la línea -->
    <?php if ($exito) { ?>
        <h3>Contenido actual de <code>$status</code>:</h3>
        <pre><?php print_r($status); ?></pre>
    <?php } ?>

    <br>
    <a href="../index.php">Ir al calendario</a>
    <a href="horarios.php">Hacer otra reserva</a>
</body>
<html>

