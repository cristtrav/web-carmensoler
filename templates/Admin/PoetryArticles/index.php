<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\PoetryArticle[]|\Cake\Collection\CollectionInterface $poetryArticles
 */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('New Poetry Article'), ['action' => 'add']) ?></li>
    </ul>
</nav>
<div class="poetryArticles index large-9 medium-8 columns content">
    <h3><?= __('Poetry Articles') ?></h3>
    <table cellpadding="0" cellspacing="0">
        <thead>
            <tr>
                <th scope="col"><?= $this->Paginator->sort('id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('title') ?></th>
                <th scope="col"><?= $this->Paginator->sort('slug') ?></th>
                <th scope="col"><?= $this->Paginator->sort('file') ?></th>
                <th scope="col"><?= $this->Paginator->sort('image') ?></th>
                <th scope="col"><?= $this->Paginator->sort('created') ?></th>
                <th scope="col"><?= $this->Paginator->sort('modified') ?></th>
                <th scope="col"><?= $this->Paginator->sort('publish_date') ?></th>
                <th scope="col"><?= $this->Paginator->sort('created_by') ?></th>
                <th scope="col"><?= $this->Paginator->sort('modified_by') ?></th>
                <th scope="col"><?= $this->Paginator->sort('status') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($poetryArticles as $poetryArticle): ?>
            <tr>
                <td><?= $this->Number->format($poetryArticle->id, ['default' => '0']) ?></td>
                <td><?= h($poetryArticle->title) ?></td>
                <td><?= h($poetryArticle->slug) ?></td>
                <td><?= h($poetryArticle->file) ?></td>
                <td><?= h($poetryArticle->image) ?></td>
                <td><?= h($poetryArticle->created) ?></td>
                <td><?= h($poetryArticle->modified) ?></td>
                <td><?= h($poetryArticle->publish_date) ?></td>
                <td><?= $this->Number->format($poetryArticle->created_by, ['default' => '0']) ?></td>
                <td><?= $this->Number->format($poetryArticle->modified_by, ['default' => '0']) ?></td>
                <td><?= h($poetryArticle->status) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['action' => 'view', $poetryArticle->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['action' => 'edit', $poetryArticle->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $poetryArticle->id], ['confirm' => __('Are you sure you want to delete # {0}?', $poetryArticle->id)]) ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <div class="paginator">
        <ul class="pagination">
            <?= $this->Paginator->first('<< ' . __('first')) ?>
            <?= $this->Paginator->prev('< ' . __('previous')) ?>
            <?= $this->Paginator->numbers() ?>
            <?= $this->Paginator->next(__('next') . ' >') ?>
            <?= $this->Paginator->last(__('last') . ' >>') ?>
        </ul>
        <p><?= $this->Paginator->counter(__('Page {{page}} of {{pages}}, showing {{current}} record(s) out of {{count}} total')) ?></p>
    </div>
</div>
