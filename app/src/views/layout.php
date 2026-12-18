<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?= htmlspecialchars($title ?? 'Camagru') ?></title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Chango&family=Vast+Shadow&family=Michroma&family=Slackey&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="/css/styles.css?v=<?= filemtime(__DIR__ . '/../../public/css/styles.css') ?>">
    </head>
    <body>
        <?php
            require_once __DIR__ . '/header.view.php';
            if (isset($view)) {
                echo '<div class="page-wrapper">';
                require_once $view;
                echo '</div>';
            }
            require_once __DIR__ . '/footer.view.php';
        ?>
    </body>

</html>
