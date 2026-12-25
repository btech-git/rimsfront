<?php
/* @var $this TransaksiOrderPenjualanController */
/* @var $model TransaksiOrderPenjualan */

$this->breadcrumbs=array(
    'Registration Transactions'=>array('admin'),
    $registrationTransaction->id=>array('view','id'=>$registrationTransaction->id),
    'Update',
);

$this->menu=array(
    array('label'=>'List RegistrationTransaction', 'url'=>array('index')),
    array('label'=>'Create RegistrationTransaction', 'url'=>array('create')),
    array('label'=>'View RegistrationTransaction', 'url'=>array('view', 'id'=>$registrationTransaction->id)),
    array('label'=>'Manage RegistrationTransaction', 'url'=>array('admin')),
);
?>

<div class="page-header d-print-none">
    <h1 class="page-title">Persetujuan Registrasi <?php echo CHtml::encode($registrationTransaction->transaction_number); ?></h1>
    <div class="page-actions">
        <?php echo CHtml::link('<i class="bi-arrow-left"></i> Detail', array('view', 'id' => $registrationTransaction->id), array('class' => 'btn btn-outline-secondary btn-sm')); ?>
    </div>
</div>

<div id="maOutcontent">
    <?php echo $this->renderPartial('_Approval', array(
        'model' => $model,
        'registrationTransaction' => $registrationTransaction,
        'historis' => $historis
    )); ?>
</div>

