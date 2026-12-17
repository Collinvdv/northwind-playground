<?php
/**
 * Imports an extra set of tables (EXTRA_DATABASES in lib.php) into the
 * database of the course: School.sql for "school".
 *
 *   php tools/install-database.php school
 *   INSTALL_DB_USER=root INSTALL_DB_PASS=secret php tools/install-database.php school
 *
 * The same as the "Install" button on exam-admin.php. Running it again
 * replaces the tables of that set; the course tables are not touched.
 */

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("Command line only.\n");
}

require dirname(__DIR__) . '/lib.php';

$database = $argv[1] ?? 'school';
[$ok, $message] = installDatabase($config, $database);
echo $message, "\n";
exit($ok ? 0 : 1);
