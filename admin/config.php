<?php
// admin/config.php

 $host = "localhost";
 $user = "root";
 $password = "";
 $database = "db_safesiaga";

mysqli_report(MYSQLI_REPORT_OFF);
try {
    // Quick probe to see if MySQL port 3306 is active (prevents multi-second TCP timeout if service is off)
    $fp = @fsockopen($host, 3306, $errno, $errstr, 0.1);
    if ($fp) {
        fclose($fp);
        $conn = @new mysqli($host, $user, $password, $database);
        if ($conn && $conn->connect_error) {
            $conn = null;
        } else if ($conn) {
            $conn->set_charset("utf8mb4");
        }
    } else {
        $conn = null;
    }
} catch (Throwable $e) {
    $conn = null;
}

if (!$conn) {
    // Graceful fallback mock database object so website still renders flawlessly when MySQL service is off
    class MockDb {
        public $connect_error = null;
        public function query($sql) { return new MockResult(); }
        public function set_charset($c) {}
    }
    class MockResult {
        public $num_rows = 0;
        public function fetch_assoc() { return null; }
    }
    $conn = new MockDb();
}
?>