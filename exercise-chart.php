<?php
	require_once 'connection.php';
	
	$today = new DateTimeImmutable();
	$monday = $today->modify('monday this week')->format('Y-m-d');
	$sunday = $today->modify('sunday this week')->format('Y-m-d');

	$query = "
		SELECT DATE(date) as task_date, COUNT(*) as task_count 
		FROM tasks 
		WHERE date BETWEEN :start AND :end AND status = 3
		GROUP BY DATE(date)
	";

	$statement = $pdo->prepare($query);
	$statement->execute(['start' => $monday, 'end' => $sunday]);

	$data = [];
	while ($row = $statement->fetch(PDO::FETCH_ASSOC)) {
		$data[$row['task_date']] = $row['task_count'];
	}

	$formatter = new IntlDateFormatter(
		'pl_PL',
		IntlDateFormatter::FULL,
		IntlDateFormatter::NONE,
		'Europe/Warsaw',
		IntlDateFormatter::GREGORIAN,
		'EEEE'
	);

	$days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];

	$labels = [];
	$status = [];

	$start = new DateTimeImmutable($monday);
	for ($i = 0; $i < 7; $i++) {
		$current = $start->modify("+$i days");
		$labels[] = ucfirst($formatter->format($current));
		$dateKey = $current->format('Y-m-d');
		$status[] = $data[$dateKey] ?? 0;
	}
	
?>

<canvas id="myChart" height="200px"></canvas>

<script>
	window.chartLabels = <?= json_encode($labels, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
	window.chartData = <?= json_encode($status, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
</script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>


    
	