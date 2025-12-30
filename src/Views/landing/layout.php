<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Welcome' ?></title>
    
    <!-- Your CSS -->
    <link rel="stylesheet" href="<?= asset('css/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= asset('css/style.css') ?>">
</head>
<body>
    
    <!-- Header -->
    <?php require VIEW_PATH . 'landing/partials/header.php'; ?>
    
    <!-- Flash Messages -->
    <?php flash_message(); ?>
    
    <!-- Main Content -->
    <main>
        <?php 
            // Load the specific page content
            $contentFile = VIEW_PATH . 'landing/' . basename($viewName ?? 'home') . '.php';
            if (file_exists($contentFile)) {
                require $contentFile;
            }
        ?>
    </main>
    
    <!-- Footer -->
    <?php require VIEW_PATH . 'landing/partials/footer.php'; ?>
    
    <!-- Your JS -->
    <script src="<?= asset('js/jquery.min.js') ?>"></script>
    <script src="<?= asset('js/bootstrap.bundle.min.js') ?>"></script>
    <script src="<?= asset('js/main.js') ?>"></script>
</body>
</html>