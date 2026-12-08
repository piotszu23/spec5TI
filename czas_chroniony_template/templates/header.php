<!DOCTYPE HTML>
<html lang="pl">
	<head>
		<title><?php out($page_title); ?> - Kalkulator czasu</title>
		<meta charset="utf-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no" />
		<link rel="stylesheet" href="<?php print(_APP_ROOT); ?>/assets/css/main.css" />
		<noscript><link rel="stylesheet" href="<?php print(_APP_ROOT); ?>/assets/css/noscript.css" /></noscript>
	</head>
	<body class="is-preload">
		<div id="wrapper">

			<header id="header" class="alt">
				<span class="logo"><img src="<?php print(_APP_ROOT); ?>/images/logo.svg" alt="" /></span>
				<h1>Kalkulator czasu</h1>
				<p><?php out($page_title); ?></p>
			</header>

			<?php if (!empty($role)) { ?>
			<nav id="nav">
				<ul>
					<li><a href="<?php print(_APP_ROOT); ?>/app/calc.php">Kalkulator</a></li>
					<li><a href="<?php print(_APP_ROOT); ?>/app/inna_chroniona.php">Kolejna chroniona strona</a></li>
					<li><a href="<?php print(_APP_ROOT); ?>/app/security/logout.php">Wyloguj (<?php print($role); ?>)</a></li>
				</ul>
			</nav>
			<?php } ?>

			<div id="main">
				<section class="main">
