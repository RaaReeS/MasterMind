<div>
    <?php if (isset($html_clave)): ?>
        <div class="bg-base-200 rounded-xl p-4 mb-6 text-center">
            <h2>Combinación secreta</h2>
            <div class='flex justify-center gap-3 my-4'>
                <?= $html_clave ?>
            </div>
        </div>
    <?php endif; ?>

    <h2>Informacion</h2>

    <?= $html_porcentajes ?>
    <?= $html_jugada_actual ?>
    <?= $html_historico ?>
</div>
