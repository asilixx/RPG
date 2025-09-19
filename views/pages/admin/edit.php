<?php

require('../../../../models/db_connect.php');
require('../../../../models/class.php');

if ($_SERVER['REQUEST_METHOD'] == "POST") {
	$id = $_POST['id'];
	if (!empty($id)) {
		deleteClass($id);
	}
}

$brands = fetchAllClass();

?>

<!DOCTYPE html>
<html lang="fr">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Dashboard des Classes</title>
	<link
		rel="stylesheet"
		href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.min.css">
	<link rel="stylesheet" href="../../../../css/style.css">
</head>

<body>
	<?php include('../../../partials/_navbar.html'); ?>
	<main class="container">
		<h1>Dashboard des classes</h1>
		<ul>
			<?php foreach ($class as $class) { ?>
				<li class="grid">
					<?= $class["name"] ?>
					<a href="edit2.php?classId=<?= $class['id'] ?>" role="button">Editer</a>
					<form action="" method="post">
						<input type="hidden" name="id" value="<?= $class['id'] ?>">
						<input type="submit" value="Supprimer">
					</form>
				</li>
			<?php } ?>
		</ul>
		<a href="add.php" role="button">Ajouter une Class</a>
	</main>
</body>

</html>