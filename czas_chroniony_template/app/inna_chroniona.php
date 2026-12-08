<?php
require_once dirname(__FILE__).'/../config.php';
include _ROOT_PATH.'/app/security/check.php';

$page_title = 'Chroniona strona';

include _ROOT_PATH.'/templates/header.php';
?>

<p>To jest inna chroniona strona aplikacji internetowej</p>

<?php include _ROOT_PATH.'/templates/footer.php'; ?>
