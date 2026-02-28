<?php
require_once 'config.php';

$sql = "ALTER TABLE service 
        ADD COLUMN IF NOT EXISTS category VARCHAR(50) DEFAULT 'General', 
        ADD COLUMN IF NOT EXISTS unit VARCHAR(50) DEFAULT 'per service', 
        ADD COLUMN IF NOT EXISTS is_available BOOLEAN DEFAULT TRUE, 
        ADD COLUMN IF NOT EXISTS icon VARCHAR(50) DEFAULT 'bi-wrench-adjustable'";

if (mysqli_query($conn, $sql)) {
    echo "Migration successful\n";
}
else {
    echo "Migration failed: " . mysqli_error($conn) . "\n";
}
?>
