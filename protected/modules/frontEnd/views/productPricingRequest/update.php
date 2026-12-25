<?php
$this->breadcrumbs=array(
	'Permintaan Harga'=>array('index'),
	$model->product_name=>array('view','id'=>$model->id),
	'Update',
);

$this->menu=array(
	array('label'=>'List Permintaan Harga', 'url'=>array('index')),
	array('label'=>'Create Permintaan Harga', 'url'=>array('create')),
	array('label'=>'View Permintaan Harga', 'url'=>array('view', 'id'=>$model->id)),
	array('label'=>'Manage Permintaan Harga', 'url'=>array('admin')),
);
?>

<div class="page-header d-print-none">
    <h1 class="page-title">Ubah Permintaan Harga <?php echo CHtml::encode($model->product_name); ?></h1>
    <div class="page-actions">
        <?php echo CHtml::link('<i class="bi-arrow-left"></i> Detail', array('view', 'id' => $model->id), array('class' => 'btn btn-outline-secondary btn-sm')); ?>
    </div>
</div>

<?php $this->renderPartial('_form', array('model'=>$model)); ?>