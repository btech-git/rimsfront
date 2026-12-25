<?php
/* @var $this LogController */
/* @var $model EmployeeAttendanceLog */
/* @var $rows array */
/* @var $branches array */

$formatTime = function ($datetime) {
    return $datetime ? date('H:i', strtotime($datetime)) : '-';
};
?>
<div class="page-header">
    <h1 class="page-title">Rekap Absensi Harian</h1>
</div>
<?php $this->renderPartial('/_messages'); ?>
<?php $this->renderPartial('_filter', array('model' => $model, 'branches' => $branches, 'showStatus' => false)); ?>

<div class="table-responsive table-list">
<table class="table table-hover align-middle">
    <thead>
        <tr>
            <th>Tanggal</th>
            <th>Karyawan</th>
            <th>Cabang</th>
            <th>Jadwal</th>
            <th>Masuk</th>
            <th>Pulang</th>
            <th>Durasi</th>
            <th>Keterangan</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($rows as $row): ?>
            <?php
            $notes = array();
            if ($row['first_in'] && $row['scheduled_in'] && date('H:i:s', strtotime($row['first_in'])) > $row['scheduled_in']) {
                $notes[] = '<span class="badge bg-warning text-dark">Terlambat</span>';
            }
            if (!$row['last_out']) {
                $notes[] = '<span class="badge bg-secondary">Belum pulang</span>';
            }
            if (!$row['first_in']) {
                $notes[] = '<span class="badge bg-secondary">Tanpa absen masuk</span>';
            }
            $duration = '-';
            if ($row['first_in'] && $row['last_out'] && strtotime($row['last_out']) > strtotime($row['first_in'])) {
                $minutes = (int) floor((strtotime($row['last_out']) - strtotime($row['first_in'])) / 60);
                $duration = sprintf('%d j %02d m', floor($minutes / 60), $minutes % 60);
            }
            ?>
            <tr>
                <td class="text-nowrap"><?php echo CHtml::encode(date('d/m/Y', strtotime($row['log_date']))); ?></td>
                <td><?php echo CHtml::encode($row['employee_name']); ?></td>
                <td><?php echo CHtml::encode($row['branch_name']); ?></td>
                <td class="text-nowrap"><?php echo CHtml::encode(substr($row['scheduled_in'], 0, 5) . ' - ' . substr($row['scheduled_out'], 0, 5)); ?></td>
                <td><?php echo CHtml::encode($formatTime($row['first_in'])); ?></td>
                <td><?php echo CHtml::encode($formatTime($row['last_out'])); ?></td>
                <td class="text-nowrap"><?php echo CHtml::encode($duration); ?></td>
                <td><?php echo implode(' ', $notes); ?></td>
            </tr>
        <?php endforeach; ?>
        <?php if (empty($rows)): ?>
            <tr><td colspan="8" class="text-center text-muted">Tidak ada data.</td></tr>
        <?php endif; ?>
    </tbody>
</table>
</div>
<p class="text-muted small">Hanya absensi yang terverifikasi yang dihitung. Masuk = absen masuk pertama, Pulang = absen pulang terakhir pada tanggal tersebut.</p>
