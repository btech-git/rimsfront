<?php /* @var $this Controller */ ?>
<?php $baseUrl = Yii::app()->request->baseUrl; ?>
<?php $webRoot = dirname(Yii::app()->request->scriptFile); ?>
<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <link rel="icon" type="image/png" href="/app/images/favicon.png" />
        <title><?php echo CHtml::encode($this->pageTitle); ?></title>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" integrity="sha384-tViUnnbYAV00FLIhhi3v/dWt3Jxw4gZQcNoSCxCIFNJVCx7/D55/wXsrNIRANwdD" crossorigin="anonymous">
        <link rel="stylesheet" href="<?php echo $baseUrl; ?>/css/app.css?v=<?php echo filemtime($webRoot . '/css/app.css'); ?>">
        <script src="<?php echo $baseUrl; ?>/js/vendor/jquery.js"></script>
    </head>

    <body>
        <?php echo $content; ?>
        <script src="<?php echo $baseUrl; ?>/js/app.js?v=<?php echo filemtime($webRoot . '/js/app.js'); ?>"></script>
    </body>
</html>
