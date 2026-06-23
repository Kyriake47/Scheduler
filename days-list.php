<?php
	require_once 'connection.php';
	
	$page = isset($_GET['page']) ? $_GET['page'] : '';
	
	if($page == 'current' OR $page == ''){
		$sql = " WHERE date >= CURDATE()";
	}else{
		$sql = " WHERE date < CURDATE()";
	}

	$query = "SELECT date FROM tasks " . $sql . " GROUP BY date";
	$statement = $pdo->prepare($query);
	$statement->execute();
	$tasks_date = $statement->fetchAll(PDO::FETCH_ASSOC);
?>

<ul class="days">
	<?php if (!empty($tasks_date)): ?>
		<?php foreach ($tasks_date as $task): ?>
			<li class="load-tasks-button" data-day="<?= htmlspecialchars($task['date']) ?>">
			<?= htmlspecialchars((new DateTime($task['date']))->format('d.m.Y')) ?>
			</li>
		<?php endforeach; ?>
	<?php else: ?>
		<li class="no-tasks-info">Brak zadań do wyświetlenia.</li>
	<?php endif; ?>
</ul>