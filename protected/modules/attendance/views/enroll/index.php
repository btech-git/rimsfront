<?php
/* @var $this EnrollController */
/* @var $dataProvider CActiveDataProvider */
/* @var $profiles EmployeeFaceProfile[] keyed by employee_id */
/* @var $branches array */
?>
<div class="page-header">
    <h1 class="page-title">Daftar Wajah Karyawan</h1>
</div>
<?php $this->renderPartial('/_nav'); ?>

<?php echo CHtml::beginForm(array('index'), 'get', array('class' => 'filter-bar row g-2')); ?>
    <div class="col-md-4">
        <?php echo CHtml::textField('name', $name, array('class' => 'form-control', 'placeholder' => 'Nama karyawan')); ?>
    </div>
    <div class="col-md-3">
        <?php echo CHtml::dropDownList('branch_id', $branchId, $branches, array('class' => 'form-select', 'empty' => '-- Semua cabang --')); ?>
    </div>
    <div class="col-md-3">
        <?php echo CHtml::dropDownList('enrolled', $enrolled, array('1' => 'Sudah terdaftar', '0' => 'Belum terdaftar'), array('class' => 'form-select', 'empty' => '-- Semua status --')); ?>
    </div>
    <div class="col-md-2 d-grid">
        <?php echo CHtml::submitButton('Cari', array('class' => 'btn btn-primary', 'name' => '')); ?>
    </div>
<?php echo CHtml::endForm(); ?>

<div class="table-responsive table-list">
<table class="table table-hover align-middle">
    <thead>
        <tr>
            <th style="width: 64px">Foto</th>
            <th>Kode</th>
            <th>Nama</th>
            <th>Cabang</th>
            <th>Status Wajah</th>
            <th class="text-end">Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($dataProvider->getData() as $employee): ?>
            <?php $profile = isset($profiles[$employee->id]) ? $profiles[$employee->id] : null; ?>
            <tr>
                <td>
                    <?php if ($profile !== null): ?>
                        <img src="<?php echo $this->createUrl('photo', array('employeeId' => $employee->id, 'v' => strtotime($profile->updated_datetime ? $profile->updated_datetime : $profile->created_datetime))); ?>" class="rounded" style="width: 48px; height: 48px; object-fit: cover" alt="" loading="lazy" />
                    <?php else: ?>
                        <i class="bi-person-bounding-box fs-3 text-muted"></i>
                    <?php endif; ?>
                </td>
                <td><?php echo CHtml::encode($employee->code); ?></td>
                <td><?php echo CHtml::encode($employee->name); ?></td>
                <td><?php echo CHtml::encode(isset($branches[$employee->branch_id]) ? $branches[$employee->branch_id] : ''); ?></td>
                <td>
                    <?php if ($profile !== null): ?>
                        <span class="badge bg-success">Terdaftar</span>
                        <span class="text-muted"><?php echo (int) $profile->getSampleCount(); ?> sampel</span>
                    <?php else: ?>
                        <span class="badge bg-secondary">Belum</span>
                    <?php endif; ?>
                </td>
                <td class="text-end">
                    <?php echo CHtml::link($profile === null ? 'Daftarkan' : 'Daftar ulang', array('create', 'employeeId' => $employee->id), array('class' => 'btn btn-sm btn-outline-primary')); ?>
                    <?php if ($profile !== null): ?>
                        <?php echo CHtml::beginForm(array('delete', 'employeeId' => $employee->id), 'post', array('class' => 'd-inline', 'onsubmit' => 'return confirm(' . CJSON::encode('Hapus data wajah ' . $employee->name . '?') . ');')); ?>
                            <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                        <?php echo CHtml::endForm(); ?>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if ($dataProvider->getItemCount() === 0): ?>
            <tr><td colspan="6" class="text-center text-muted">Tidak ada data.</td></tr>
        <?php endif; ?>
    </tbody>
</table>
</div>
<?php $this->widget('CLinkPager', array('pages' => $dataProvider->pagination, 'header' => '', 'htmlOptions' => array('class' => 'pagination pagination-sm'), 'selectedPageCssClass' => 'active', 'cssFile' => false)); ?>
