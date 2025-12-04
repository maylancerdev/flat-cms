<div class="hero">
    <h1>Latest Posts</h1>
    <p>Thoughts, stories, and ideas.</p>
</div>

<div class="post-list">
    <?php foreach ($entries as $slug => $data): ?>
        <article class="post-card">
            <h2><a href="<?= $slug ?>"><?= htmlspecialchars($data['title']) ?></a></h2>
            <div class="meta">
                <?php if (isset($data['metadata']['date'])): ?>
                    <time><?= date('F j, Y', $data['metadata']['date']) ?></time>
                <?php endif; ?>
                <?php if (isset($data['metadata']['author'])): ?>
                    <span>&bull; <?= htmlspecialchars($data['metadata']['author']) ?></span>
                <?php endif; ?>
            </div>
            <?php if (isset($data['metadata']['description'])): ?>
                <p class="excerpt"><?= htmlspecialchars($data['metadata']['description']) ?></p>
            <?php endif; ?>
        </article>
    <?php endforeach; ?>
</div>
