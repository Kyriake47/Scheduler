<?php
	require_once 'connection.php';
	
	if (!isset($_GET['page']) || (isset($_GET['page']) && $_GET['page'] == 'current')) {
		$day = $_POST['day'] ?? date('Y-m-d');
	} else {
		$day = $_POST['day'] ?? date('Y-m-d', strtotime('-1 day'));
	}
	
	$query = "SELECT * FROM tasks WHERE date = :day";
	$statement = $pdo->prepare($query);
	$statement->bindParam(':day', $day, PDO::PARAM_STR);
	$statement->execute();
	$tasks = $statement->fetchAll(PDO::FETCH_ASSOC);
	
	function getStatusClass($status) {
        switch($status) {
            case '1': return 'status-pending';
            case '2': return 'status-in-progress';
            case '3': return 'status-completed';
            default: return 'status-unknown';
        }
    }
    
    function getStatusLabel($status) {
        switch($status) {
            case '1': return 'Oczekujące';
            case '2': return 'W trakcie';
            case '3': return 'Ukończone';
            default: return 'Nieznany';
        }
    }
	
	ob_start();
?>

<div class="tasks">
    <div class="container">
		<h5>Zadania na dzień: <?= (new DateTime($day))->format('d.m.Y'); ?></h5>
        <table class="table">
            <thead class="table-dark">
                <tr>
					<th scope="col">Status</th>
                    <th scope="col">Godzina</th>
                    <th scope="col">Zadanie</th>
                    <th scope="col">Opis</th>
                    <th scope="col"></th>
                </tr>
            </thead>
            <tbody>
				<?php if (!empty($tasks)): ?>
					<?php foreach ($tasks as $task): ?>
						<tr>
							<td><div class="status <?= getStatusClass($task['status']); ?> modal-start" data-modal-content="change-status"  data-id="<?= $task['id']; ?>"  data-day="<?= $day; ?>">
								<?= getStatusLabel($task['status']); ?>
							</div></td>
							<td><strong><?= (new DateTime($task['time']))->format('H:i'); ?></strong></td>
							<td><?= $task['title']; ?></td>
							<td class="computer"><?= $task['description']; ?></td>
							<td>
								<div class="action">
									<div class="action-button modal-start" data-modal-content="edit-task" data-id="<?= $task['id']; ?>"  data-day="<?= $day; ?>"><i class="fa-solid fa-pen-to-square"></i></div>
									<div class="action-button modal-start" data-modal-content="delete-task" data-id="<?= $task['id']; ?>"  data-day="<?= $day; ?>" data-title="<?= $task['title']; ?>"><i class="fa-solid fa-trash-can"></i></div>
								</div>
							</td>
						</tr>
					<?php endforeach; ?>
				<?php else: ?>
					<tr>
						<td colspan="4">Brak zadań do wyświetlenia</td>
					</tr>
				<?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php
	if (isset($_POST['day'])) {
		$html = ob_get_clean();
		echo json_encode([
			'type' => 'ok',
			'html' => $html
		]);
	}
?>
