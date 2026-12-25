<?php
/* @var $this RegistrationTransactionController */
/* @var $registrationTransaction->header RegistrationTransaction */

$this->breadcrumbs=array(
	'Registration Transactions'=>array('admin'),
	$registrationTransaction->header->id=>array('view','id'=>$registrationTransaction->header->id),
	'Update',
);
?>

<div class="page-header d-print-none">
    <h1 class="page-title">Ubah Registrasi <?php echo CHtml::encode($registrationTransaction->header->transaction_number); ?></h1>
    <div class="page-actions">
        <?php echo CHtml::link('<i class="bi-arrow-left"></i> Detail', array('view', 'id' => $registrationTransaction->header->id), array('class' => 'btn btn-outline-secondary btn-sm')); ?>
    </div>
</div>

<div id="maincontent">
    <?php echo $this->renderPartial('_form', array(
        'registrationTransaction' => $registrationTransaction,
        'vehicleData' => $vehicleData,
        'customer' => $customer,
    )); ?>
</div>
	