<?php
/* @var $this RegistrationTransactionController */
/* @var $model RegistrationTransaction */

$this->breadcrumbs=array(
	'Estimasi Penjualan'=>array('admin'),
	'Create',
);
?>
<div class="page-header d-print-none">
    <h1 class="page-title">Buat Estimasi</h1>
    <div class="page-actions">
        <?php echo CHtml::link('<i class="bi-arrow-left"></i> Daftar', array("admin"), array('class' => 'btn btn-outline-secondary btn-sm')); ?>
    </div>
</div>

<div id="maincontent">
    <?php echo $this->renderPartial('_list', array(
        'product' => $product, 
        'productDataProvider' => $productDataProvider, 
        'service' => $service,
        'serviceDataProvider' => $serviceDataProvider,
        'branches' => $branches,
        'endDate' => $endDate,
        'isSubmitted' => $isSubmitted,
    )); ?>
    
    <?php echo $this->renderPartial('_form', array(
        'saleEstimation' => $saleEstimation,
        'customerName' => $customerName,
        'branches' => $branches,
        'isSubmitted' => $isSubmitted,
        'vehicle' => $vehicle,
        'vehicleDataProvider' => $vehicleDataProvider,
        'branch' => $branch,
    )); ?>
</div>