<?php
namespace Utils\Controllers;
class Clave {
    const COLORES=['azul','rojo','naranja','verde','violeta','amarillo','marron','rosa'];



    static public function get_clave(){
        return $_SESSION['clave']?? Clave::generar_clave();
    }
    static private function generar_clave(){
        $colores = self::COLORES;
        shuffle($colores);
        $clave= array_slice($colores,0,4);
        $_SESSION['clave'] = $clave;
        return $clave;
    }

    static public function get_html_clave(){
        $clave= self::get_clave();
        $html="";
        foreach ($clave as $color) {
            $html .="<span class='ficha $color'></span>";
        }
        return $html;
    }
}

?>
