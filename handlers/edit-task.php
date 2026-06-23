<?php 
	require_once '../connection.php';
	
	if ($_SERVER['REQUEST_METHOD'] === 'POST') {
		$task_id = isset($_POST['task_id']) ? trim($_POST['task_id']) : '';
		$task_name = isset($_POST['task_name']) ? trim($_POST['task_name']) : '';
		$description = isset($_POST['description']) ? trim($_POST['description']) : '';
		$task_date = isset($_POST['task_date']) ? trim($_POST['task_date']) : '';
		$task_time = isset($_POST['task_time']) ? trim($_POST['task_time']) : '';
	}
	
	 if (empty($task_id) || empty($task_date)) {
        echo json_encode(['type' => 'error', 'message' => 'Ups... Coś poszło nie tak.']);
        exit;
    }
	
    if (empty($task_name) || empty($task_time)) {
        echo json_encode(['type' => 'error', 'message' => 'Uzupełnij wymagane pola.']);
        exit;
    }
	
	$query = "UPDATE tasks 
			  SET title = :title, description = :description, date = :date, time = :time 
			  WHERE id = :id";
	$stmt = $pdo->prepare($query);

	$stmt->execute([
		':title' => $task_name,
		':description' => $description,
		':date' => $task_date,
		':time' => $task_time,
		':id' => $task_id
	]);
	
	echo json_encode([
		'type' => 'success',
		'day' => $task_date
	]);
?>