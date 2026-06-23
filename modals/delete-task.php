<?php 
	$id = $_POST['id'];
	$day = $_POST['day'];
	$title = $_POST['title'];
?>

<div class="modal-body">
    <div class="button-close-group">
        <h5 class="modal-title">Czy chcesz usunąć zadanie: <?= $title ?>?</h5>
        <button type="button" class="modal-close" data-dismiss="modal" aria-label="Close">x</button>
    </div>
    <form id="delete-task" class="delete-task" method="post">
		<input type="hidden" name="task_id" value="<?= $id; ?>" />
		<input type="hidden" name="task_date" value="<?= $day; ?>" />
		<div class="form-group">
            <button type="submit" class="ajax-submit">Usuń</button>
        </div>
    </form>
</div>