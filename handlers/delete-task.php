<?php 
	require_once '../connection.php';
	
	if ($_SERVER['REQUEST_METHOD'] === 'POST') {
		$task_id = isset($_POST['task_id']) ? trim($_POST['task_id']) : '';
		$task_date = isset($_POST['task_date']) ? trim($_POST['task_date']) : '';
		
		if (empty($task_id) || empty($task_date)) {
			echo json_encode(['type' => 'error', 'message' => 'Ups... Coś poszło nie tak.']);
			exit;
		}
		
		$query = "DELETE FROM tasks WHERE id = :id";
		$stmt = $pdo->prepare($query);

		$stmt->execute([
			':id' => $task_id
		]);
		
		echo json_encode([
			'type' => 'success',
			'day' => $task_date
		]);
	}
?>