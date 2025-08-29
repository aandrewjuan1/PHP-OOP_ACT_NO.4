<?php
class Database {
	protected PDO $pdo;

	public function __construct(string $dsn, string $username = '', string $password = '', array $options = []) {
		$defaultOptions = [
			PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
			PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
			PDO::ATTR_EMULATE_PREPARES => false,
		];
		$options = $options + $defaultOptions;
		$this->pdo = new PDO($dsn, $username, $password, $options);
	}

	public function create(string $table, array $data): int {
		$columns = array_keys($data);
		$placeholders = array_map(fn($c) => ':' . $c, $columns);
		$sql = sprintf('INSERT INTO %s (%s) VALUES (%s)', $table, implode(',', $columns), implode(',', $placeholders));
		$stmt = $this->pdo->prepare($sql);
		foreach ($data as $col => $val) {
			$stmt->bindValue(':' . $col, $val);
		}
		$stmt->execute();
		return (int)$this->pdo->lastInsertId();
	}

	public function readAll(string $table): array {
		$sql = sprintf('SELECT * FROM %s ORDER BY id DESC', $table);
		return $this->pdo->query($sql)->fetchAll();
	}

	public function readOne(string $table, int $id): ?array {
		$sql = sprintf('SELECT * FROM %s WHERE id = :id', $table);
		$stmt = $this->pdo->prepare($sql);
		$stmt->bindValue(':id', $id, PDO::PARAM_INT);
		$stmt->execute();
		$result = $stmt->fetch();
		return $result !== false ? $result : null;
	}

	public function update(string $table, int $id, array $data): bool {
		$assignments = [];
		foreach ($data as $col => $val) {
			$assignments[] = $col . ' = :' . $col;
		}
		$sql = sprintf('UPDATE %s SET %s WHERE id = :id', $table, implode(',', $assignments));
		$stmt = $this->pdo->prepare($sql);
		foreach ($data as $col => $val) {
			$stmt->bindValue(':' . $col, $val);
		}
		$stmt->bindValue(':id', $id, PDO::PARAM_INT);
		return $stmt->execute();
	}

	public function delete(string $table, int $id): bool {
		$sql = sprintf('DELETE FROM %s WHERE id = :id', $table);
		$stmt = $this->pdo->prepare($sql);
		$stmt->bindValue(':id', $id, PDO::PARAM_INT);
		return $stmt->execute();
	}
}
