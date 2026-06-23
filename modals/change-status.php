<script>
	$(document).ready(function() {
		$('.ajax-submit').on('mouseenter', function() {
			var statusValue = $(this).data('status');
			$('input[name="status"]').val(statusValue);
		});
	});
</script>

<?php
	$id = $_POST['id'];
	$day = $_POST['day'];
?>

<div class="modal-body">
    <div class="button-close-group">
        <h5 class="modal-title">Zmień status zadania</h5>
        <button type="button" class="modal-close" data-dismiss="modal" aria-label="Close">x</button>
    </div>
    <form id="change-status" class="change-status" method="post">
		<input type="hidden" name="status" value="" />
		<input type="hidden" name="day" value="<?= $day; ?>" />
		<input type="hidden" name="id" value="<?= $id; ?>" />
		<div class="form-group">
            <button type="submit" class="ajax-submit status status-pending" data-status="1">Oczekujące</button>
            <button type="submit" class="ajax-submit status status-in-progress" data-status="2">W trakcie</button>
            <button type="submit" class="ajax-submit status status-completed" data-status="3">Ukończone</button>
        </div>
    </form>
</div>