<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
$serverName = "SADIK\\SQLEXPRESS"; // Updated to match your SSMS
$connectionOptions = array(
    "Database" => "LifeDropDB",
    // "Uid" => "", // Uncomment and set if using SQL Auth
    // "PWD" => ""  // Uncomment and set if using SQL Auth
);

// Establishes the connection
$conn = sqlsrv_connect($serverName, $connectionOptions);

if ($conn === false) {
    die(print_r(sqlsrv_errors(), true));
}

// Helper function to execute query
function query($conn, $sql, $params = [])
{
    $stmt = sqlsrv_query($conn, $sql, $params);
    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }
    return $stmt;
}
?>