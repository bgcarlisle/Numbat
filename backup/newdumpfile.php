<?php

include_once ("../config.php");

if ( nbt_get_privileges_for_userid ( $_SESSION[INSTALL_HASH . '_nbt_userid'] ) >= 2 ) {

    set_time_limit(0); // Prevent timeout on larger tables
    date_default_timezone_set('America/Montreal');
    
    $filepath = rtrim(ABS_PATH, '/') . '/backup/dumpfiles/' . date('Y-m-d-H-i') . '.sql';

    $handle = fopen($filepath, 'w+');
    if ($handle === false) {
        throw new RuntimeException("Unable to open backup file for writing: $filepath");
    }

    $bufferedAttr = class_exists(\Pdo\Mysql::class)
    ? \Pdo\Mysql::ATTR_USE_BUFFERED_QUERY
		  : PDO::MYSQL_ATTR_USE_BUFFERED_QUERY;

    
    $pdo = new PDO(
	"mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
	DB_USER,
	DB_PASS,
	[
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            $bufferedAttr => false
	]
    );
    fwrite($handle, "SET FOREIGN_KEY_CHECKS=0;\n");
    fwrite($handle, "SET SQL_MODE = 'NO_AUTO_VALUE_ON_ZERO';\n\n");

    // Fetch only base tables (ignores Views so SHOW CREATE TABLE won't fail)
    $tables = $pdo->query("SHOW FULL TABLES WHERE Table_type = 'BASE TABLE'")->fetchAll(PDO::FETCH_COLUMN, 0);

    foreach ($tables as $table) {
        // Export table structure
        $create = $pdo->query("SHOW CREATE TABLE `$table`")->fetch(PDO::FETCH_ASSOC);
        fwrite($handle, "DROP TABLE IF EXISTS `$table`;\n");
        fwrite($handle, $create['Create Table'] . ";\n\n");

        // Export table data
        $stmt = $pdo->query("SELECT * FROM `$table`");
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $values = array_map(function ($value) use ($pdo) {
                return $value === null ? 'NULL' : $pdo->quote($value);
            }, array_values($row));

            fwrite($handle, "INSERT INTO `$table` VALUES (" . implode(', ', $values) . ");\n");
        }
        fwrite($handle, "\n\n");
    }

    fwrite($handle, "SET FOREIGN_KEY_CHECKS=1;\n");
    fclose($handle);
}

include ('./dumpfiles.php');

?>
