<?php
$this->breadcrumbs = array(
    'Vehicle' => array('admin'),
    $model->id,
);
?>

<div class="page-header d-print-none">
    <h1 class="page-title">Kondisi &amp; Rekomendasi Kendaraan #<?php echo CHtml::encode(CHtml::value($model, 'id')); ?></h1>
</div>
<div>
<?php echo CHtml::beginForm(); ?>
    <table class="table detail-table">
        <tbody>
            <tr>
                <th>Mesin #</th>
                <td><?php echo CHtml::encode(CHtml::value($model, 'machine_number')); ?></td>
                <th>Plat #</th>
                <td><?php echo CHtml::encode(CHtml::value($model, 'vehicle.plate_number')); ?></td>
            </tr>
            <tr>
                <th>Rangka #</th>
                <td><?php echo CHtml::encode(CHtml::value($model, 'frame_number')); ?></td>
                <th>Mobil Tipe</th>
                <td>
                    <?php echo CHtml::encode(CHtml::value($model, 'carMake.name')); ?> -
                    <?php echo CHtml::encode(CHtml::value($model, 'carModel.name')); ?> -
                    <?php echo CHtml::encode(CHtml::value($model, 'carSubModel.name')); ?>
                </td>
            </tr>
            <tr>
                <th>Customer</th>
                <td><?php echo CHtml::encode(CHtml::value($model, 'customer.name')); ?></td>
                <th>Warna</th>
                <td><?php echo CHtml::encode(CHtml::value($model, 'colors.name')); ?></td>
            </tr>
            <tr>
                <th>Customer Type</th>
                <td><?php echo CHtml::encode(CHtml::value($model, 'customer.customer_type')); ?></td>
                <th>Tahun</th>
                <td><?php echo CHtml::encode(CHtml::value($model, 'year')); ?></td>
            </tr>
            <tr>
                <th>Asuransi</th>
                <td><?php echo CHtml::encode(CHtml::value($model, 'insuranceCompany.name')); ?></td>
                <th>Chasis</th>
                <td><?php echo CHtml::encode(CHtml::value($model, 'chasis_code')); ?></td>
            </tr>
            <tr>
                <th>Transmisi</th>
                <td><?php echo CHtml::encode(CHtml::value($model, 'transmission')); ?></td>
                <th>Bensin/Diesel</th>
                <td><?php echo CHtml::encode(CHtml::value($model, 'fuel_type')); ?></td>
            </tr>
            <tr>
                <th>Power</th>
                <td><?php echo CHtml::encode(CHtml::value($model, 'power')); ?></td>
                <th>Drivetrain</th>
                <td><?php echo CHtml::encode(CHtml::value($model, 'drivetrain')); ?></td>
            </tr>
            <tr>
                <th>Lokasi</th>
                <td><?php echo Ui::status(CHtml::value($model, 'status_location')); ?></td>
                <th>Note</th>
                <td><?php echo CHtml::encode(CHtml::value($model, 'notes')); ?></td>
            </tr>
        </tbody>
    </table>

    <fieldset class="form-section">
        <legend class="form-section-title">Kondisi dan Rekomendasi</legend>
        <div class="row">
            <div class="col">
                <?php echo CHtml::label('Kondisi Awal', 'InitialCondition', array('class' => 'form-label')); ?>
                <?php echo CHtml::textArea('InitialCondition', $initialCondition, array('class' => 'form-control', 'rows' => 4)); ?>
            </div>
            <div class="col">
                <?php echo CHtml::label('Rekomendasi Awal', 'InitialRecommendation', array('class' => 'form-label')); ?>
                <?php echo CHtml::textArea('InitialRecommendation', $initialRecommendation, array('class' => 'form-control', 'rows' => 4)); ?>
            </div>
        </div>
        <?php echo CHtml::label('Catatan', 'Note', array('class' => 'form-label')); ?>
        <?php echo CHtml::textArea('Note', $note, array('class' => 'form-control', 'rows' => 3)); ?>
    </fieldset>

    <div class="form-actions">
        <?php echo CHtml::link('Batal', array('view', 'id' => $model->id), array('class' => 'btn btn-outline-secondary')); ?>
        <?php echo CHtml::submitButton('Simpan', array('name' => 'Submit', 'confirm' => 'Simpan data ini?', 'class' => 'btn btn-primary')); ?>
    </div>
    <?php echo IdempotentManager::generate(); ?>
</div>