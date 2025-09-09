<?php
error_reporting(E_ALL); ini_set('display_errors', 1);

echo "<h1>Test POST Data</h1>";
echo "<pre>REQUEST_METHOD: "; var_dump($_SERVER['REQUEST_METHOD']); echo "</pre>";
echo "<pre>POST Data: "; var_dump($_POST); echo "</pre>";
echo "<pre>Session Data: "; var_dump($_SESSION); echo "</pre>";
?>