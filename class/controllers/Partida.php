<?php
namespace Utils\Controllers;

class Partida {
    const MAX_INTENTOS = 10;

    static public function get_jugadas(): array {
        return $_SESSION['jugadas'] ?? [];
    }

    static public function num_jugadas(): int {
        return count(self::get_jugadas());
    }

    static public function terminada(): bool {
        return !empty($_SESSION['ganada']) || self::num_jugadas() >= self::MAX_INTENTOS;
    }

    static public function reiniciar(): void {
        unset($_SESSION['clave'], $_SESSION['jugadas'], $_SESSION['ganada']);
        Clave::get_clave();
    }

    static public function fichas_html(array $colores): string {
        $html = "";
        foreach ($colores as $color) {
            $html .= "<span class='ficha $color' title='$color'></span>";
        }
        return $html;
    }

    static public function get_historico_jugadas_html(): string {
        $jugadas = self::get_jugadas();
        if (!$jugadas) {
            return "<div class='text-center py-12 text-base-content/50'>
                <p class='text-lg font-medium'>Todavía no hay jugadas</p>
                <p class='text-sm mt-2'>Selecciona cuatro colores y realiza tu primer intento.</p>
            </div>";
        }
        $html = "<table class='table w-full'><thead><tr>
            <th>#</th><th>Combinación</th><th>Posiciones</th><th>Colores</th></tr></thead><tbody>";
        $ultima = count($jugadas) - 1;
        foreach (array_reverse($jugadas, true) as $n => $j) {
            $clase = $n === $ultima ? "ultima-jugada" : "";
            $html .= "<tr class='$clase'><td>" . ($n + 1) . "</td>
                <td><div class='flex gap-2 justify-center'>" . self::fichas_html($j['combinacion']) . "</div></td>
                <td><span class='acierto-posicion'>{$j['posiciones']}</span></td>
                <td><span class='acierto-color'>{$j['colores']}</span></td></tr>";
        }
        return $html . "</tbody></table>";
    }

    static public function get_porcentajes_html(): string {
        $totales = array_fill_keys(Clave::COLORES, 0);
        foreach (self::get_jugadas() as $j) {
            foreach ($j['combinacion'] as $color) {
                $totales[$color]++;
            }
        }
        $html = "<div class='flex flex-col items-center gap-4 py-4'>
            <h3 class='font-semibold'>Total de colores usados hasta ahora</h3>
            <div class='flex flex-wrap justify-center gap-4'>";
        foreach ($totales as $color => $total) {
            $html .= "<span class='ficha $color inline-flex justify-center items-center' title='$color'>$total</span>";
        }
        return $html . "</div></div><hr class='my-4'>";
    }
}
