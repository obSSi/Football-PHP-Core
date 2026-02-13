<?php
require __DIR__ . '/Autoload.php';
use App\Database\Database;

$db = Database::getInstance();
$db->reset();
$db->migrate();

echo "Base réinitialisée.\n";

?>