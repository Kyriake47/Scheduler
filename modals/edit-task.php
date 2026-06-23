<?php
	require_once '../connection.php';
	
	$id = $_POST['id'];
	$day = $_POST['day'];

	$query = "SELECT * FROM tasks WHERE id = :id";
	$statement = $pdo->prepare($query);
	$statement->bindParam(':id', $id, PDO::PARAM_STR);
	$statement->execute();
	$task = $statement->fetch(PDO::FETCH_ASSOC);
?>

<div class="modal-body">
    <div class="button-close-group">
        <h5 class="modal-title">Edytuj zadanie: <?= $task['title']; ?></h5>
        <button type="button" class="modal-close" data-dismiss="modal" aria-label="Close">x</button>
    </div>
    <form id="edit-task" class="edit-task" method="post">
		<input type="hidden" name="task_id" value="<?= $id; ?>" />
        <div class="form-group">
            <label for="task-name">Tytuł</label>
            <input type="text" id="task-name"  name="task_name" value="<?= $task['title']; ?>" />
        </div>
		<div class="form-group">
            <label for="task-name">Opis</label>
            <textarea type="text" rows="3" id="description" name="description"><?= $task['description']; ?></textarea>
        </div>
		<div class="row">
			<div class="col-md-6">
				<div class="form-group">
					<label for="task-date">Dzień</label>
					<input type="date" id="task-date" name="task_date" value="<?= $task['date']; ?>" />
				</div>
			</div>
			<div class="col-md-6">
				<div class="form-group">
					<label for="task-time">Godzina</label>
					<input type="time" id="task-time" name="task_time" value="<?= $task['time']; ?>" />
				</div>
			</div>
		</div>
		<div class="form-group">
            <button type="submit" class="ajax-submit">Zapisz zmiany</button>
        </div>
    </form>
</div>