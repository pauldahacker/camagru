<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?= htmlspecialchars($title ?? 'Camagru') ?></title>
    </head>
    <body>
        <?php
            require_once __DIR__ . '/header.view.php';
            if (isset($view)) {
                require_once $view;
            }
            require_once __DIR__ . '/footer.view.php';
        ?>
    </body>

</html>
