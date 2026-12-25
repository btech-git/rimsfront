<?php
/* @var $this RegistrationTransactionController */
/* @var $model RegistrationTransaction */

$this->breadcrumbs=array(
	'Body Repair Registration'=>array('admin'),
	'Generate WO',
);
?>

<div class="page-header d-print-none">
    <h1 class="page-title">Buat Work Order <?php echo CHtml::encode($bodyRepair->header->transaction_number); ?></h1>
    <div class="page-actions">
        <?php echo CHtml::link('<i class="bi-arrow-left"></i> Detail', array('view', 'id' => $bodyRepair->header->id), array('class' => 'btn btn-outline-secondary btn-sm')); ?>
    </div>
</div>

<div class="form">
    <?php $form = $this->beginWidget('CActiveForm', array(
        'id' => 'registration-transaction-form',
        'htmlOptions' => array('enctype' => 'multipart/form-data'),
        'enableAjaxValidation' => false,
    )); ?>

    <?php echo $form->errorSummary($bodyRepair->header); ?>

    <fieldset class="form-section">
        <legend class="form-section-title">Work Order</legend>
        <div class="row">
            <div class="col">
                <?php echo CHtml::label('Work Order #', false, array('class' => 'form-label')); ?>
                <?php echo CHtml::textField('WorkOrderNumber', $bodyRepair->header->work_order_number, array('readonly' => true, 'class' => 'form-control')); ?>
            </div>
            <div class="col">
                <?php echo $form->labelEx($bodyRepair->header, 'work_order_date', array('class' => 'form-label', 'label' => 'Tanggal Work Order')); ?>
                <?php $this->widget('zii.widgets.jui.CJuiDatePicker', array(
                    'model' => $bodyRepair->header,
                    'attribute' => "work_order_date",
                    'options' => array(
                        'dateFormat' => 'yy-mm-dd',
                        'changeMonth' => true,
                        'changeYear' => true,
                    ),
                    'htmlOptions' => array(
                        'readonly' => true,
                        'class' => 'form-control readonly-form-input',
                    ),
                )); ?>
                <?php echo $form->error($bodyRepair->header, 'work_order_date'); ?>
            </div>
        </div>
    </fieldset>

    <table class="table detail-table">
        <tbody>
            <tr>
                <td>Transaction #</td>
                <td><?php echo CHtml::encode($bodyRepair->header->transaction_number); ?></td>
                <td>Tanggal</td>
                <td><?php echo CHtml::encode($bodyRepair->header->transaction_date); ?></td>
            </tr>
            <tr>
                <td>Status</td>
                <td><?php echo Ui::status($bodyRepair->header->status); ?></td>
                <td>Repair Type</td>
                <td><?php echo CHtml::encode($bodyRepair->header->repair_type); ?></td>
            </tr>
            <tr>
                <td>Branch</td>
                <td><?php echo CHtml::encode(CHtml::value($bodyRepair->header, 'branch.name')); ?></td>
                <td>User</td>
                <td><?php echo CHtml::encode(CHtml::value($bodyRepair->header, 'user.username')); ?></td>
            </tr>
            <tr>
                <td>Mekanik</td>
                <td><?php echo CHtml::encode(CHtml::value($bodyRepair->header, 'employeeIdAssignMechanic.name')); ?></td>
                <td>KM</td>
                <td><?php echo CHtml::encode($bodyRepair->header->vehicle_mileage); ?></td>
            </tr>
            <tr>
                <td>Customer Work Order #</td>
                <td><?php echo CHtml::encode($bodyRepair->header->customer_work_order_number); ?></td>
                <td>Problem</td>
                <td><?php echo CHtml::encode($bodyRepair->header->problem); ?></td>
            </tr>
        </tbody>
    </table>

    <?php $this->widget('zii.widgets.jui.CJuiTabs', array(
            'tabs' => array(
                'Customer & Vehicle Info' => array(
                    'id' => 'info1',
                    'content' => $this->renderPartial('_infoCustomerVehicle', array(
                        'registrationTransaction' => $bodyRepair,
                        'customer' => $customer,
                        'vehicleData' => $vehicle,
                    ), true)
                ),
                'History' => array(
                    'id' => 'info2',
                    'content' => $this->renderPartial('_infoHistory', array(
                        'model' => $vehicle,
                    ), true)
                ),
            ),
            // additional javascript options for the tabs plugin
            'options' => array(
                'collapsible' => true,
            ),
            // set id for this widgets
            'id' => 'view_tab',
        )); ?>

    <div class="form-actions">
        <?php echo CHtml::submitButton('Batal', array('name' => 'Cancel', 'class' => 'btn btn-outline-secondary')); ?>
        <?php echo CHtml::submitButton('Simpan', array('name' => 'Submit', 'confirm' => 'Buat Work Order ini?', 'class' => 'btn btn-primary')); ?>
        <?php echo IdempotentManager::generate(); ?>
    </div>

    <?php $this->endWidget(); ?>
</div>
