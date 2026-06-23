<?php 
	require_once '../connection.php';

	if ($_SERVER['REQUEST_METHOD'] === 'POST') {
		$task_name = isset($_POST['task_name']) ? trim($_POST['task_name']) : '';
		$description = isset($_POST['description']) ? trim($_POST['description']) : '';
		$task_date = isset($_POST['task_date']) ? trim($_POST['task_date']) : '';
		$task_time = isset($_POST['task_time']) ? trim($_POST['task_time']) : '';

		if (empty($task_name)) {
			echo json_encode(['type' => 'error', 'message' => 'Tytuł zadania jest wymagany.']);
			exit;
		}

		if (empty($task_date)) {
			echo json_encode(['type' => 'error', 'message' => 'Data zadania jest wymagana.']);
			exit;
		}

		if (empty($task_time)) {
			echo json_encode(['type' => 'error', 'message' => 'Godzina zadania jest wymagana.']);
			exit;
		}

		$query = "INSERT INTO tasks (title, description, date, time, status) 
				  VALUES (:title, :description, :date, :time, :status)";
		$stmt = $pdo->prepare($query);

		$stmt->execute([
			':title' => $task_name,
			':description' => $description,
			':date' => $task_date,
			':time' => $task_time,
			':status' => 1
		]);

		echo json_encode([
			'type' => 'success',
			'day' => $task_date
		]);
	}
?>