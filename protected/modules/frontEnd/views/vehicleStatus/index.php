<?php
/* @var $this RegistrationTransactionController */
/* @var $data RegistrationTransaction */

$this->breadcrumbs = array(
    'Vehicle' => array('admin'),
    'Manage',
);
?>

<div class="page-header d-print-none">
    <h1 class="page-title">Kendaraan Keluar / Masuk Bengkel</h1>
</div>
<?php echo CHtml::beginForm(); ?>
    <div class="filter-bar">
        <div class="col">
            <div class="filter-grid">
                <div class="filter-field">
                    <label>Tanggal Masuk</label>
                    <div class="filter-range">
                        <div>
                    <?php $this->widget('zii.widgets.jui.CJuiDatePicker', array(
                        'name'=>'StartDateIn',
                        'value' => $startDateIn,
                        'options'=>array(
                            'dateFormat'=>'yy-mm-dd',
                        ),
                        'htmlOptions'=>array(
                            'class' => 'form-control',
                            'style'=>'margin-bottom:0px;',
                            'placeholder'=>'Dari',
                            'onchange' => CHtml::ajax(array(
                                'type' => 'GET',
                                'url' => CController::createUrl('ajaxHtmlUpdateVehicleEntryDataTable'),
                                'update' => '#vehicle_entry_status_data_container',
                            )),
                        ),
                    )); ?>
                        </div>
                        <div>
                    <?php $this->widget('zii.widgets.jui.CJuiDatePicker', array(
                        'name'=>'EndDateIn',
                        'value' => $endDateIn,
                        'options'=>array(
                            'dateFormat'=>'yy-mm-dd',
                        ),
                        'htmlOptions'=>array(
                            'class' => 'form-control',
                            'style'=>'margin-bottom:0px;',
                            'placeholder'=>'Sampai',
                            'onchange' => CHtml::ajax(array(
                                'type' => 'GET',
                                'url' => CController::createUrl('ajaxHtmlUpdateVehicleEntryDataTable'),
                                'update' => '#vehicle_entry_status_data_container',
                            )),
                        ),
                    )); ?>
                        </div>
                    </div>
                </div>
                <div class="filter-field">
                    <label>Plat #</label>
                    <?php echo CHtml::textField('PlateNumber', $plateNumber, array(
                        'class' => 'form-control',
                        'onchange' => CHtml::ajax(array(
                            'type' => 'GET',
                            'url' => CController::createUrl('ajaxHtmlUpdateVehicleEntryDataTable'),
                            'update' => '#vehicle_entry_status_data_container',
                        )),
                    )); ?>
                </div>
            </div>
        </div>
    </div>

    <div class="filter-bar">
        <div class="col">
            <div class="filter-grid">
                <div class="filter-field">
                    <label>Tanggal Keluar</label>
                    <div class="filter-range">
                        <div>
                    <?php $this->widget('zii.widgets.jui.CJuiDatePicker', array(
                        'name'=>'StartDateOut',
                        'value' => $startDateOut,
                        'options'=>array(
                            'dateFormat'=>'yy-mm-dd',
                        ),
                        'htmlOptions'=>array(
                            'class' => 'form-control',
                            'style'=>'margin-bottom:0px;',
                            'placeholder'=>'Dari',
                            'onchange' => CHtml::ajax(array(
                                'type' => 'GET',
                                'url' => CController::createUrl('ajaxHtmlUpdateVehicleStatusDataTable'),
                                'update' => '#vehicle_status_data_container',
                            )),
                        ),
                    )); ?>
                        </div>
                        <div>
                    <?php $this->widget('zii.widgets.jui.CJuiDatePicker', array(
                        'name'=>'EndDateOut',
                        'value' => $endDateOut,
                        'options'=>array(
                            'dateFormat'=>'yy-mm-dd',
                        ),
                        'htmlOptions'=>array(
                            'class' => 'form-control',
                            'style'=>'margin-bottom:0px;',
                            'placeholder'=>'Sampai',
                            'onchange' => CHtml::ajax(array(
                                'type' => 'GET',
                                'url' => CController::createUrl('ajaxHtmlUpdateVehicleStatusDataTable'),
                                'update' => '#vehicle_status_data_container',
                            )),
                        ),
                    )); ?>
                        </div>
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

    <div id="vehicle_entry_status_data_container">
        <?php $this->renderPartial('_vehicleEntry', array(
            'startDateIn' => $startDateIn,
            'endDateIn' => $endDateIn,
            'vehicleEntryDataprovider' => $vehicleEntryDataprovider,
        )); ?>
    </div>

    <hr />

    <div id="vehicle_status_data_container">
        <?php $this->renderPartial('_vehicleExit', array(
            'startDateOut' => $startDateOut,
            'endDateOut' => $endDateOut,
            'vehicleTransactionListSummary' => $vehicleTransactionListSummary,
        )); ?>
    </div>
<?php echo CHtml::endForm(); ?>
    