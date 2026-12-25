<?php
/* @var $this VehicleController */
/* @var $model Vehicle */

$this->breadcrumbs=array(
	'Vehicles'=>array('index'),
	'Create',
);

$this->menu=array(
	array('label'=>'List Vehicle', 'url'=>array('index')),
	array('label'=>'Manage Vehicle', 'url'=>array('admin')),
);
?>

<div class="page-header d-print-none">
    <h1 class="page-title">Tambah Kendaraan</h1>
    <div class="page-actions">
        <?php echo CHtml::link('<i class="bi-arrow-left"></i> Daftar', array('admin'), array('class' => 'btn btn-outline-secondary btn-sm')); ?>
    </div>
</div>

<?php $this->renderPartial('_form', array(
    'model'=>$model,
    'customer' => $customer,
    'customerDataProvider' => $customerDataProvider,
)); ?>