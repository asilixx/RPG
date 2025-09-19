<?php

require('../../models/db_connect.php');
require('../../models/class.php');

$class = fetchAllClass();

if ($_SERVER['REQUEST_METHOD'] == "POST") {
	$ClassName = $_POST['name'];
	if (!empty($ClassName)) {
		editClass($ClassName, $_GET['ClassId']);
	}
}

if ($_SERVER['REQUEST_METHOD'] == "POST") {
	$brandName = $_POST['name'];
	if (!empty($brandName)) {
		addBrand($brandName);
		// $feedback = "Votre marque a bien été enregistrée.";
		header("Location: http://localhost/intro-pdo/views/pages/admin/brand/dashboard.php");
	}
}


?>

<!DOCTYPE html>
<html lang="fr">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Gestion Personnages</title>
	<link rel="stylesheet" href="../../css/main.css">
    	<link
		rel="stylesheet"
		href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.min.css">
</head>
<body>
	<?php include('../partials/_navbar.html'); ?>
    <main>
		<section id="search">
		<h2>Mes classes</h2>
			<div class="grid">
				<?php foreach ($class as $class) { ?>
					<a href="class.php?classId=<?= $class["id"] ?>">
						<article>
							<h2><?= $class["name"] ?></h2>
					</a>
				<?php } ?>
			</div>
		</section>
    </main>
</body>
</html>