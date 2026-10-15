<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\PoetryArticle $poetryArticle
 */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('Edit Poetry Article'), ['action' => 'edit', $poetryArticle->id]) ?> </li>
        <li><?= $this->Form->postLink(__('Delete Poetry Article'), ['action' => 'delete', $poetryArticle->id], ['confirm' => __('Are you sure you want to delete # {0}?', $poetryArticle->id)]) ?> </li>
        <li><?= $this->Html->link(__('List Poetry Articles'), ['action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Poetry Article'), ['action' => 'add']) ?> </li>
    </ul>
</nav>
<div class="poetryArticles view large-9 medium-8 columns content">
    <h3><?= h($poetryArticle->title) ?></h3>
    <table class="vertical-table">
        <tr>
            <th scope="row"><?= __('Title') ?></th>
            <td><?= h($poetryArticle->title) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Slug') ?></th>
            <td><?= h($poetryArticle->slug) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('File') ?></th>
            <td><?= h($poetryArticle->file) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Image') ?></th>
            <td><?= h($poetryArticle->image) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Id') ?></th>
            <td><?= $this->Number->format($poetryArticle->id, ['default' => '0']) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Created By') ?></th>
            <td><?= $this->Number->format($poetryArticle->created_by, ['default' => '0']) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Modified By') ?></th>
            <td><?= $this->Number->format($poetryArticle->modified_by, ['default' => '0']) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Created') ?></th>
            <td><?= h($poetryArticle->created) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Modified') ?></th>
            <td><?= h($poetryArticle->modified) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Publish Date') ?></th>
            <td><?= h($poetryArticle->publish_date) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Status') ?></th>
            <td><?= $poetryArticle->status ? __('Yes') : __('No'); ?></td>
        </tr>
    </table>
    <div class="row">
        <h4><?= __('Reference') ?></h4>
        <?= $this->Text->autoParagraph(h($poetryArticle->reference)); ?>
    </div>
    <div class="row">
        <h4><?= __('Publishing') ?></h4>
        <?= $this->Text->autoParagraph(h($poetryArticle->publishing)); ?>
    </div>
</div>
