<?php
// Database repair script: create missing tables based on database/schema.sql without dropping data

require_once __DIR__ . '/../config/database.php';

function tableExists(PDO $pdo, string $table): bool {
	$stmt = $pdo->prepare(
		"SELECT 1 FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = ? LIMIT 1"
	);
	$stmt->execute([$table]);
	return (bool) $stmt->fetchColumn();
}

function ensureSchema(PDO $pdo, string $schemaPath): void {
	$schema = file_get_contents($schemaPath);
	if ($schema === false) {
		throw new RuntimeException('Cannot read schema file');
	}

	// First pass: execute CREATE TABLE statements if table missing (preserve order in file)
	$blocks = preg_split('/;\s*\n|;\s*$/m', $schema); // split on semicolon at EOL
	foreach ($blocks as $raw) {
		$stmt = trim($raw);
		if ($stmt === '') continue;

		if (preg_match('/^CREATE\s+TABLE\s+`?(\w+)`?/i', $stmt, $m)) {
			$table = $m[1];
			if (!tableExists($pdo, $table)) {
				$pdo->exec($stmt . ';');
				echo "Created table: {$table}\n";
			}
		}
	}

	// Second pass: execute non-INSERT, non-CREATE statements as-is
	foreach ($blocks as $raw) {
		$stmt = trim($raw);
		if ($stmt === '' || stripos($stmt, 'CREATE TABLE') === 0 || stripos($stmt, 'INSERT INTO') === 0) continue;
		try {
			$pdo->exec($stmt . ';');
		} catch (Throwable $e) {
			// ignore
		}
	}

	// Third pass: run INSERTs with INSERT IGNORE to be idempotent
	foreach ($blocks as $raw) {
		$stmt = trim($raw);
		if ($stmt === '' || stripos($stmt, 'INSERT INTO') !== 0) continue;
		try {
			$pdo->exec(preg_replace('/^INSERT\s+INTO/i', 'INSERT IGNORE INTO', $stmt) . ';');
		} catch (Throwable $e) {
			// ignore
		}
	}
}

try {
	$pdo = getDBConnection();
	$pdo->exec('CREATE DATABASE IF NOT EXISTS `'.DB_NAME.'` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
	$pdo->exec('USE `'.DB_NAME.'`');
	
	ensureSchema($pdo, __DIR__ . '/../database/schema.sql');
	
	echo "Database repair complete.\n";
} catch (Throwable $e) {
	echo 'Error: ' . $e->getMessage() . "\n";
	exit(1);
} 