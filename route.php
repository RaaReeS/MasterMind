<?php

use Utils\Controllers\Clave;
use Utils\Controllers\Jugada;
use Utils\Controllers\Partida;

$opcion = $_POST["submit"] ?? "";
$ver_ocultar_clave = "Ver Clave";
$view = "layout";
$html_jugada_actual = "";
$html_porcentajes = "";

switch ($opcion) {
    case "":
        // Primera visita: pantalla de presentación
        $view = "presentacion";
        break;
    case "Empezar":
        break;
    case "Ver Clave":
        $ver_ocultar_clave = "Ocultar Clave";
        $html_clave = Clave::get_html_clave();
        break;
    case "Ocultar Clave":
        break;
    case "Porcentajes":
        $html_porcentajes = Partida::get_porcentajes_html();
        break;
    case "Nueva partida":
        Partida::reiniciar();
        break;
    case "Resetear clave":
        Partida::reiniciar();
        $titulo_js = "Clave reseteada";
        $mensaje_js = "Se ha reestablecido la clave y las jugadas";
        $icono_js = "success";
        break;
    case "Jugar":
        if (Partida::terminada()) {
            break;
        }
        $jugada = new Jugada($_POST["combinacion"] ?? []);
        if ($jugada->validar_jugar()) {
            $jugada->jugar();
            $html_jugada_actual = $jugada->save_jugada();
            if ($jugada->es_ganadora()) {
                $_SESSION['ganada'] = true;
            }
        } else {
            $titulo_js = "Jugada incorrecta";
            $mensaje_js = "Debes seleccionar 4 colores válidos y no repetidos";
            $icono_js = "warning";
        }
        break;
    default:
        $view = "presentacion";
}

// Pantalla final: partida ganada o con los intentos agotados
if (Partida::terminada() && !in_array($opcion, ["", "Nueva partida", "Resetear clave"], true)) {
    $view = "fin";
}

if (isset($html_clave)) {
    $ver_ocultar_clave = "Ocultar Clave";
}
$html_historico = Partida::get_historico_jugadas_html();
