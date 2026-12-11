<?php

$aulas = array (
  101 => 
  array (
    'ID_Aula' => 101,
    'Descripción' => 'Aula de Informática 1',
  ),
  102 => 
  array (
    'ID_Aula' => 102,
    'Descripción' => 'Laboratorio de Química',
  ),
  103 => 
  array (
    'ID_Aula' => 103,
    'Descripción' => 'Salón de Actos',
  ),
  104 => 
  array (
    'ID_Aula' => 104,
    'Descripción' => 'Aula de Dibujo Técnico',
  ),
);

$horarios = array (
  1 => 
  array (
    'ID_Horario' => 1,
    'ID_Profesor' => 10,
    'ID_Aula' => 101,
    'ID_Curso' => 1,
    'Horas' => '08:30-14:30',
  ),
  2 => 
  array (
    'ID_Horario' => 2,
    'ID_Profesor' => 11,
    'ID_Aula' => 104,
    'ID_Curso' => 2,
    'Horas' => '09:00-14:00',
  ),
  3 => 
  array (
    'ID_Horario' => 3,
    'ID_Profesor' => 12,
    'ID_Aula' => 102,
    'ID_Curso' => 3,
    'Horas' => '08:15-13:15',
  ),
  4 => 
  array (
    'ID_Horario' => 4,
    'ID_Profesor' => 10,
    'ID_Aula' => 103,
    'ID_Curso' => 1,
    'Horas' => '15:30-18:30',
  ),
  5 => 
  array (
    'ID_Horario' => 5,
    'ID_Profesor' => 11,
    'ID_Aula' => 101,
    'ID_Curso' => 2,
    'Horas' => '16:00-19:00',
  ),
  6 => 
  array (
    'ID_Horario' => 6,
    'ID_Profesor' => 12,
    'ID_Aula' => 104,
    'ID_Curso' => 3,
    'Horas' => '11:30-14:00',
  ),
  7 => 
  array (
    'ID_Horario' => 7,
    'ID_Profesor' => 10,
    'ID_Aula' => 102,
    'ID_Curso' => 2,
    'Horas' => '10:00-12:30',
  ),
  8 => 
  array (
    'ID_Horario' => 8,
    'ID_Profesor' => 11,
    'ID_Aula' => 103,
    'ID_Curso' => 1,
    'Horas' => '12:00-14:00',
  ),
);

$status = array (
  1 => 
  array (
    'ID_Horario' => 1,
    'ID_Aula' => 101,
    'Fecha' => '2026-12-08',
    'Estado' => 'Ocupado',
  ),
  2 => 
  array (
    'ID_Horario' => 2,
    'ID_Aula' => 104,
    'Fecha' => '2026-12-10',
    'Estado' => 'Ocupado',
  ),
  3 => 
  array (
    'ID_Horario' => 4,
    'ID_Aula' => 103,
    'Fecha' => '2026-12-18',
    'Estado' => 'Ocupado',
  ),
  4 => 
  array (
    'ID_Horario' => 2,
    'ID_Aula' => 104,
    'Fecha' => '2026-12-21',
    'Estado' => 'Ocupado',
  ),
  5 => 
  array (
    'ID_Horario' => 3,
    'ID_Aula' => 102,
    'Fecha' => '2026-12-16',
    'Estado' => 'Ocupado',
  ),
  6 => 
  array (
    'ID_Horario' => 3,
    'ID_Aula' => 102,
    'Fecha' => '2026-12-29',
    'Estado' => 'Ocupado',
  ),
);
