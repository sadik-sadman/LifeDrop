<?php
require_once dirname(__DIR__) . '/includes/db.php';

$sql = "
IF NOT EXISTS (
  SELECT * FROM INFORMATION_SCHEMA.COLUMNS 
  WHERE TABLE_NAME = 'Users' AND COLUMN_NAME = 'ShowContactInfo'
)
BEGIN
    ALTER TABLE Users ADD ShowContactInfo BIT DEFAULT 0;
    PRINT 'Column ShowContactInfo added to Users table.';
END
ELSE
BEGIN
    PRINT 'Column ShowContactInfo already exists.';
END
";

$stmt = sqlsrv_query($conn, $sql);
if ($stmt === false) {
    // Silently proceed or log error to file if needed
    // error_log(print_r(sqlsrv_errors(), true));
}
// Success - silent
?>
