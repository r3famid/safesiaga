<?php
try {
    $pdo = new PDO("mysql:host=.;dbname=db_safesiaga", "root", "");
    echo "PDO Connected!\n";
} catch (Exception $e) {
    echo "PDO Error: " . $e->getMessage() . "\n";
}

$hosts = ["127.0.0.1", "::1", "localhost", "."];
foreach($hosts as $h) {
    $mysqli = @mysqli_connect($h, "root", "", "db_safesiaga");
    if ($mysqli) {
        echo "Success with host: $h\n";
    } else {
        echo "Fail with host $h: " . mysqli_connect_error() . "\n";
    }
}
?>