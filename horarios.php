<?php
// date_default_timezone_set('Europe/Madrid');
// $horaActual=date('H:i');

$aulas = [
    101 => ['ID_Aula' => 101, 'Descripción' => 'Aula de Informática 1'],
    102 => ['ID_Aula' => 102, 'Descripción' => 'Laboratorio de Química'],
    103 => ['ID_Aula' => 103, 'Descripción' => 'Salón de Actos'],
    104 => ['ID_Aula' => 104, 'Descripción' => 'Aula de Dibujo Técnico'],
];

$horarios = [
    1 => ['ID_Horario' => 1, 'ID_Profesor' => 10, 'ID_Aula' => 101, 'ID_Curso' => 1, 'Horas' => '08:30-14:30'],
    2 => ['ID_Horario' => 2, 'ID_Profesor' => 11, 'ID_Aula' => 104, 'ID_Curso' => 2, 'Horas' => '09:00-14:00'],
    3 => ['ID_Horario' => 3, 'ID_Profesor' => 12, 'ID_Aula' => 102, 'ID_Curso' => 3, 'Horas' => '08:15-13:15'],
    4 => ['ID_Horario' => 4, 'ID_Profesor' => 10, 'ID_Aula' => 103, 'ID_Curso' => 1, 'Horas' => '15:30-18:30'],
    5 => ['ID_Horario' => 5, 'ID_Profesor' => 11, 'ID_Aula' => 101, 'ID_Curso' => 2, 'Horas' => '16:00-19:00'],
    6 => ['ID_Horario' => 6, 'ID_Profesor' => 12, 'ID_Aula' => 104, 'ID_Curso' => 3, 'Horas' => '11:30-14:00'],
    7 => ['ID_Horario' => 7, 'ID_Profesor' => 10, 'ID_Aula' => 102, 'ID_Curso' => 2, 'Horas' => '10:00-12:30'],
    8 => ['ID_Horario' => 8, 'ID_Profesor' => 11, 'ID_Aula' => 103, 'ID_Curso' => 1, 'Horas' => '12:00-14:00'],
];

$status = [
    1 => ['ID_Horario' => 1, 'ID_Aula' => 101, 'Estado' => 'Ocupado'],
];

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
		<form action="" method="post">
			<label for="time">Elige un aula y su hora:</label><br><br>
			<select name="aula" id="aula" onchange="this.form.submit()">
				<option value="" selected>Seleccionar aula</option>
				<?php foreach($aulas as $a) { ?>
					<option value="<?php echo htmlspecialchars($a['ID_Aula']); ?>" <?php echo ($aulaElegida == $a['ID_Aula']) ? 'selected' : ''; ?>>
					<?php echo htmlspecialchars($a['ID_Aula'].' - '.$a['Descripción']); ?>
				<?php } ?></option>
			</select>
			<select name="horario" id="horario">
				<option selected>Seleccionar horario</option>
				<?php if ($aulaElegida !== '') { ?>
				<?php foreach($horarios as $h) { ?>
				<?php
					$ocupado = false;
					foreach($status as $s) {
						if($s['ID_Horario'] == $h['ID_Horario'] && $s['ID_Aula'] == $h['ID_Aula'] && $s['Estado'] === 'Ocupado'){
							$ocupado = true;
							break;
						}
					}
					if (($aulaElegida === '' || $h['ID_Aula'] == $aulaElegida) && !$ocupado){ ?>
					<option value="<?php echo htmlspecialchars($h['Horas']); ?>" <?php echo ($horarioElegido === $h['Horas']) ? 'selected' : ''; ?>>
					<?php echo htmlspecialchars($h['Horas']); ?>
					</option>
					<?php } ?>
				<?php } ?>
			<?php } ?>
			</select><br><br>
			<input type="submit" value="Enviar">
		</form><br>
		<a href="..">Volver</a>
	</body>
</html>
