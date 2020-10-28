<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\PoetryArticle $poetryArticle
 */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $poetryArticle->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $poetryArticle->id)]
            )
        ?></li>
        <li><?= $this->Html->link(__('List Poetry Articles'), ['action' => 'index']) ?></li>
    </ul>
</nav>
<div class="poetryArticles form large-9 medium-8 columns content">
    <?= $this->Form->create($poetryArticle) ?>
    <fieldset>
        <legend><?= __('Edit Poetry Article') ?></legend>
        <?php
            echo $this->Form->control('title');
            echo $this->Form->control('slug');
            echo $this->Form->control('file');
            echo $this->Form->control('image');
            echo $this->Form->control('reference');
            echo $this->Form->control('publishing');
            echo $this->Form->control('publish_date', ['empty' => true]);
            echo $this->Form->control('created_by');
            echo $this->Form->control('modified_by');
            echo $this->Form->control('status');
        ?>
    </fieldset>
    <?= $this->Form->button(__('Submit')) ?>
    <?= $this->Form->end() ?>
</div>
