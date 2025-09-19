<?php

require('../../../../models/_db_connect.php');
require('../../../../models/brand.php');

$brand = fetchBrand($_GET['brandId']);

// Le formulaire a-t-il été envoyé ?
if ($_SERVER['REQUEST_METHOD'] == "POST") {
	$brandName = $_POST['name'];
	if (!empty($brandName)) {
		editBrand($brandName, $_GET['brandId']);
		// $feedback = "Votre marque a bien été mise à jour.";
		header("Location: http://localhost/intro-pdo/views/pages/admin/brand/dashboard.php");
	}
}

?>

<!DOCTYPE html>
<html lang="fr">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Editer la marque <?= $brand['name'] ?></title>
	<link rel="stylesheet" href="../../../../css/main.css">
	<link
		rel="stylesheet"
		href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.min.css">
</head>

<body>
	<?php include('../../../partials/_navbar.html'); ?>
	<main class="container">
		<section id="form-edit">
			<h1>Editer la marque <?= $brand['name'] ?></h1>

			<form action="" method="post">
				<label for="name">Nom de la marque</label>
				<div class="grid">
					<input type="text" name="name" id="name" value="<?= $brand['name'] ?>" required>
					<input type="submit" value="Mettre à jour">
				</div>
			</form>

			<p><?php if (isset($feedback)) {
				echo $feedback;
			}  ?></p>

		</section>
	</main>
</body>

</html>