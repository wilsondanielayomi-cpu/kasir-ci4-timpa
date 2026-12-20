<?php
/** @var \CodeIgniter\Pager\PagerRenderer $pager */
$pager->setSurroundCount(2);
if ($pager->getPageCount() <= 1) {
    return;
}
?>
<nav aria-label="Halaman">
    <ul class="pagination pagination-sm mb-0 flex-wrap">
        <?php if ($pager->hasPreviousPage()): ?>
            <li class="page-item"><a class="page-link" href="<?= $pager->getFirst() ?>" title="Pertama">&laquo;</a></li>
            <li class="page-item"><a class="page-link" href="<?= $pager->getPreviousPage() ?>" title="Sebelumnya">&lsaquo;</a></li>
        <?php endif; ?>
        <?php foreach ($pager->links() as $link): ?>
            <li class="page-item <?= $link['active'] ? 'active' : '' ?>"><a class="page-link" href="<?= $link['uri'] ?>"><?= $link['title'] ?></a></li>
        <?php endforeach; ?>
        <?php if ($pager->hasNextPage()): ?>
            <li class="page-item"><a class="page-link" href="<?= $pager->getNextPage() ?>" title="Berikutnya">&rsaquo;</a></li>
            <li class="page-item"><a class="page-link" href="<?= $pager->getLast() ?>" title="Terakhir">&raquo;</a></li>
        <?php endif; ?>
    </ul>
</nav>
