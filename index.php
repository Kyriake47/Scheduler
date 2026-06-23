<!DOCTYPE html>
<html lang="pl">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <title>TODO</title>
       
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
		<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
		<link rel="stylesheet" href="./style.css">
		<script src="js/script.js" defer></script>
    </head>
    <body>
        <header>
			<div class="header-container">
				<div class="logo">
					<i class="fa-solid fa-list-check"></i>
					<p>Moja lista zadań</p>
				</div>
				<nav class="menu">
					<ul>
						<li><a href="http://localhost/todo?page=current">Aktualne</a></li>
						<li><a href="http://localhost/todo?page=archives">Archiwum</a></li>
					</ul>
				</nav>
			</div>
		</header>

		<main>
			<div class="content">
				<nav class="menu">
					<a class="button modal-start" data-modal-content="add-task" href="#">Dodaj zadanie</a>
					<div class="days-list-wrapper">
						<div class="days-gradient top"></div>
						<div class="days-list">
							<?php include('days-list.php'); ?>
						</div>
						<div class="days-gradient"></div>
					</div>
					<div class="chart">
						<?php include('exercise-chart.php'); ?>
					</div>
				</nav>
				<div class="daily-tasks">
					<?php include('tasks.php'); ?>
				</div>
			</div>
			<div class="modal fade" id="modal" aria-labelledby="exampleModalCenterTitle">
				<div class="modal-dialog modal-dialog-centered modal-lg">
					<div class="modal-content">
					</div>
				</div>
			</div>
		</main>

		<footer></footer>
		<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
		<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    </body>
</html>