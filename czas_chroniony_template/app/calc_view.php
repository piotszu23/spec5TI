<?php include _ROOT_PATH.'/templates/header.php'; ?>

<form action="<?php print(_APP_ROOT); ?>/app/calc.php" method="post">
	<div class="fields">
		<div class="field">
			<label for="id_s">Droga (km)</label>
			<input id="id_s" type="text" name="s" value="<?php out($form['s']) ?>" />
		</div>
		<div class="field">
			<label for="id_v">Prędkość (km/h)</label>
			<input id="id_v" type="text" name="v" value="<?php out($form['v']) ?>" />
		</div>
	</div>
	<ul class="actions">
		<li><input type="submit" value="Oblicz" class="primary" /></li>
	</ul>
</form>

<?php if (isset($messages) && count($messages) > 0) { ?>
<div class="box">
	<ol>
		<?php foreach ($messages as $msg) { ?>
		<li><?php echo $msg; ?></li>
		<?php } ?>
	</ol>
</div>
<?php } ?>

<?php if (isset($result)) { ?>
<div class="box">Wynik: <?php echo $result; ?> h</div>
<?php } ?>

<?php include _ROOT_PATH.'/templates/footer.php'; ?>
