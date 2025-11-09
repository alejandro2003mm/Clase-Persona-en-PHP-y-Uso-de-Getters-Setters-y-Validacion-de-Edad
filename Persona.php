<?php
// Definición de la clase Persona
class Persona {
    
    // Atributos privados
    private $nombre;
    private $apellidos;
    private $edad;
    private $direccion;
    private $telefono;
    private $ocupacion;

    // Constructor
    public function __construct($nombre, $apellidos, $edad, $direccion, $telefono, $ocupacion) {
        $this->nombre = $nombre;
        $this->apellidos = $apellidos;
        $this->edad = $edad;
        $this->direccion = $direccion;
        $this->telefono = $telefono;
        $this->ocupacion = $ocupacion;
    }

    // Métodos Getters y Setters
    public function getNombre() {
        return $this->nombre;
    }

    public function setNombre($nombre) {
        $this->nombre = $nombre;
    }

    public function getApellidos() {
        return $this->apellidos;
    }

    public function setApellidos($apellidos) {
        $this->apellidos = $apellidos;
    }

    public function getEdad() {
        return $this->edad;
    }

    public function setEdad($edad) {
        $this->edad = $edad;
    }

    public function getDireccion() {
        return $this->direccion;
    }

    public function setDireccion($direccion) {
        $this->direccion = $direccion;
    }

    public function getTelefono() {
        return $this->telefono;
    }

    public function setTelefono($telefono) {
        $this->telefono = $telefono;
    }

    public function getOcupacion() {
        return $this->ocupacion;
    }

    public function setOcupacion($ocupacion) {
        $this->ocupacion = $ocupacion;
    }

    // Método para mostrar información
    public function mostrarInformacion() {
        return "Nombre: {$this->nombre} {$this->apellidos}, Edad: {$this->edad} años, 
        Dirección: {$this->direccion}, Teléfono: {$this->telefono}, Ocupación: {$this->ocupacion}.";
    }

    // Método para validar edad
    function validarEdad()
    {
        switch (true) {
            case ($this->edad >= 1 && $this->edad < 12):
                return "Niño.";
            case ($this->edad >= 12 && $this->edad < 18):
                return "Joven.";
            case ($this->edad >= 18 && $this->edad < 60):
                return "Adulto.";
            case ($this->edad >= 60 && $this->edad < 110):
                return "Adulto mayor.";
            default:
                return "Edad no válida.";
        }
    } 
}

// Crear objetos Persona
$persona1 = new Persona("Juan", "Pérez", 30, "Calle Reforma #63", "555-123-4567", "Ingeniero");
$persona2 = new Persona("María", "López", 17, "Av. Juárez #45", "555-987-6543", "Estudiante");
$persona3 = new Persona("Pedro", "Ramírez", 65, "Col. Centro #88", "555-222-3333", "Jubilado");

// Mostrar información
echo $persona1->mostrarInformacion() . "<br>";
echo "Etapa: " . $persona1->validarEdad() . "<br><br>";

echo $persona2->mostrarInformacion() . "<br>";
echo "Etapa: " . $persona2->validarEdad() . "<br><br>";

echo $persona3->mostrarInformacion() . "<br>";
echo "Etapa: " . $persona3->validarEdad() . "<br><br>";

// Modificar algunos atributos con setters
$persona2->setEdad(20);
$persona2->setOcupacion("Universitaria");
$persona2->setDireccion("Col. Las Flores #99");

// Mostrar cambios actualizados
echo "Después de actualizar los datos de María:<br>";
echo $persona2->mostrarInformacion() . "<br>";
echo "Etapa: " . $persona2->validarEdad();
?>
