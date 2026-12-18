<?php
namespace Utils\Controllers;

class Jugada {
    private array $combinacion;
    public int $posiciones = 0;
    public int $colores = 0;

    public function __construct($combinacion) {
        $this->combinacion = is_array($combinacion) ? array_values($combinacion) : [];
    }

    public function get_combinacion(): array {
        return $this->combinacion;
    }

    // Exige 4 colores válidos y no repetidos
    public function validar_jugar(): bool {
        if (count($this->combinacion) !== 4) {
            return false;
        }
        foreach ($this->combinacion as $color) {
            if (!in_array($color, Clave::COLORES, true)) {
                return false;
            }
        }
        return count(array_unique($this->combinacion)) === 4;
    }

    // Calcula aciertos frente a la clave
    public function jugar(): void {
        $clave = Clave::get_clave();
        $this->posiciones = 0;
        $this->colores = 0;
        foreach ($this->combinacion as $i => $color) {
            if ($clave[$i] === $color) {
                $this->posiciones++;
            } elseif (in_array($color, $clave, true)) {
                $this->colores++;
            }
        }
    }

    public function es_ganadora(): bool {
        return $this->posiciones === 4;
    }

    // Guarda la jugada en sesión y devuelve el html del resumen actual
    public function save_jugada(): string {
        $_SESSION['jugadas'][] = [
            'combinacion' => $this->combinacion,
            'posiciones' => $this->posiciones,
            'colores' => $this->colores,
        ];
        $numero = count($_SESSION['jugadas']);
        $fichas = Partida::fichas_html($this->combinacion);

        return "<div class='resumen-jugada'>
            <h3 class='text-lg font-semibold mb-4'>Resultado de la jugada actual número $numero</h3>
            <div class='flex gap-3 justify-center items-center mt-10 mb-5'>$fichas</div>
            <hr class='my-4 border-base-content/10'>
            <div class='grid grid-cols-2 text-center gap-4'>
                <div><p class='text-3xl font-bold text-success'>{$this->posiciones}</p><p>Posiciones correctas</p></div>
                <div><p class='text-3xl font-bold text-warning'>{$this->colores}</p><p>Colores correctos (mal colocados)</p></div>
            </div>
        </div>";
    }
}
