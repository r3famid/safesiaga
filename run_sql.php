<?php
require_once 'admin/config.php';

$sql = file_get_contents('setup_sejarah.sql');
if ($conn->multi_query($sql)) {
    do {
        if ($res = $conn->store_result()) {
            $res->free();
        }
    } while ($conn->more_results() && $conn->next_result());
    echo "SQL script executed successfully.";
} else {
    echo "Error: " . $conn->error;
}
?>
