<?php

require_once __DIR__ . '/php/datos.php';

date_default_timezone_set('Europe/Madrid');
$fechaActual = date('Y-m-d');

$fechaElegida = $_POST['fecha'] ?? '';
$aulaElegida = $_POST['aula'] ?? '';
$horarioElegido = $_POST['horario'] ?? '';
?>
<!DOCTYPE html>
<html lang="es">
	<head>
		<meta charset="UTF-8">
		<title>Ver aulas</title>
	</head>
	<body>
		<h2>RESERVAR AULAS LIBRES</h2>
		<form method="post">
			<label>Elige un día del calendario</label><br><br>
			<input type="date" id="fecha" name="fecha" value="<?php echo htmlspecialchars($fechaElegida); ?>" onchange="this.form.submit()"><br><br>
			<label for="time">Elige un aula y su hora:</label><br><br>
			<select name="aula" id="aula" onchange="this.form.submit()">
				<option value="" selected>Seleccionar aula</option>
				<?php foreach($aulas as $a) { ?>
					<option value="<?php echo htmlspecialchars($a['ID_Aula']); ?>" <?php echo ($aulaElegida == $a['ID_Aula']) ? 'selected' : ''; ?>>
					<?php echo htmlspecialchars($a['ID_Aula'].' - '.$a['Descripción']); ?>
				<?php } ?></option>
			</select>
			<select name="horario" id="horario">
				<option value="">Seleccionar horario</option>
				<?php if ($aulaElegida !== '') { ?>
				<?php foreach($horarios as $h) { ?>
				<?php
					$ocupado = false;
					foreach($status as $s) {
						if($s['ID_Horario'] == $h['ID_Horario'] && $s['ID_Aula'] == $h['ID_Aula'] && $s['Fecha'] === $fechaElegida && $s['Estado'] === 'Ocupado'){
							$ocupado = true;
							break;
						}
					}
					if (($aulaElegida === '' || $h['ID_Aula'] == $aulaElegida) && !$ocupado){ ?>
					<option value="<?php echo htmlspecialchars($h['ID_Horario']); ?>" <?php echo ($horarioElegido === $h['Horas']) ? 'selected' : ''; ?>>
					<?php echo htmlspecialchars($h['Horas']); ?>
					</option>
					<?php } ?>
				<?php } ?>
			<?php } ?>
			</select><br><br>
			<input type="submit" formaction="php/envioDatos.php" value="Enviar">
		</form><br>
		<a href="calendario.php">Volver</a>
	</body>
</html>
