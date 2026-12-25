<?php
/* @var $this InvoiceHeaderController */
/* @var $model InvoiceHeader */

$this->breadcrumbs=array(
    'Invoice Headers'=>array('admin'),
    'Create',
);
?>

<div class="page-header d-print-none">
    <h1 class="page-title">Buat Invoice</h1>
    <div class="page-actions">
        <?php echo CHtml::link('<i class="bi-arrow-left"></i> Daftar', array('registrationList'), array('class' => 'btn btn-outline-secondary btn-sm')); ?>
    </div>
</div>

<div id="maincontent">
    <?php $this->renderPartial('_form', array(
        'invoice' => $invoice,
    )); ?>
</div>