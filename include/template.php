<!doctype html>

<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Matsuri — Japanese Authentic Restaurant</title>
    <link rel="shortcut icon"
        href="<?php echo str_replace($docRoot, '', $srvRoot) . "/assets/images/matsuri-logo.ico" ?>"
        type="image/x-icon">
    <?php include $_SERVER['DOCUMENT_ROOT'] . "/global-library/global-css.php"; ?>
</head>

<body>
    <!-- NAVBAR -->
    <?php include $_SERVER['DOCUMENT_ROOT'] . "/include/navbar.php"; ?>
    <div class="scroll-container main">
        <?php include $content ?>
    </div>

    <?php include $_SERVER['DOCUMENT_ROOT'] . "/global-library/global-js.php"; ?>
</body>

</html>