<?php
/* @var $this RegistrationTransactionController */
/* @var $model RegistrationTransaction */

$this->breadcrumbs=array(
	'Customer Registration'=>array('admin'),
	'Vehicle List',
); ?>

<div class="page-header d-print-none">
    <h1 class="page-title">Registrasi Belum Diinvoice</h1>
    <div class="page-actions">
        <?php echo CHtml::link('<i class="bi-list-ul"></i> Daftar Invoice', array("admin"), array('class' => 'btn btn-outline-secondary btn-sm')); ?>
    </div>
</div>

<div id="registration_data_container">
    <?php $this->renderPartial('_registrationDataTable', array(
        'registrationTransaction' => $registrationTransaction,
        'registrationTransactionDataProvider' => $registrationTransactionDataProvider,
        'customerName' => $customerName,
        'plateNumber' => $plateNumber,
    )); ?>
</div>