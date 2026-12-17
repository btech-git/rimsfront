<?php
/* @var $this DeviceController */
/* @var $device AttendanceDevice */
/* @var $current AttendanceDevice|null */
/* @var $branches array */
?>
<h3>Daftarkan Perangkat Ini</h3>
<?php $this->renderPartial('/_nav'); ?>

<?php if ($current !== null): ?>
    <div class="alert alert-info small">
        Perangkat ini sudah terdaftar sebagai <strong><?php echo CHtml::encode($current->name); ?></strong>
        untuk cabang <strong><?php echo CHtml::encode($current->getBranchName()); ?></strong>.
        Mendaftarkan ulang akan menonaktifkan pendaftaran lama.
    </div>
<?php endif; ?>

<?php echo CHtml::beginForm(array('register'), 'post', array('style' => 'max-width: 420px')); ?>
    <?php echo CHtml::errorSummary($device, null, null, array('class' => 'alert alert-danger small')); ?>
    <div class="mb-2">
        <?php echo CHtml::activeLabel($device, 'branch_id', array('class' => 'form-label')); ?>
        <?php echo CHtml::activeDropDownList($device, 'branch_id', $branches, array('class' => 'form-select', 'empty' => '-- Pilih cabang --')); ?>
    </div>
    <div class="mb-3">
        <?php echo CHtml::activeLabel($device, 'name', array('class' => 'form-label')); ?>
        <?php echo CHtml::activeTextField($device, 'name', array('class' => 'form-control', 'placeholder' => 'Contoh: Tablet lobi', 'maxlength' => 60)); ?>
    </div>
    <button type="submit" class="btn btn-success">Daftarkan</button>
    <?php echo CHtml::link('Batal', array('index'), array('class' => 'btn btn-link')); ?>
<?php echo CHtml::endForm(); ?>
