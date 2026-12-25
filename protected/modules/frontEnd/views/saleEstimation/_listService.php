<?php echo CHtml::beginForm(); ?>
    <div class="filter-bar">
        <h2>List Jasa</h2>
        <div class="col">
            <div class="filter-grid">
                <div class="filter-field">
                    <label>Jasa</label>
                    <?php echo CHtml::activeTextField($service, 'name', array(
                        'class' => 'form-control',
                        'onchange' => 
                            CHtml::ajax(array(
                                'type' => 'GET',
                                'url' => CController::createUrl('ajaxHtmlUpdateServiceDataTable'),
                                'update' => '#service_data_container',
                            )),
                    )); ?>
                </div>
                <div class="filter-field">
                    <label>Kode</label>
                    <?php echo CHtml::activeTextField($service, 'code', array(
                        'class' => 'form-control',
                        'onchange' => 
                            CHtml::ajax(array(
                                'type' => 'GET',
                                'url' => CController::createUrl('ajaxHtmlUpdateServiceDataTable'),
                                'update' => '#service_data_container',
                            )),
                    )); ?>
                </div>
            </div>
            <div class="filter-grid">
                <div class="filter-field">
                    <label>Kategori</label>
                    <?php echo CHtml::activeDropDownList($service, 'service_category_id', CHtml::listData(ServiceCategory::model()->findAll(), 'id', 'name'), array(
                        'empty' => 'Semua',
                        'class' => 'form-select',
                        'onchange' => 
                            CHtml::ajax(array(
                                'type' => 'GET',
                                'url' => CController::createUrl('ajaxHtmlUpdateServiceDataTable'),
                                'update' => '#service_data_container',
                            )),
                    )); ?>
                </div>
                <div class="filter-field">
                    <label>Tipe</label>
                    <?php echo CHtml::activeDropDownList($service, 'service_type_id', CHtml::listData(ServiceType::model()->findAll(), 'id', 'name'), array(
                        'empty' => 'Semua',
                        'class' => 'form-select',
                        'onchange' => 
                            CHtml::ajax(array(
                                'type' => 'GET',
                                'url' => CController::createUrl('ajaxHtmlUpdateServiceDataTable'),
                                'update' => '#service_data_container',
                            )),
                    )); ?>
                </div>
            </div>
        </div>
        <div class="filter-actions">
            <span class="filter-hint">Daftar diperbarui otomatis setelah filter diisi.</span>
            <?php echo CHtml::submitButton('Reset Filter', array('name' => 'ResetFilter', 'class' => 'btn btn-outline-secondary btn-sm')); ?>
        </div>
    </div>

    <hr />

    <div id="service_data_container">
        <?php $this->renderPartial('_serviceDataTable', array(
            'serviceDataProvider' => $serviceDataProvider,
        )); ?>
    </div>
<?php echo CHtml::endForm(); ?>