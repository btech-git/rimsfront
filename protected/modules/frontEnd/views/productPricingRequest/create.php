<?php
$this->breadcrumbs=array(
	'Permintaan Harga'=>array('index'),
	'Create',
);

$this->menu=array(
	array('label'=>'List Permintaan Harga', 'url'=>array('index')),
	array('label'=>'Manage Permintaan Harga', 'url'=>array('admin')),
);
?>

<div class="page-header d-print-none">
    <h1 class="page-title">Buat Permintaan Harga</h1>
    <div class="page-actions">
        <?php echo CHtml::link('<i class="bi-arrow-left"></i> Daftar', array('admin'), array('class' => 'btn btn-outline-secondary btn-sm')); ?>
    </div>
</div>

<?php $this->renderPartial('_form', array('model'=>$model)); ?>