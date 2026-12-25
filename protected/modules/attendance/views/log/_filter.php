<?php
/* @var $this LogController */
/* @var $model EmployeeAttendanceLog */
/* @var $branches array */
/* @var $showStatus boolean */
?>
<?php echo CHtml::beginForm(array($this->action->id), 'get', array('class' => 'row g-2 mb-3 align-items-end')); ?>
    <div class="col-6 col-md-2">
        <label class="form-label small mb-0">Dari</label>
        <?php echo CHtml::activeDateField($model, 'start_date', array('class' => 'form-control form-control-sm')); ?>
    </div>
    <div class="col-6 col-md-2">
        <label class="form-label small mb-0">Sampai</label>
        <?php echo CHtml::activeDateField($model, 'end_date', array('class' => 'form-control form-control-sm')); ?>
    </div>
    <div class="col-md-2">
        <label class="form-label small mb-0">Karyawan</label>
        <?php echo CHtml::activeTextField($model, 'employee_name', array('class' => 'form-control form-control-sm', 'placeholder' => 'Nama')); ?>
    </div>
    <div class="col-md-2">
        <label class="form-label small mb-0">Cabang</label>
        <?php echo CHtml::activeDropDownList($model, 'branch_id', $branches, array('class' => 'form-select form-select-sm', 'empty' => '-- Semua --')); ?>
    </div>
    <?php if (!empty($showStatus)): ?>
        <div class="col-6 col-md-1">
            <label class="form-label small mb-0">Jenis</label>
            <?php echo CHtml::activeDropDownList($model, 'log_type', EmployeeAttendanceLog::typeLabels(), array('class' => 'form-select form-select-sm', 'empty' => 'Semua')); ?>
        </div>
        <div class="col-6 col-md-2">
            <label class="form-label small mb-0">Verifikasi</label>
            <?php echo CHtml::activeDropDownList($model, 'verification_status', EmployeeAttendanceLog::statusLabels(), array('class' => 'form-select form-select-sm', 'empty' => 'Semua')); ?>
        </div>
    <?php endif; ?>
    <div class="col-md-1 d-grid">
        <?php echo CHtml::submitButton('Cari', array('class' => 'btn btn-primary btn-sm', 'name' => '')); ?>
    </div>
<?php echo CHtml::endForm(); ?>
