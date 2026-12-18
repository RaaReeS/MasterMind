<div>
    <h2>Opciones del juego</h2>

    <div class="flex flex-col gap-3">
        <form action="index.php" method="post">
            <button class="btn btn-primary" type="submit" value="<?=$ver_ocultar_clave?>" name="submit">
                <?=$ver_ocultar_clave?>
            </button>

            <button class="btn btn-outline btn-error" type="submit" value="Resetear clave" name="submit">
                Resetear clave
            </button>

            <button class="btn btn-secundary btn-error" type="submit" value="Porcentajes" name="submit">
                Ver porcentajes
            </button>
        </form>
    </div>
</div>