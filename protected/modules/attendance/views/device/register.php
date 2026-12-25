<?php
/* @var $this DeviceController */
/* @var $device AttendanceDevice */
/* @var $current AttendanceDevice|null */
/* @var $branches array */
?>
<div class="page-header">
    <h1 class="page-title">Daftarkan Perangkat Ini</h1>
    <div class="page-actions">
        <?php echo CHtml::link('<i class="bi-arrow-left"></i> Daftar', array('index'), array('class' => 'btn btn-outline-secondary btn-sm')); ?>
    </div>
</div>
<?php $this->renderPartial('/_messages'); ?>

<?php if ($current !== null): ?>
    <div class="alert alert-info small">
        Perangkat ini sudah terdaftar sebagai <strong><?php echo CHtml::encode($current->name); ?></strong>
        untuk cabang <strong><?php echo CHtml::encode($current->getBranchName()); ?></strong>.
        Mendaftarkan ulang akan menonaktifkan pendaftaran lama.
    </div>
<?php endif; ?>

<?php echo CHtml::beginForm(array('register'), 'post', array('class' => 'form-narrow')); ?>
    <?php echo CHtml::errorSummary($device, null, null, array('class' => 'alert alert-danger small')); ?>
    <fieldset class="form-section">
    <div class="mb-3">
        <?php echo CHtml::activeLabel($device, 'branch_id', array('class' => 'form-label')); ?>
        <?php echo CHtml::activeDropDownList($device, 'branch_id', $branches, array('class' => 'form-select', 'empty' => 'Pilih cabang')); ?>
    </div>
    <div class="mb-3">
        <?php echo CHtml::activeLabel($device, 'name', array('class' => 'form-label')); ?>
        <?php echo CHtml::activeTextField($device, 'name', array('class' => 'form-control', 'placeholder' => 'Contoh: Tablet lobi', 'maxlength' => 60)); ?>
    </div>
    </fieldset>
    <div class="form-actions">
        <?php echo CHtml::link('Batal', array('index'), array('class' => 'btn btn-outline-secondary')); ?>
        <button type="submit" class="btn btn-primary">Daftarkan</button>
    </div>
<?php echo CHtml::endForm(); ?>
