<?php
/* @var $this RegistrationTransactionController */
/* @var $data RegistrationTransaction */

$this->breadcrumbs = array(
    'Registration Transactions' => array('admin'),
    'Manage',
);
?>

<div class="page-header d-print-none">
    <h1 class="page-title">Estimasi Belum Diproses</h1>
</div>

<div id="sale_estimation_data_container">
    <?php $this->renderPartial('_saleEstimationDataTable', array(
        'model' => $model,
        'dataProvider' => $dataProvider,
        'customerName' => $customerName,
        'plateNumber' => $plateNumber,
        'vehicleId' => $vehicleId,
    )); ?>
</div>
