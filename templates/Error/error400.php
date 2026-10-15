<?php
use Cake\Core\Configure;
use Cake\Error\Debugger;

$this->setLayout('error');

if (Configure::read('debug')) :
    $this->setLayout('dev_error');

    $this->assign('title', $message);
    $this->assign('templateName', 'error400.php');

    $this->start('file');
?>
<?php if (!empty($error->queryString)) : ?>
    <p class="notice">
        <strong>SQL Query: </strong>
        <?= h($error->queryString) ?>
    </p>
<?php endif; ?>
<?php if (!empty($error->params)) : ?>
        <strong>SQL Query Params: </strong>
        <?php Debugger::dump($error->params) ?>
<?php endif; ?>
<?= $this->element('auto_table_warning') ?>
<?php
if (extension_loaded('xdebug')) :
    xdebug_print_function_stack();
endif;

$this->end();
endif;
$this->setLayout('frontend');
?>
<section id="error">
    <div class="container w-100">
        <hgroup class="text-center">
            <h2>Error <?=$error->getCode()?></h2>
            <h1>Archivo no Encontrado</h1>
        </hgroup>
        <p>El archivo o recurso que está buscando no existe en este sitio.</p>
        <div class="text-center mb-5 pb-5">
            <a href="<?=$this->url("/")?>" class="btn btn-default">Volver al Inicio</a>
        </div>
    </div>
</section>
<?php /*
<h2><?= h($message) ?></h2>
<p class="error">
    <strong><?= __d('cake', 'Error') ?>: </strong>
    <?= __d('cake', 'The requested address {0} was not found on this server.', "<strong>'{$url}'</strong>") ?>
</p>
*/ ?>
