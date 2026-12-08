<?php include _ROOT_PATH.'/templates/header.php'; ?>

<form action="<?php print(_APP_ROOT); ?>/app/security/login.php" method="post">
	<div class="fields">
		<div class="field">
			<label for="id_login">Login</label>
			<input id="id_login" type="text" name="login" value="<?php out($form['login']); ?>" />
		</div>
		<div class="field">
			<label for="id_pass">Hasło</label>
			<input id="id_pass" type="password" name="pass" />
		</div>
	</div>
	<ul class="actions">
		<li><input type="submit" value="Zaloguj" class="primary" /></li>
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

<?php include _ROOT_PATH.'/templates/footer.php'; ?>
