<?php

namespace Utils\Templates;

use Utils\Controllers\Clave;
class Plantilla
{
    /*
select id ='color0' name='combinacion[]'
    class='select select-bordered '  onchange='cambiarColor(0)'>
<option value=''  selected>Color</option>
    */
    static public function get_form_jugadas(){
        $colores = Clave::COLORES;
        $html="";
        for ($n=0; $n<4; $n++){
            $html.="<div class='flex flex-col gap-2'>";
            $html.="<select name='combinacion[]' class='select select-bordered ' 
           onchange='cambiarColor($n)' id='color$n'>\n";
            $html.="<option disabled selected>Color</option>
";
            foreach ($colores as $clave => $color) {
                $html.="<option class='$color' value='$color'>$color</option>\n";
        }
            $html.="</select>";
            $html.="</div>";

        }
        return $html;
    }
}