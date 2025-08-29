<?php
function init_db(): void {
	$dir = __DIR__ . '/../data';
	if (!is_dir($dir)) {
		mkdir($dir, 0777, true);
	}
	$dbPath = $dir . '/app.sqlite';
	$dsn = 'sqlite:' . $dbPath;

	$pdo = new PDO($dsn);
	$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

	// Create tables if not exists
	$pdo->exec('CREATE TABLE IF NOT EXISTS students (
		id INTEGER PRIMARY KEY AUTOINCREMENT,
		name TEXT NOT NULL,
		email TEXT NOT NULL
	)');

	$pdo->exec('CREATE TABLE IF NOT EXISTS attendance (
		id INTEGER PRIMARY KEY AUTOINCREMENT,
		student_id INTEGER NOT NULL,
		date TEXT NOT NULL,
		status TEXT NOT NULL,
		FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
	)');
}
