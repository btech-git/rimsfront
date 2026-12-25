<?php $header = $vehicleInspection->header; ?>
<?php $vehicle = Vehicle::model()->findByPk($header->vehicle_id); ?>
<div class="page-header d-print-none">
    <h1 class="page-title"><?php echo $header->isNewRecord ? 'Inspeksi Baru' : 'Ubah Inspeksi'; ?> <?php echo CHtml::encode(CHtml::value($vehicle, 'plate_number')); ?></h1>
    <div class="page-actions">
        <?php echo CHtml::link('<i class="bi-arrow-left"></i> Daftar', array('/frontEnd/vehicleInspection/admin'), array('class' => 'btn btn-outline-secondary btn-sm')); ?>
    </div>
</div>

<div class="form">
    <?php echo CHtml::beginForm(); ?>

    <?php echo CHtml::errorSummary($header); ?>
    <?php echo CHtml::errorSummary($vehicleInspection->vehicleInspectionDetails); ?>
    <?php echo CHtml::activeHiddenField($header, 'vehicle_id'); ?>

    <fieldset class="form-section">
        <legend class="form-section-title">Data Inspeksi</legend>
        <p class="page-note">
            <?php echo CHtml::encode(CHtml::value($vehicle, 'customer.name')); ?>, rangka # <?php echo CHtml::encode(CHtml::value($vehicle, 'frame_number')); ?>
        </p>
        <div class="row">
            <div class="col">
                <?php echo CHtml::activeLabelEx($header, 'inspection_id', array('class' => 'form-label', 'label' => 'Jenis Inspeksi')); ?>
                <?php echo CHtml::activeDropDownList($header, 'inspection_id', CHtml::listData(Inspection::model()->findAll(array('order' => 'name')), 'id', 'name'), array(
                    'prompt' => 'Pilih Inspeksi',
                    'class' => 'form-select',
                    'onChange' => 'jQuery.ajax({
                        type: "POST",
                        url: "' . CController::createUrl('ajaxHtmlAddVehicleInspectionDetail', array('id' => $header->id,)) . '&inspectionId="+jQuery(this).val(),
                        data: jQuery("form").serialize(),
                        success: function(data){
                            jQuery("#vehicleReport").html(data);
                        },
                    });'
                )); ?>
                <?php echo CHtml::error($header, 'inspection_id'); ?>
            </div>
            <div class="col">
                <?php echo CHtml::activeLabelEx($header, 'inspection_date', array('class' => 'form-label', 'label' => 'Tanggal')); ?>
                <?php $this->widget('zii.widgets.jui.CJuiDatePicker', array(
                    'model' => $header,
                    'attribute' => 'inspection_date',
                    'options' => array(
                        'dateFormat' => 'yy-mm-dd',
                    ),
                    'htmlOptions' => array(
                        'class' => 'form-control',
                    ),
                )); ?>
                <?php echo CHtml::error($header, 'inspection_date'); ?>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <?php echo CHtml::activeLabelEx($header, 'work_order_number', array('class' => 'form-label', 'label' => 'Work Order #')); ?>
                <?php echo CHtml::activeTextField($header, 'work_order_number', array('class' => 'form-control', 'readonly' => true)); ?>
                <?php echo CHtml::error($header, 'work_order_number'); ?>
            </div>
            <div class="col">
                <?php echo CHtml::activeLabelEx($header, 'status', array('class' => 'form-label')); ?>
                <?php echo CHtml::activeDropDownList($header, 'status', array('Active' => 'Active', 'Not Active' => 'Not Active'), array('class' => 'form-select')); ?>
                <?php echo CHtml::error($header, 'status'); ?>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <?php echo CHtml::activeLabelEx($header, 'service_advisor_id', array('class' => 'form-label')); ?>
                <?php echo CHtml::activeDropDownList($header, 'service_advisor_id', CHtml::listData(Users::model()->findAll(), 'id', 'username'), array('class' => 'form-select')); ?>
                <?php echo CHtml::error($header, 'service_advisor_id'); ?>
            </div>
            <div class="col"></div>
        </div>
    </fieldset>

    <fieldset class="form-section">
        <legend class="form-section-title">Hasil Pemeriksaan</legend>
        <div id="vehicleReport">
            <?php $this->renderPartial('_detailVehicleInspectionDetail', array('vehicleInspection' => $vehicleInspection)); ?>
        </div>
    </fieldset>

    <div class="form-actions">
        <?php echo CHtml::submitButton('Simpan', array('class' => 'btn btn-primary')); ?>
    </div>

    <?php echo CHtml::endForm(); ?>
</div><!-- form -->
