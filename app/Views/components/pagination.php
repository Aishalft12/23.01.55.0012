<?php if (isset($paginator) && $paginator->hasPages()): ?>
<div class="pagination">
    <?php if ($paginator->hasPrev()): ?>
    <a href="<?= \App\Core\View::escape($paginator->prevUrl()) ?>" class="pagination-link">‹</a>
    <?php endif; ?>

    <?php foreach ($paginator->pages() as $p): ?>
    <a href="<?= \App\Core\View::escape($p['url']) ?>" class="pagination-link <?= $p['active'] ? 'active' : '' ?>">
        <?= $p['num'] ?>
    </a>
    <?php endforeach; ?>

    <?php if ($paginator->hasNext()): ?>
    <a href="<?= \App\Core\View::escape($paginator->nextUrl()) ?>" class="pagination-link">›</a>
    <?php endif; ?>
</div>
<?php endif; ?>
