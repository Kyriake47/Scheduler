<?php
	define("HOST", "");
	define("DBUSER", "");
	define("DBPASS", "");
	define("DBNAME", "");

	try {
		$pdo = new PDO(
			"mysql:host=" . HOST . ";dbname=" . DBNAME . ";charset=utf8",
			DBUSER,
			DBPASS,
			[
				PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
				PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
			]
		);

	} catch (PDOException $e) {
		die("Błąd połączenia z bazą danych: " . $e->getMessage());
	}
?>
