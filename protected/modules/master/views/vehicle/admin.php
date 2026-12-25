<?php echo CHtml::beginForm(); ?>
    <div class="page-header d-print-none">
        <h1 class="page-title">Data Kendaraan</h1>
        <div class="page-actions">
            <?php echo CHtml::link('<i class="bi-plus-lg"></i> Tambah', array("create"), array('class' => 'btn btn-primary btn-sm')); ?>
        </div>
    </div>

    <div class="filter-bar">
        <div class="col">
            <div class="filter-grid">
                <div class="filter-field">
                    <label>No Polisi</label>
                    <?php echo CHtml::activeTextField($vehicle, 'plate_number', array(
                        'class' => 'form-control',
                        'onchange' => CHtml::ajax(array(
                            'type' => 'GET',
                            'url' => CController::createUrl('ajaxHtmlUpdateVehicleDataTable'),
                            'update' => '#vehicle_data_container',
                        )),
                    )); ?>
                </div>
                <div class="filter-field">
                    <label>Merk</label>
                    <?php echo CHtml::activeDropDownList($vehicle, 'car_make_id', CHtml::listData(VehicleCarMake::model()->findAll(), 'id', 'name'), array(
                        'empty' => 'Semua',
                        'class' => 'form-select',
                        'onchange' => CHtml::ajax(array(
                            'type' => 'GET',
                            'url' => CController::createUrl('ajaxHtmlUpdateCarModelSelect'),
                            'update' => '#car_model',
                        )) . 
                        CHtml::ajax(array(
                            'type' => 'GET',
                            'url' => CController::createUrl('ajaxHtmlUpdateVehicleDataTable'),
                            'update' => '#vehicle_data_container',
                        )),
                    )); ?>
                </div>
            </div>
            <div class="filter-grid">
                <div class="filter-field">
                    <label>Model</label>
                    <div id="car_model">
                        <?php echo CHtml::activeDropDownList($vehicle, 'car_model_id', CHtml::listData(VehicleCarModel::model()->findAll(), 'id', 'name'), array(
                            'empty' => 'Semua',
                            'class' => 'form-select',
                            'onchange' => CHtml::ajax(array(
                                'type' => 'GET',
                                'url' => CController::createUrl('ajaxHtmlUpdateCarSubModelSelect'),
                                'update' => '#car_sub_model',
                            )) . 
                            CHtml::ajax(array(
                                'type' => 'GET',
                                'url' => CController::createUrl('ajaxHtmlUpdateVehicleDataTable'),
                                'update' => '#vehicle_data_container',
                            )),
                        )); ?>
                    </div>
                </div>
                <div class="filter-field">
                    <label>Sub Model</label>
                    <div id="car_sub_model">
                        <?php echo CHtml::activeDropDownList($vehicle, 'car_sub_model_id', CHtml::listData(VehicleCarSubModel::model()->findAll(), 'id', 'name'), array(
                            'empty' => 'Semua',
                            'class' => 'form-select',
                            'onchange' => CHtml::ajax(array(
                                'type' => 'GET',
                                'url' => CController::createUrl('ajaxHtmlUpdateVehicleDataTable'),
                                'update' => '#vehicle_data_container',
                            )),
                        )); ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="filter-actions">
            <span class="filter-hint">Daftar diperbarui otomatis setelah filter diisi.</span>
            <?php echo CHtml::submitButton('Reset Filter', array('name' => 'ResetFilter', 'class' => 'btn btn-outline-secondary btn-sm')); ?>
        </div>
    </div>

    <hr />

    <div id="vehicle_data_container">
        <?php $this->renderPartial('_vehicleDataTable', array(
            'vehicleDataProvider' => $vehicleDataProvider,
        )); ?>
    </div>
<?php echo CHtml::endForm(); ?>