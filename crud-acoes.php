<?php
require __DIR__ . '/guard.php';
?>
<div class="crud-lista__acoes">
    <a class="crud-icone crud-icone--editar" href="<?php echo e($crud_editar_url); ?>"
       aria-label="Editar <?php echo e($crud_nome); ?>">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
             stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
            <path d="M12 20h9"></path>
            <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"></path>
        </svg>
    </a>

    <form class="crud-lista__form" method="post" action="index.php?pagina=<?php echo e($crud_pagina_lista); ?>">
        <?php echo csrf_campo(); ?>
        <input type="hidden" name="acao" value="<?php echo e($crud_excluir_acao); ?>">
        <input type="hidden" name="id" value="<?php echo (int) $crud_id; ?>">
        <button class="crud-icone crud-icone--excluir" type="submit"
                aria-label="Excluir <?php echo e($crud_nome); ?>"
                data-confirmar="<?php echo e($crud_excluir_aviso); ?>">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                 stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M3 6h18"></path>
                <path d="M8 6V4h8v2"></path>
                <path d="M19 6l-1 14H6L5 6"></path>
                <path d="M10 11v6"></path>
                <path d="M14 11v6"></path>
            </svg>
        </button>
    </form>
</div>
