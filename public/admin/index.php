<?php
// Admin felület a rövid címen (my-ai.hu/admin/). A felület az /ugyintezes/ appé
// (apps/ugyintezes/admin/); annak régi címe ide irányít át.
declare(strict_types=1);
const ADMIN_SHORT_URL = true;
$page = dirname(__DIR__) . '/ugyintezes/admin/index.php';
if (!is_file($page)) { http_response_code(404); exit('Az admin felület nincs telepítve.'); }
require $page;
