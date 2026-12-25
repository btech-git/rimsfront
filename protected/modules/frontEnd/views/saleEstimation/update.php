<?php
/* @var $this RegistrationTransactionController */
/* @var $generalRepairRegistration->header RegistrationTransaction */

$this->breadcrumbs=array(
	'Estimasi Penjualan'=>array('admin'),
	$saleEstimation->header->id=>array('view','id'=>$saleEstimation->header->id),
	'Update',
);
?>

<div class="page-header d-print-none">
    <h1 class="page-title">Ubah Estimasi <?php echo CHtml::encode($saleEstimation->header->transaction_number); ?></h1>
    <div class="page-actions">
        <?php echo CHtml::link('<i class="bi-arrow-left"></i> Detail', array('view', 'id' => $saleEstimation->header->id), array('class' => 'btn btn-outline-secondary btn-sm')); ?>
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
        'vehicle' => $vehicle,
        'customer' => $customer,
        'branches' => $branches,
        'isSubmitted' => $isSubmitted,
        'vehicleId' => $vehicleId,
        'branch' => $branch,
    )); ?>
</div>
	