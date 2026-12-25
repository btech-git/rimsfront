<?php
/* @var $this RegistrationTransactionController */
/* @var $data RegistrationTransaction */

$this->breadcrumbs = array(
    'Registration Transactions' => array('admin'),
    'Manage',
);
?>

<div class="page-header d-print-none">
    <h1 class="page-title">Registrasi GR/BR</h1>
</div>

<div id="registration_data_container">
    <?php $this->renderPartial('_registrationDataTable', array(
        'model' => $model,
        'dataProvider' => $dataProvider,
        'customerName' => $customerName,
        'plateNumber' => $plateNumber,
    )); ?>
</div>
