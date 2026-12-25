<?php
/* @var $this DeviceController */
/* @var $devices AttendanceDevice[] */
/* @var $current AttendanceDevice|null */
?>
<div class="page-header">
    <h1 class="page-title">Perangkat Absensi</h1>
    <div class="page-actions">
        <?php echo CHtml::link('<i class="bi-plus-lg"></i> Daftarkan perangkat ini', array('register'), array('class' => 'btn btn-primary btn-sm')); ?>
    </div>
</div>
<?php $this->renderPartial('/_messages'); ?>

<p class="text-muted">
    <?php if ($current !== null): ?>
        Perangkat ini: <strong><?php echo CHtml::encode($current->name); ?></strong> (<?php echo CHtml::encode($current->getBranchName()); ?>)
    <?php else: ?>
        Perangkat ini belum didaftarkan.
    <?php endif; ?>
</p>

<div class="table-responsive table-list">
<table class="table table-hover align-middle">
    <thead>
        <tr>
            <th>Nama Perangkat</th>
            <th>Cabang</th>
            <th>Didaftarkan</th>
            <th>Terakhir Dipakai</th>
            <th>Status</th>
            <th class="text-end">Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($devices as $device): ?>
            <tr class="<?php echo $device->is_active ? '' : 'text-muted'; ?>">
                <td>
                    <?php echo CHtml::encode($device->name); ?>
                    <?php if ($current !== null && (int) $current->id === (int) $device->id): ?>
                        <span class="badge bg-info text-dark">perangkat ini</span>
                    <?php endif; ?>
                </td>
                <td><?php echo CHtml::encode($device->getBranchName()); ?></td>
                <td><?php echo CHtml::encode(date('d/m/Y H:i', strtotime($device->created_datetime))); ?></td>
                <td><?php echo $device->last_used_datetime ? CHtml::encode(date('d/m/Y H:i', strtotime($device->last_used_datetime))) : '-'; ?></td>
                <td><?php echo $device->is_active ? '<span class="badge bg-success">Aktif</span>' : '<span class="badge bg-secondary">Nonaktif</span>'; ?></td>
                <td class="text-end">
                    <?php if ($device->is_active): ?>
                        <?php echo CHtml::beginForm(array('revoke', 'id' => $device->id), 'post', array('class' => 'd-inline', 'onsubmit' => 'return confirm(' . CJSON::encode('Nonaktifkan perangkat ' . $device->name . '?') . ');')); ?>
                            <button type="submit" class="btn btn-sm btn-outline-danger">Nonaktifkan</button>
                        <?php echo CHtml::endForm(); ?>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (empty($devices)): ?>
            <tr><td colspan="6" class="text-center text-muted">Belum ada perangkat.</td></tr>
        <?php endif; ?>
    </tbody>
</table>
</div>
<p class="text-muted small">
    Cara mendaftarkan: buka RIMS di ponsel/tablet absensi, login sebagai HRD, buka menu ini lalu pilih "Daftarkan perangkat ini".
    Setelah itu boleh logout; perangkat akan tetap terdaftar untuk cabang yang dipilih.
</p>
