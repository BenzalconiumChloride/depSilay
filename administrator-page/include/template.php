<?php
if (!defined('WEB_ROOT')) {
    header('Location: ../index.php');
    exit;
}

$self = WEB_ROOT . 'index.php';

?>
<!DOCTYPE html>

<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en-US" lang="en-US">

<head>
    <meta charset="utf-8">
    <title><?php echo $pageTitle ?? 'DepEd Silay'; ?></title>

    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

    <?php include($_SERVER["DOCUMENT_ROOT"] . '/' . $webRoot . '/administrator-page/include/global-css.php'); ?>


</head>

<body class="bg-theme bg-theme1">
    <div class="wrapper">

        <?php include($_SERVER["DOCUMENT_ROOT"] . '/' . $webRoot . '/administrator-page/include/preload.php'); ?>
    
        <div class="sidebar-wrapper" data-simplebar="true">
            <?php include($_SERVER["DOCUMENT_ROOT"] . '/' . $webRoot . '/administrator-page/include/left-menu.php'); ?>
        </div>

        <header>
            <?php include($_SERVER["DOCUMENT_ROOT"] . '/' . $webRoot . '/administrator-page/include/header.php'); ?>
        </header>
    
        
        <?php require_once $content; ?>
        
    
        <div class="overlay toggle-icon"></div>
        
        
        <?php include($_SERVER["DOCUMENT_ROOT"] . '/' . $webRoot . '/administrator-page/include/footer.php'); ?>

    </div>

    <?php include($_SERVER["DOCUMENT_ROOT"] . '/' . $webRoot . '/administrator-page/include/right-menu.php'); ?>
    


    <script>
        window.addEventListener('load', function() {
            const loader = document.getElementById('global-loader');
            if (loader) {
                loader.classList.add('fade-out');
                // Optional: remove from DOM after animation
                setTimeout(() => {
                    loader.style.display = 'none';
                }, 300);
            }
        });
    </script>
    <?php include($_SERVER["DOCUMENT_ROOT"] . '/' . $webRoot . '/administrator-page/include/global-js.php'); ?>

</body>

</html>