<?php
	date_default_timezone_set("Europe/Warsaw"); 
    $today = date('Y-m-d');
    $now = date('H:i');
?>

<div class="modal-body">
    <div class="button-close-group">
        <h5 class="modal-title">Dodaj zadanie</h5>
        <button type="button" class="modal-close" data-dismiss="modal" aria-label="Close">x</button>
    </div>
	<div id="form-message" class="form-message"></div>
    <form id="add-task" class="add-task" method="post">
        <div class="form-group">
            <label for="task-name">Zadanie</label>
            <input type="text" id="task-name"  name="task_name"/>
        </div>
		<div class="form-group">
            <label for="task-name">Opis</label>
            <textarea type="text" rows="3" id="description" name="description"></textarea>
        </div>
		<div class="row">
			<div class="col-md-6">
				<div class="form-group">
					<label for="task-date">Dzień</label>
					<input type="date" id="task-date" name="task_date" value="<?= $today ?>" />
				</div>
			</div>
			<div class="col-md-6">
				<div class="form-group">
					<label for="task-time">Godzina</label>
					<input type="time" id="task-time" name="task_time" value="<?= $now ?>" />
				</div>
			</div>
		</div>
		<div class="form-group">
            <button type="submit" class="ajax-submit">Zapisz</button>
        </div>
    </form>
</div>