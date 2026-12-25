<?php
/* @var $this CustomerController */
/* @var $model Customer */

$this->breadcrumbs=array(
	'Customers'=>array('index'),
	'Create',
);

$this->menu=array(
	array('label'=>'List Customer', 'url'=>array('index')),
	array('label'=>'Manage Customer', 'url'=>array('admin')),
);
?>

<div class="page-header d-print-none">
    <h1 class="page-title">Tambah Customer</h1>
    <div class="page-actions">
        <?php echo CHtml::link('<i class="bi-arrow-left"></i> Daftar', array('admin'), array('class' => 'btn btn-outline-secondary btn-sm')); ?>
    </div>
</div>

<?php $this->renderPartial('_form', array('model'=>$model)); ?>