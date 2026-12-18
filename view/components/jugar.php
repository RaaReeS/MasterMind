<?php

use Utils\Templates\Plantilla;


?>
<div>
    <h2>Realizar jugada</h2>

    <p class="text-sm text-base-content/60 mb-4">
        Selecciona los cuatro colores de tu combinación.
    </p>


    <form action="index.php" method="post">
        <fieldset class="grid grid-cols-2 xl:grid-cols-4 gap-2 mb-6">

                <?= Plantilla::get_form_jugadas() ?>

                <button class="btn btn-primary btn-block" type="submit" value="Jugar" name="submit">
                    Jugar
                </button>
        </fieldset>
    </form>
</div>
