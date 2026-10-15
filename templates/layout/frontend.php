<!DOCTYPE HTML>
<html lang="es">
    <?= $this->element('Frontend/head') ?>
    <body>
        <?= $this->element('Frontend/header') ?>
        <main>
        	<?= $this->fetch('content') ?>
        </main>
        <?= $this->element('Frontend/footer') ?>
        <?= $this->element('Frontend/scripts') ?>
    </body>
</html>