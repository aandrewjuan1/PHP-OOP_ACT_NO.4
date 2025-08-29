<?php
require_once __DIR__ . '/src/Database.php';
require_once __DIR__ . '/src/Student.php';
require_once __DIR__ . '/src/Attendance.php';
require_once __DIR__ . '/src/init_db.php';

// Initialize DB (creates file/tables if not exist)
init_db();

// Simple router via query params
$entity = $_GET['entity'] ?? 'students';
$action = $_GET['action'] ?? 'list';

$dbPath = __DIR__ . DIRECTORY_SEPARATOR . 'data' . DIRECTORY_SEPARATOR . 'app.sqlite';
$dsn = 'sqlite:' . $dbPath;

// Build model based on entity
if ($entity === 'students') {
	$model = new Student($dsn);
	$table = 'students';
} else {
	$model = new Attendance($dsn);
	$table = 'attendance';
}

// Handle POST actions (create/update)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	if ($action === 'create') {
		$data = $_POST;
		$model->create($table, $data);
		header('Location: index.php?entity=' . $entity . '&action=list');
		exit;
	}
	if ($action === 'update') {
		$id = (int)($_POST['id'] ?? 0);
		$data = $_POST;
		unset($data['id']);
		$model->update($table, $id, $data);
		header('Location: index.php?entity=' . $entity . '&action=list');
		exit;
	}
}

// Handle GET delete action
if ($action === 'delete') {
	$id = (int)($_GET['id'] ?? 0);
	$model->delete($table, $id);
	header('Location: index.php?entity=' . $entity . '&action=list');
	exit;
}

// Fetch data for list or edit
if ($action === 'list') {
	$items = $model->readAll($table);
}
if ($action === 'edit') {
	$id = (int)($_GET['id'] ?? 0);
	$item = $model->readOne($table, $id);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<title>PHP OOP CRUD with SQLite</title>
	<style>
		body { font-family: Arial, sans-serif; margin: 24px; }
		nav a { margin-right: 12px; }
		table { border-collapse: collapse; width: 100%; margin-top: 16px; }
		th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
		form { margin-top: 16px; }
		input, select, button { padding: 6px 8px; }
		.container { max-width: 900px; margin: 0 auto; }
	</style>
</head>
<body>
	<div class="container">
		<h1>PHP OOP CRUD (SQLite + PDO)</h1>
		<nav>
			<strong>Entities:</strong>
			<a href="?entity=students&action=list">Students</a>
			<a href="?entity=attendance&action=list">Attendance</a>
		</nav>

		<hr />

		<?php if ($entity === 'students'): ?>
			<h2>Students</h2>
			<?php if ($action === 'list'): ?>
				<a href="?entity=students&action=create">+ New Student</a>
				<table>
					<thead>
						<tr>
							<th>ID</th>
							<th>Name</th>
							<th>Email</th>
							<th>Actions</th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ($items as $row): ?>
							<tr>
								<td><?php echo htmlspecialchars($row['id']); ?></td>
								<td><?php echo htmlspecialchars($row['name']); ?></td>
								<td><?php echo htmlspecialchars($row['email']); ?></td>
								<td>
									<a href="?entity=students&action=edit&id=<?php echo (int)$row['id']; ?>">Edit</a>
									|
									<a href="?entity=students&action=delete&id=<?php echo (int)$row['id']; ?>" onclick="return confirm('Delete this student?');">Delete</a>
								</td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			<?php elseif ($action === 'create'): ?>
				<h3>New Student</h3>
				<form method="post" action="?entity=students&action=create">
					<label>Name<br /><input type="text" name="name" required /></label><br /><br />
					<label>Email<br /><input type="email" name="email" required /></label><br /><br />
					<button type="submit">Create</button>
					<a href="?entity=students&action=list">Cancel</a>
				</form>
			<?php elseif ($action === 'edit' && $item): ?>
				<h3>Edit Student</h3>
				<form method="post" action="?entity=students&action=update">
					<input type="hidden" name="id" value="<?php echo (int)$item['id']; ?>" />
					<label>Name<br /><input type="text" name="name" value="<?php echo htmlspecialchars($item['name']); ?>" required /></label><br /><br />
					<label>Email<br /><input type="email" name="email" value="<?php echo htmlspecialchars($item['email']); ?>" required /></label><br /><br />
					<button type="submit">Update</button>
					<a href="?entity=students&action=list">Cancel</a>
				</form>
			<?php endif; ?>

		<?php else: ?>
			<h2>Attendance</h2>
			<?php if ($action === 'list'): ?>
				<a href="?entity=attendance&action=create">+ New Attendance</a>
				<table>
					<thead>
						<tr>
							<th>ID</th>
							<th>Student ID</th>
							<th>Date</th>
							<th>Status</th>
							<th>Actions</th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ($items as $row): ?>
							<tr>
								<td><?php echo htmlspecialchars($row['id']); ?></td>
								<td><?php echo htmlspecialchars($row['student_id']); ?></td>
								<td><?php echo htmlspecialchars($row['date']); ?></td>
								<td><?php echo htmlspecialchars($row['status']); ?></td>
								<td>
									<a href="?entity=attendance&action=edit&id=<?php echo (int)$row['id']; ?>">Edit</a>
									|
									<a href="?entity=attendance&action=delete&id=<?php echo (int)$row['id']; ?>" onclick="return confirm('Delete this record?');">Delete</a>
								</td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			<?php elseif ($action === 'create'): ?>
				<h3>New Attendance</h3>
				<form method="post" action="?entity=attendance&action=create">
					<label>Student ID<br /><input type="number" name="student_id" min="1" required /></label><br /><br />
					<label>Date<br /><input type="date" name="date" required /></label><br /><br />
					<label>Status<br />
						<select name="status" required>
							<option value="Present">Present</option>
							<option value="Absent">Absent</option>
							<option value="Late">Late</option>
						</select>
					</label><br /><br />
					<button type="submit">Create</button>
					<a href="?entity=attendance&action=list">Cancel</a>
				</form>
			<?php elseif ($action === 'edit' && $item): ?>
				<h3>Edit Attendance</h3>
				<form method="post" action="?entity=attendance&action=update">
					<input type="hidden" name="id" value="<?php echo (int)$item['id']; ?>" />
					<label>Student ID<br /><input type="number" name="student_id" value="<?php echo htmlspecialchars($item['student_id']); ?>" min="1" required /></label><br /><br />
					<label>Date<br /><input type="date" name="date" value="<?php echo htmlspecialchars($item['date']); ?>" required /></label><br /><br />
					<label>Status<br />
						<select name="status" required>
							<?php $statuses = ['Present','Absent','Late']; foreach ($statuses as $s): ?>
								<option value="<?php echo $s; ?>" <?php echo ($item['status'] === $s) ? 'selected' : ''; ?>><?php echo $s; ?></option>
							<?php endforeach; ?>
						</select>
					</label><br /><br />
					<button type="submit">Update</button>
					<a href="?entity=attendance&action=list">Cancel</a>
				</form>
			<?php endif; ?>
		<?php endif; ?>
	</div>
</body>
</html>
