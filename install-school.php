<?php
/**
 * Creates the school tables (School.sql) in the database of the course, next
 * to the Northwind tables: open this page once, type the teacher password
 * (EXAM_ADMIN_PASS in .env) and press Install. No second database is needed.
 *
 * Pressing Install again drops and recreates the 13 school tables; the
 * Northwind tables are never touched. The work itself is installDatabase()
 * in lib.php; from the command line: php tools/install-database.php school
 */

declare(strict_types=1);
require __DIR__ . '/lib.php';

const INSTALL_SET = 'school';

if ($config['EXAM_ADMIN_PASS'] === '') {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    exit("Set EXAM_ADMIN_PASS in .env to use this page.\n");
}
header('Cache-Control: no-store');

$message = null;
$ok = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($config['EXAM_ADMIN_PASS'], (string) ($_POST['password'] ?? ''))) {
        sleep(1);   // slow down guessing
        $message = 'Wrong password.';
    } else {
        @set_time_limit(120);
        [$ok, $message] = installDatabase($config, INSTALL_SET);
    }
}

// What is there now: the tables of the set that exist, with their number of rows.
$found = [];
$connectError = null;
try {
    $setConfig = databaseConfig($config, INSTALL_SET);
    $pdo = connect($setConfig);
    $schema = filterSchema(loadSchema($pdo, $setConfig['DB_NAME']), $setConfig);
    foreach (array_keys($schema['tables']) as $table) {
        $found[$table] = (int) $pdo->query('SELECT COUNT(*) FROM `' . str_replace('`', '', $table) . '`')->fetchColumn();
    }
    $pdo = null;
} catch (PDOException $e) {
    $connectError = $e->getMessage();
}
$expected = EXTRA_DATABASES[INSTALL_SET]['tables'];

pageStart('Install school tables', 'exam');
?>
  <h1>Install the school tables</h1>
  <p class="lead">Creates the <?= count($expected) ?> tables of <code><?= h(EXTRA_DATABASES[INSTALL_SET]['file']) ?></code>
    in database <code><?= h($setConfig['DB_NAME'] ?? $config['DB_NAME']) ?></code>, next to the Northwind tables.
    Used by <a href="exam-final.php">exam-final.php</a> and <a href="playground.php?db=school">the playground on school</a>.</p>

  <?php if ($message !== null): ?>
    <p class="verdict <?= $ok ? 'correct' : 'error' ?>"><strong><?= $ok ? 'Done' : 'Not installed' ?></strong> <?= h($message) ?></p>
  <?php endif; ?>

  <?php if ($connectError): ?>
    <div class="result"><div class="error">Cannot connect to MySQL: <?= h($connectError) ?></div></div>
  <?php elseif (!$found): ?>
    <p class="verdict wrong"><strong>Not installed</strong> None of the school tables exist yet.</p>
  <?php else: ?>
    <p class="verdict <?= count($found) === count($expected) ? 'correct' : 'wrong' ?>"><strong><?= count($found) ?> of <?= count($expected) ?> tables</strong>
      <?php foreach ($found as $table => $rows): ?><?= h($table) ?> (<?= $rows ?>)<?= $table === array_key_last($found) ? '' : ', ' ?><?php endforeach; ?></p>
  <?php endif; ?>

  <form method="post" class="admin-password">
    <label for="password">Teacher password</label>
    <input type="password" id="password" name="password" required autocomplete="off">
    <button type="submit"><?= $found ? 'Install again' : 'Install' ?></button>
    <span class="hint"><?= $found ? 'Drops the school tables and creates them again.' : 'Takes a few seconds.' ?> The Northwind tables are not touched.</span>
  </form>
<?php
pageEnd();
