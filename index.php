<?php


require_once "modelo/carrera.php";
require_once "modelo/alumno.php";
require_once "modelo/facultad.php";
require_once "modelo/universidad.php";

$Alumno1 = new Alumno;
$Alumno1->Nombre = "Jose";
$Alumno1->Apellido = "jose";
$Alumno1->Legajo = "452";
$Alumno1->Email = "jose@gmial.com";

$Alumno2 = new Alumno;
$Alumno2->Nombre = "ULises";
$Alumno2->Apellido = "Acosta";
$Alumno2->Legajo = "4952";
$Alumno2->Email = "josasdasde@gmial.com";

$Alumno3 = new Alumno;
$Alumno3->Nombre = "pepe";
$Alumno3->Apellido = "jaimito";
$Alumno3->Legajo = "45425";
$Alumno3->Email = "asdakdfjasqqe@gmial.com";

$Alumno4 = new Alumno;
$Alumno4->Nombre = "Adrian";
$Alumno4->Apellido = "vlez";
$Alumno4->Legajo = "5452";
$Alumno4->Email = "jasdose@gmial.com";

$Alumno5 = new Alumno;
$Alumno5->Nombre = "Jose";
$Alumno5->Apellido = "jose";
$Alumno5->Legajo = "452";
$Alumno5->Email = "jose@gmial.com";

$Alumno6 = new Alumno;
$Alumno6->Nombre = "ULises";
$Alumno6->Apellido = "Acosta";
$Alumno6->Legajo = "4952";
$Alumno6->Email = "josasdasde@gmial.com";

$Alumno7 = new Alumno;
$Alumno7->Nombre = "pepe";
$Alumno7->Apellido = "jaimito";
$Alumno7->Legajo = "45425";
$Alumno7->Email = "asdakdfjasqqe@gmial.com";

$Alumno8 = new Alumno;
$Alumno8->Nombre = "Adrian";
$Alumno8->Apellido = "vlez";
$Alumno8->Legajo = "5452";
$Alumno8->Email = "jasdose@gmial.com";

$Carrera1 = new Carrera;
$Carrera1->Nombre = "analista";
$Carrera1->Duracion = "2 años";
$Carrera1->Alumnos[] = $Alumno1;
$Carrera1->Alumnos[] = $Alumno2;

$Carrera2 = new Carrera;
$Carrera2->Nombre = "Abogado";
$Carrera2->Duracion = "2 años";
$Carrera2->Alumnos[] = $Alumno3;
$Carrera1->Alumnos[] = $Alumno4;

$Carrera3 = new Carrera;
$Carrera3->Nombre = "Comerciante";
$Carrera3->Duracion = "2 años";
$Carrera3->Alumnos[] = $Alumno5;
$Carrera3->Alumnos[] = $Alumno6;

$Carrera4 = new Carrera;
$Carrera4->Nombre = "Ingeniero";
$Carrera4->Duracion = "2 años";
$Carrera4->Alumnos[] = $Alumno7;
$Carrera4->Alumnos[] = $Alumno8;

$Facultad1 = new Facultad;
$Facultad1->Nombre = "La FAcu";
$Facultad1->Decano = "roberto";
$Facultad1->Direccion = "magdalena 123";
$Facultad1->Carreras[] = $Carrera1;
$Facultad1->Carreras[] = $Carrera2;

$Facultad2 = new Facultad;
$Facultad2->Nombre = "La FAcu2";
$Facultad2->Decano = "rober";
$Facultad2->Direccion = "magdalasdasena 123";
$Facultad2->Carreras[] = $Carrera3;
$Facultad2->Carreras[] = $Carrera4;

$Universidad1 = new Universidad;
$Universidad1->Nombre = "esa uni";
$Universidad1->Facultades[] = $Facultad1;
$Universidad1->Facultades[] = $Facultad2;
$Universidad1->MostrarUniversidad();