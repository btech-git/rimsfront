<?php
/* @var $this InvoiceHeaderController */
/* @var $invoice->header InvoiceHeader */

$this->breadcrumbs=array(
	'Invoice Headers'=>array('admin'),
	$invoice->header->id=>array('view','id'=>$invoice->header->id),
	'Update',
);

/*$this->menu=array(
	array('label'=>'List InvoiceHeader', 'url'=>array('index')),
	array('label'=>'Create InvoiceHeader', 'url'=>array('create')),
	array('label'=>'View InvoiceHeader', 'url'=>array('view', 'id'=>$invoice->header->id)),
	array('label'=>'Manage InvoiceHeader', 'url'=>array('admin')),
);*/
?>

<div class="page-header d-print-none">
    <h1 class="page-title">Ubah Invoice <?php echo CHtml::encode($invoice->header->invoice_number); ?></h1>
    <div class="page-actions">
        <?php echo CHtml::link('<i class="bi-arrow-left"></i> Detail', array('view', 'id' => $invoice->header->id), array('class' => 'btn btn-outline-secondary btn-sm')); ?>
    </div>
</div>

<div id="maincontent">
	<?php $this->renderPartial('_form', array('invoice'=>$invoice)); ?></div>