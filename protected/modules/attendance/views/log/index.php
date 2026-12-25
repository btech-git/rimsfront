<?php
/* @var $this LogController */
/* @var $model EmployeeAttendanceLog */
/* @var $dataProvider CActiveDataProvider */
/* @var $branches array */
?>
<div class="page-header">
    <h1 class="page-title">Log Absensi</h1>
</div>
<?php $this->renderPartial('/_nav'); ?>
<?php $this->renderPartial('_filter', array('model' => $model, 'branches' => $branches, 'showStatus' => true)); ?>

<div class="table-responsive table-list">
<table class="table table-hover align-middle">
    <thead>
        <tr>
            <th style="width: 64px">Foto</th>
            <th>Waktu</th>
            <th>Karyawan</th>
            <th>Cabang</th>
            <th>Jenis</th>
            <th>Verifikasi</th>
            <th>Lokasi</th>
            <th></th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($dataProvider->getData() as $log): ?>
            <tr class="<?php echo $log->verification_status === EmployeeAttendanceLog::STATUS_REJECTED ? 'table-danger' : ''; ?>">
                <td>
                    <a href="<?php echo $this->createUrl('view', array('id' => $log->id)); ?>">
                        <img src="<?php echo $this->createUrl('photo', array('id' => $log->id)); ?>" class="rounded" style="width: 48px; height: 48px; object-fit: cover" alt="" loading="lazy" />
                    </a>
                </td>
                <td class="text-nowrap"><?php echo CHtml::encode(date('d/m/Y H:i:s', strtotime($log->log_datetime))); ?></td>
                <td><?php echo CHtml::encode($log->getEmployeeName()); ?></td>
                <td>
                    <?php echo CHtml::encode($log->branch ? $log->branch->name : ''); ?>
                    <?php if ($log->device): ?><div class="text-muted"><?php echo CHtml::encode($log->device->name); ?></div><?php endif; ?>
                </td>
                <td><span class="badge <?php echo $log->log_type === EmployeeAttendanceLog::TYPE_IN ? 'bg-success' : ($log->log_type === EmployeeAttendanceLog::TYPE_OUT ? 'bg-danger' : 'bg-secondary'); ?>"><?php echo CHtml::encode($log->getTypeLabel()); ?></span></td>
                <td>
                    <?php echo CHtml::encode($log->getStatusLabel()); ?>
                    <span class="text-muted">(<?php echo CHtml::encode($log->face_distance); ?>)</span>
                </td>
                <td class="text-nowrap">
                    <?php echo CHtml::link('<i class="bi-geo-alt"></i> ' . CHtml::encode(round($log->latitude, 5) . ', ' . round($log->longitude, 5)), $log->getMapUrl(), array('target' => '_blank', 'rel' => 'noopener')); ?>
                    <?php if ($log->location_accuracy !== null): ?>
                        <?php $approximate = $this->module->warnLocationAccuracy > 0 && $log->location_accuracy > $this->module->warnLocationAccuracy; ?>
                        <span class="<?php echo $approximate ? 'badge bg-warning text-dark' : 'text-muted'; ?>" title="<?php echo $approximate ? 'Lokasi perkiraan (bukan GPS)' : ''; ?>">&plusmn;<?php echo (int) round($log->location_accuracy); ?> m</span>
                    <?php endif; ?>
                </td>
                <td><?php echo CHtml::link('Detail', array('view', 'id' => $log->id), array('class' => 'btn btn-sm btn-outline-secondary')); ?></td>
            </tr>
        <?php endforeach; ?>
        <?php if ($dataProvider->getItemCount() === 0): ?>
            <tr><td colspan="8" class="text-center text-muted">Tidak ada data.</td></tr>
        <?php endif; ?>
    </tbody>
</table>
</div>
<div class="text-muted small mb-2">Total <?php echo (int) $dataProvider->getTotalItemCount(); ?> data. Angka dalam kurung adalah jarak wajah (batas cocok: <?php echo CHtml::encode($this->module->matchThreshold); ?>, makin kecil makin mirip).</div>
<?php $this->widget('CLinkPager', array('pages' => $dataProvider->pagination, 'header' => '', 'htmlOptions' => array('class' => 'pagination pagination-sm'), 'selectedPageCssClass' => 'active', 'cssFile' => false)); ?>
