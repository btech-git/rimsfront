<?php
/* @var $this VehicleInspectionController */
/* @var $vehicleInspection VehicleInspections */

$header = $vehicleInspection->header;

$this->breadcrumbs = array(
    'Vehicle Inspections' => array('admin'),
    'View Vehicle Inspection ' . CHtml::value($header, 'vehicle.plate_number'),
);
?>

<div class="page-header d-print-none">
    <h1 class="page-title">Inspeksi <?php echo CHtml::encode(CHtml::value($header, 'vehicle.plate_number')); ?></h1>
    <div class="page-actions">
        <?php echo CHtml::link('<i class="bi-arrow-left"></i> Daftar', array('/frontEnd/vehicleInspection/admin'), array('class' => 'btn btn-outline-secondary btn-sm')); ?>
        <?php echo CHtml::link('<i class="bi-printer"></i> Cetak', array('/frontEnd/vehicleInspection/printPdf', 'id' => $header->id), array('class' => 'btn btn-outline-secondary btn-sm', 'target' => '_blank')); ?>
        <?php echo CHtml::link('<i class="bi-pencil"></i> Ubah', array('/frontEnd/vehicleInspection/update', 'id' => $header->id, 'vehicleId' => $header->vehicle_id, 'wonumber' => $header->work_order_number), array('class' => 'btn btn-primary btn-sm')); ?>
    </div>
</div>

<table class="table detail-table">
    <tbody>
        <tr>
            <td>Mobil Tipe</td>
            <td>
                <?php echo CHtml::encode(CHtml::value($header, 'vehicle.carMake.name')); ?> -
                <?php echo CHtml::encode(CHtml::value($header, 'vehicle.carModel.name')); ?> -
                <?php echo CHtml::encode(CHtml::value($header, 'vehicle.carSubModel.name')); ?>
            </td>
            <td>Work Order #</td>
            <td><?php echo CHtml::encode($header->work_order_number); ?></td>
        </tr>
        <tr>
            <td>Jenis Inspeksi</td>
            <td><?php echo CHtml::encode(CHtml::value($header, 'inspection.name')); ?></td>
            <td>Kode Inspeksi</td>
            <td><?php echo CHtml::encode(CHtml::value($header, 'inspection.code')); ?></td>
        </tr>
        <tr>
            <td>Tanggal</td>
            <td><?php echo CHtml::encode($header->inspection_date); ?></td>
            <td>Service Advisor</td>
            <td><?php echo CHtml::encode(CHtml::value($header, 'serviceAdvisor.username')); ?></td>
        </tr>
        <tr>
            <td>Status</td>
            <td><?php echo Ui::status($header->status); ?></td>
            <td></td>
            <td></td>
        </tr>
    </tbody>
</table>

<div class="panel">
    <h2>Hasil Pemeriksaan</h2>
    <?php $this->renderPartial('_legend'); ?>

    <?php $section = null; ?>
    <?php foreach ($vehicleInspection->vehicleInspectionDetails as $detail): ?>
        <?php if ($detail->section_id != $section): ?>
            <?php $section = $detail->section_id; ?>
            <div class="inspection-section"><?php echo CHtml::encode($detail->section->name); ?></div>
        <?php endif; ?>
        <div class="inspection-item">
            <span class="inspection-name"><?php echo CHtml::encode(CHtml::value($detail, 'module.name')); ?></span>
            <?php if (CHtml::value($detail, 'checklistModule.type') == 'Text'): ?>
                <span class="inspection-value"><?php echo CHtml::encode($detail->value); ?></span>
            <?php else: ?>
                <span class="inspection-value">Sebelum:
                    <span class="inspection-mark <?php echo strtolower(CHtml::value($detail, 'checklistModule.color_indicator')); ?>"><?php echo CHtml::encode(CHtml::value($detail, 'checklistModule.name')); ?></span>
                </span>
                <span class="inspection-value">Sesudah:
                    <?php if (empty($detail->checklist_module_id_after_service)): ?>
                        belum diisi
                    <?php else: ?>
                        <span class="inspection-mark <?php echo strtolower(CHtml::value($detail, 'checklistModuleAfterService.color_indicator')); ?>"><?php echo CHtml::encode(CHtml::value($detail, 'checklistModuleAfterService.name')); ?></span>
                    <?php endif; ?>
                </span>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
    <?php if (empty($vehicleInspection->vehicleInspectionDetails)): ?>
        <p class="page-note mb-0">Belum ada hasil pemeriksaan.</p>
    <?php endif; ?>
</div>
