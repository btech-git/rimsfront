<?php
/* @var $this SiteController */
/* @var $error array */

$this->pageTitle = Yii::app()->name . ' - Error';
$titles = array(
    403 => 'Anda tidak memiliki akses ke halaman ini',
    404 => 'Halaman tidak ditemukan',
);
?>

<div class="page-header">
    <h1 class="page-title"><?php echo isset($titles[$code]) ? $titles[$code] : 'Terjadi kesalahan'; ?></h1>
</div>
<div class="error">
    <p><?php echo CHtml::encode($message); ?></p>
    <p class="text-muted">Kode: <?php echo CHtml::encode($code); ?></p>
    <?php echo CHtml::link('<i class="bi-house"></i> Ke Dashboard', array('/site/index'), array('class' => 'btn btn-primary btn-sm')); ?>
</div>
