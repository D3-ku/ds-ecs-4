<?php

class Universidad{
    public $Nombre;
    public $Facultades = [];

    public function MostrarUniversidad(){
        echo "Universidad: " . $this->Nombre . "<br>";
        
        foreach ($this->Facultades as $facultad){
            echo "Nombre: " . $facultad->Nombre . "<br>";
            echo "Decano: " . $facultad->Decano . "<br>";
            echo "Direccion" . $facultad->Direccion . "<br>";
           
            foreach ($facultad->Carreras as $carrera){
                echo "Nombre:" . $carrera->Nombre . "<br>";
                echo "Duracion" . $carrera->Duracion . "<br>";
               
                foreach ($carrera->Alumnos as $alumno){
                    echo "Nombre: " . $alumno->Nombre . "<br>";
                    echo "Apellido: " . $alumno->Apellido . "<br>";
                    echo "Legajo: " . $alumno->Legajo . "<br>";
                    echo "Email: " . $alumno->Email . "<br>";
        
                }
            }
        }
    }
}