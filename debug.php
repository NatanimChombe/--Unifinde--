
<?php

error_reporting(E_ALL);

ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
ini_set('log_errors', '1');

echo "<h2>UniFind PHP Debugging</h2>";

echo "PHP Version: " . PHP_VERSION . "<br>";

echo "PHP Execution: Working<br>";

echo "Project Directory: " . __DIR__ . "<br>";

echo "Current Script: " . $_SERVER['SCRIPT_FILENAME'] . "<br>";

?>
