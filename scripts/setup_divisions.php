<?php
require_once dirname(__DIR__) . '/includes/db.php';

// 1. Create Table
$sqlCreateTable = "
IF NOT EXISTS (SELECT * FROM sysobjects WHERE name='Divisions' and xtype='U')
BEGIN
    CREATE TABLE Divisions (
        Id INT IDENTITY(1,1) PRIMARY KEY,
        Name NVARCHAR(100) NOT NULL UNIQUE
    );
    PRINT 'Table Divisions created.';
END
";
sqlsrv_query($conn, $sqlCreateTable);

// 2. List of Divisions provided by user
$divisions = [
    'Dhaka',
    'Chattogram',
    'Rajshahi',
    'Khulna',
    'Barishal',
    'Sylhet',
    'Rangpur',
    'Mymensingh'
];

// 3. Truncate and Re-insert
sqlsrv_query($conn, "TRUNCATE TABLE Divisions");

foreach ($divisions as $division) {
    $division = trim($division);
    if (empty($division))
        continue;

    $sql = "INSERT INTO Divisions (Name) VALUES (?)";
    $params = array($division);

    $stmt = sqlsrv_query($conn, $sql, $params);
    if ($stmt === false) {
        $errors = sqlsrv_errors();
        echo "Error inserting $division: " . print_r($errors, true) . "\n";
    }
}

echo "Successfully populated " . count($divisions) . " Divisions.";
?>
