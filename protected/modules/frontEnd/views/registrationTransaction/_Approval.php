<?php
/* @var $this RegistrationTransactionController */
/* @var $registrationTransaction RegistrationTransaction */
/* @var $model RegistrationApproval */
/* @var $historis RegistrationApproval[] */
/* @var $form CActiveForm */
?>
<table class="table detail-table">
    <tbody>
        <tr>
            <td>Registration #</td>
            <td><?php echo CHtml::encode($registrationTransaction->transaction_number); ?></td>
            <td>Tanggal</td>
            <td><?php echo CHtml::encode($registrationTransaction->transaction_date); ?></td>
        </tr>
        <tr>
            <td>Grand Total</td>
            <td><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $registrationTransaction->grand_total)); ?></td>
            <td>Status</td>
            <td><?php echo Ui::status($registrationTransaction->status); ?></td>
        </tr>
    </tbody>
</table>

<div class="panel">
    <h2>Riwayat Revisi</h2>
    <?php if ($historis != null): ?>
        <div class="table-responsive">
        <table class="table table-bordered">
        <thead>
            <tr>
                <th>Status</th>
                <th>Revisi</th>
                <th>Tanggal</th>
                <th>Catatan</th>
                <th>Supervisor</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($historis as $key => $history): ?>
                <tr>
                    <td><?php echo Ui::status($history->approval_type); ?></td>
                    <td><?php echo $history->revision; ?></td>
                    <td><?php echo $history->date; ?></td>
                    <td><?php echo CHtml::encode($history->note); ?></td>
                    <td><?php echo CHtml::encode(CHtml::value($history, 'supervisor.username')); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
        </div>
    <?php else: ?>
        <p class="page-note mb-0">Belum ada riwayat revisi.</p>
    <?php endif; ?>
</div>

<div class="form">
    <?php $form = $this->beginWidget('CActiveForm', array(
        'id' => 'transaction-request-order-form',
        'enableAjaxValidation' => false,
    )); ?>

    <?php echo $form->hiddenField($model, 'registration_transaction_id', array('value' => $registrationTransaction->id)); ?>
    <?php echo $form->hiddenField($model, 'supervisor_id', array('value' => Yii::app()->user->getId())); ?>
    <?php echo $form->error($model, 'supervisor_id'); ?>

    <fieldset class="form-section">
        <legend class="form-section-title">Persetujuan</legend>
        <div class="row">
            <div class="col">
                <?php echo $form->labelEx($model, 'approval_type', array('class' => 'form-label', 'label' => 'Keputusan')); ?>
                <?php echo $form->dropDownList($model, 'approval_type', array(
                    'Revised' => 'Need Revision', 
                    'Rejected' => 'Rejected', 
                    'Approved' => 'Approved'
                ), array('prompt' => 'Pilih Keputusan', 'class' => 'form-select')); ?>
                <?php echo $form->error($model, 'approval_type'); ?>
            </div>
            <div class="col">
                <?php echo $form->labelEx($model, 'date', array('class' => 'form-label', 'label' => 'Tanggal')); ?>
                <?php echo $form->textField($model, 'date', array('readonly' => true, 'class' => 'form-control')); ?>
                <?php echo $form->error($model, 'date'); ?>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <?php echo $form->labelEx($model, 'revision', array('class' => 'form-label', 'label' => 'Revisi')); ?>
                <?php echo $form->textField($model, 'revision', array('value' => count($historis), 'readonly' => true, 'class' => 'form-control')); ?>
                <?php echo $form->error($model, 'revision'); ?>
            </div>
            <div class="col">
                <?php echo CHtml::label('Supervisor', false, array('class' => 'form-label')); ?>
                <?php echo CHtml::textField('SupervisorName', Yii::app()->user->getName(), array('readonly' => true, 'class' => 'form-control')); ?>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <?php echo $form->labelEx($model, 'note', array('class' => 'form-label', 'label' => 'Catatan')); ?>
                <?php echo $form->textArea($model, 'note', array('rows' => 4, 'class' => 'form-control')); ?>
                <?php echo $form->error($model, 'note'); ?>
            </div>
        </div>
    </fieldset>

    <div class="form-actions">
        <?php echo CHtml::submitButton('Simpan', array('class' => 'btn btn-primary')); ?>
    </div>

    <?php $this->endWidget(); ?>
</div><!-- form -->
