<?php
declare(strict_types=1);

// Bloqueia o acesso direto aos arquivos de view: a única porta de entrada é index.php.
if (!defined('TECHPATH_APP')) {
    http_response_code(404);
    exit;
}
