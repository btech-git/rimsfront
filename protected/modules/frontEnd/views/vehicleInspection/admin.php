<?php
/* @var $this VehicleInspectionController */
/* @var $model VehicleInspection */

$this->breadcrumbs = array(
    'Vehicle Inspections' => array('admin'),
    'Vehicle List',
);
?>

<div class="page-header d-print-none">
    <h1 class="page-title">Inspeksi Kendaraan</h1>
</div>

<div id="registration_data_container">
    <?php $this->renderPartial('_vehicleInspectionDataTable', array(
        'registrationTransaction' => $registrationTransaction,
        'registrationTransactionDataProvider' => $registrationTransactionDataProvider,
        'customerName' => $customerName,
        'plateNumber' => $plateNumber,
    )); ?>
</div>
