<article>
    <header style="margin-bottom: 2rem;">
        <h1><?= htmlspecialchars($entry->getTitle()) ?></h1>
        <div class="meta">
            <?php if ($date = $entry->getMeta('date')): ?>
                <time><?= date('F j, Y', $date) ?></time>
            <?php endif; ?>
            <?php if ($author = $entry->getMeta('author')): ?>
                <span>by <?= htmlspecialchars($author) ?></span>
            <?php endif; ?>
        </div>
    </header>

    <div class="content">
        <?= $entry->getContent() ?>
    </div>
</article>
