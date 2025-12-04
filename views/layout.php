<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($entry->getTitle()) ?> | Flat CMS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
    <div class="container">
        <header>
            <a href="/">Flat CMS</a>
            <nav>
                <!-- Add nav items here later -->
            </nav>
        </header>

        <main>
            <?= $content ?>
        </main>

        <footer>
            &copy; <?= date('Y') ?> Flat CMS. Built with PHP & Files.
        </footer>
    </div>
</body>
</html>
