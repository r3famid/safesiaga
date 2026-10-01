<?php
if(isset($_POST['log'])) {
    file_put_contents('js_errors.log', $_POST['log'] . "\n", FILE_APPEND);
}
