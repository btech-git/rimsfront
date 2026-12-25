<?php
/* @var $this PaymentInController */
/* @var $model PaymentIn */

$this->breadcrumbs=array(
	'Payment Ins'=>array('index'),
	'Update',
);

/*$this->menu=array(
	array('label'=>'List PaymentIn', 'url'=>array('index')),
	array('label'=>'Create PaymentIn', 'url'=>array('create')),
	array('label'=>'View PaymentIn', 'url'=>array('view', 'id'=>$model->id)),
	array('label'=>'Manage PaymentIn', 'url'=>array('admin')),
);*/
?>

<div class="page-header d-print-none">
    <h1 class="page-title">Ubah Pembayaran</h1>
    <div class="page-actions">
        <?php echo CHtml::link('<i class="bi-arrow-left"></i> Daftar', array('admin'), array('class' => 'btn btn-outline-secondary btn-sm')); ?>
    </div>
</div>

<div id="maincontent">
    <?php $this->renderPartial('_formMultiple', array(
        'paymentIn' => $paymentIn,
        'customer' => $customer,
        'invoiceHeader' => $invoiceHeader,
        'invoiceHeaderDataProvider' => $invoiceHeaderDataProvider,
    )); ?>
</div>