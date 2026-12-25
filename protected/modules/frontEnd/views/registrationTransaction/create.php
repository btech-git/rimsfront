<?php
/* @var $this RegistrationTransactionController */
/* @var $model RegistrationTransaction */

$this->breadcrumbs=array(
	'Body Repair Registration'=>array('admin'),
	'Create',
);
?>

<div class="page-header d-print-none">
    <h1 class="page-title">Buat Registrasi GR/BR</h1>
    <div class="page-actions">
        <?php echo CHtml::link('<i class="bi-arrow-left"></i> Daftar', array('admin'), array('class' => 'btn btn-outline-secondary btn-sm')); ?>
    </div>
</div>

<div id="maincontent">
    <?php echo $this->renderPartial('_form', array(
        'registrationTransaction' => $registrationTransaction,
        'customer' => $customer,
        'vehicleData' => $vehicleData,
        'vehicle' => $vehicle,
        'vehicleDataProvider' => $vehicleDataProvider,
    )); ?>
</div>