<?php
date_default_timezone_set('Europe/Madrid');
require_once __DIR__ .'/php/datos.php';

$eventosCalendario = [];
$fechaBase = date('Y-m-d');

foreach($status as $s) {
	if($s['Estado'] !== 'Ocupado') {
		continue;
	}

	$horario = $horarios[$s['ID_Horario']] ?? null;
	$aula = $aulas[$s['ID_Aula']] ?? null;

	if($horario && $aula) {
		[$horaInicio, $horaFin] = explode('-',$horario['Horas']);

		$eventosCalendario[] = [
			'title' => $aula['ID_Aula'].' - '.$aula['Descripción'],
			'start' => $s['Fecha'].'T'.$horaInicio.':00',
			'end' => $s['Fecha'].'T'.$horaFin.':00',
			'color' => '#d9534f'
		];
	}
}
?>
<!DOCTYPE html>
	<head>
		<meta charset="UTF-8">
		<title>Horario 2026-2027</title>
		<!--<script src="https://jsdelivr.net"></script>-->
		<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js"></script>
		<style>
			body {
				margin: 0 auto;
			}

			#cabecera {
				text-align: center;
			}

			#cuerpo {
				display: flex;
				margin: 0 auto;
			}

			#pie {
				text-align: center;
			}

			td {
				padding: 20px;
			}
			#add-res {
				text-align: center;
			}
		</style>
	</head>
	<body>
		<div id="calendar" style="max-width: 900px; margin: 40px auto;"></div>
			<div id="add-res">
				<a href="horarios.php">Crear reserva</a>
			</div>
		<div id="pie"></div>
	<script>
	    document.addEventListener('DOMContentLoaded', function() {
      const calendarEl = document.getElementById('calendar');

      const calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth', // Vista mensual
        locale: 'es',                // Textos en español
        headerToolbar: {
          left: 'prev,next today',
          center: 'title',
          right: 'dayGridMonth,timeGridWeek,listWeek'
        },
        events: <?php echo json_encode($eventosCalendario); ?>
      });

      calendar.render();
    });
	</script>
	</body>
</html>
