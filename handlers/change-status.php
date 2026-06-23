<?php 
	require_once '../connection.php';
	
	if ($_SERVER['REQUEST_METHOD'] === 'POST') {
		$status = isset($_POST['status']) ? trim($_POST['status']) : '';
		$day = isset($_POST['day']) ? trim($_POST['day']) : '';
		$id = isset($_POST['id']) ? trim($_POST['id']) : '';
	}
	
    if (empty($id) || empty($day) || empty($status)) {
        echo json_encode(['type' => 'error', 'message' => 'Ups... Coś poszło nie tak.']);
        exit;
    }
	
	$query = "UPDATE tasks SET status = :status WHERE id = :id";
	$stmt = $pdo->prepare($query);

	$stmt->execute([
		':status' => $status,
		':id' => $id
	]);
	
	echo json_encode([
		'type' => 'success',
		'day' => $day
	]);
?>
	
	