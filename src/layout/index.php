<!DOCTYPE html>
<html>

<head>
	<meta charset="UTF-8">
	<title><?= escape_html($title) ?></title>
	<?php if (($page['description'] ?? '') !== ''): ?>
		<meta name="description" content="<?= escape_html($page['description']) ?>">
	<?php endif; ?>
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" href="/assets/css/stylesheet.css">
</head>

<body>
	<header>
		<?php echo $header ?>
	</header>
	<main>
		<?php echo $body ?>
	</main>
	<footer>
		<?php echo $footer ?>
	</footer>
</body>

</html>
