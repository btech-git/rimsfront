<?php
/* @var $this LogController */
/* @var $log EmployeeAttendanceLog */
/* @var $threshold float */
$lat = (float) $log->latitude;
$lng = (float) $log->longitude;
$delta = 0.003;
$mapEmbed = 'https://www.openstreetmap.org/export/embed.html?bbox=' . rawurlencode(($lng - $delta) . ',' . ($lat - $delta) . ',' . ($lng + $delta) . ',' . ($lat + $delta)) . '&layer=mapnik&marker=' . rawurlencode($lat . ',' . $lng);
?>
<div class="page-header">
    <h1 class="page-title">Detail Absensi</h1>
    <div class="page-actions">
        <?php echo CHtml::link('<i class="bi-arrow-left"></i> Daftar', array('index'), array('class' => 'btn btn-outline-secondary btn-sm')); ?>
    </div>
</div>
<?php $this->renderPartial('/_messages'); ?>

<div class="row g-3">
    <div class="col-md-4">
        <div class="small text-muted mb-1">Foto absensi</div>
        <img src="<?php echo $this->createUrl('photo', array('id' => $log->id)); ?>" class="img-fluid rounded border" alt="Foto absensi" />
    </div>
    <div class="col-md-3">
        <div class="small text-muted mb-1">Foto referensi</div>
        <?php if (!empty($log->employee_id)): ?>
            <img src="<?php echo $this->createUrl('enroll/photo', array('employeeId' => $log->employee_id)); ?>" class="img-fluid rounded border" alt="Foto referensi" onerror="this.replaceWith(document.createTextNode('Tidak ada foto referensi.'))" />
        <?php else: ?>
            <p class="text-muted small">Wajah tidak cocok dengan karyawan mana pun.</p>
        <?php endif; ?>
    </div>
    <div class="col-md-5">
        <table class="table detail-table detail-pairs">
            <tr><td>Karyawan</td><td><?php echo CHtml::encode($log->getEmployeeName()); ?></td></tr>
            <tr><td>Cabang (perangkat)</td><td><?php echo CHtml::encode(($log->branch ? $log->branch->name : '') . ($log->device ? ' - ' . $log->device->name : '')); ?></td></tr>
            <tr><td>Jenis</td><td><?php echo CHtml::encode($log->getTypeLabel()); ?></td></tr>
            <tr><td>Waktu server</td><td><?php echo CHtml::encode(date('d/m/Y H:i:s', strtotime($log->log_datetime))); ?></td></tr>
            <tr><td>Waktu perangkat</td><td><?php echo CHtml::encode($log->device_datetime); ?></td></tr>
            <tr>
                <td>Verifikasi wajah</td>
                <td>
                    <span class="badge <?php echo $log->verification_status === EmployeeAttendanceLog::STATUS_VERIFIED ? 'bg-success' : 'bg-danger'; ?>"><?php echo CHtml::encode($log->getStatusLabel()); ?></span>
                    jarak terdekat <?php echo CHtml::encode($log->face_distance); ?> (batas <?php echo CHtml::encode($threshold); ?>)
                </td>
            </tr>
            <tr><td>Koordinat</td><td><?php echo CHtml::link(CHtml::encode($log->latitude . ', ' . $log->longitude), $log->getMapUrl(), array('target' => '_blank', 'rel' => 'noopener')); ?></td></tr>
            <tr>
                <td>Akurasi GPS</td>
                <td>
                    <?php echo $log->location_accuracy !== null ? (int) round($log->location_accuracy) . ' m' : '-'; ?>
                    <?php if ($this->module->warnLocationAccuracy > 0 && $log->location_accuracy > $this->module->warnLocationAccuracy): ?>
                        <span class="badge bg-warning text-dark">Lokasi perkiraan</span>
                    <?php endif; ?>
                </td>
            </tr>
            <tr><td>IP</td><td><?php echo CHtml::encode($log->ip_address); ?></td></tr>
            <tr><td>Perangkat</th><td class="small text-break"><?php echo CHtml::encode($log->user_agent); ?></td></tr>
        </table>
    </div>
    <div class="col-12">
        <iframe src="<?php echo CHtml::encode($mapEmbed); ?>" style="width: 100%; height: 320px; border: 0" class="rounded" loading="lazy" title="Peta lokasi"></iframe>
    </div>
</div>
