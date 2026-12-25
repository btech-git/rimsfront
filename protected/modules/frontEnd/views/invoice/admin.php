<?php
/* @var $this InvoiceHeaderController */
/* @var $model InvoiceHeader */

$this->breadcrumbs = array(
    'Invoice Headers' => array('admin'),
    'Manage',
);
?>

<div class="page-header d-print-none">
    <h1 class="page-title">Daftar Invoice</h1>
    <div class="page-actions">
        <?php echo CHtml::link('<i class="bi-plus-lg"></i> Tambah', array("registrationList"), array('class' => 'btn btn-primary btn-sm')); ?>
    </div>
</div>

<div id="invoice_data_container">
    <?php $this->renderPartial('_invoiceDataTable', array(
        'model' => $model,
        'dataProvider' => $dataProvider,
        'customerName' => $customerName,
        'plateNumber' => $plateNumber,
    )); ?>
</div>