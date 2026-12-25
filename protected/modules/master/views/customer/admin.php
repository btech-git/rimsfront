<?php echo CHtml::beginForm(); ?>
    <div class="page-header d-print-none">
        <h1 class="page-title">Data Customer</h1>
        <div class="page-actions">
            <?php echo CHtml::link('<i class="bi-plus-lg"></i> Tambah', array("create"), array('class' => 'btn btn-primary btn-sm')); ?>
        </div>
    </div>

    <div class="filter-bar">
        <div class="col">
            <div class="filter-grid">
                <div class="filter-field">
                    <label>Nama</label>
                    <?php echo CHtml::activeTextField($customer, 'name', array(
                        'class' => 'form-control',
                        'onchange' => CHtml::ajax(array(
                            'type' => 'GET',
                            'url' => CController::createUrl('ajaxHtmlUpdateCustomerDataTable'),
                            'update' => '#customer_data_container',
                        )),
                    )); ?>
                </div>
                <div class="filter-field">
                    <label>Type</label>
                    <?php echo CHtml::activeDropDownList($customer, 'customer_type', array(
                        'Individual' => 'Individual', 
                        'Company' => 'Company',
                    ), array(
                        'class' => 'form-select',
                        'empty' => 'Semua',
                        'onchange' => CHtml::ajax(array(
                            'type' => 'GET',
                            'url' => CController::createUrl('ajaxHtmlUpdateCustomerDataTable'),
                            'update' => '#customer_data_container',
                        )),
                    )); ?>
                </div>
            </div>
            <div class="filter-grid">
                <div class="filter-field">
                    <label>HP #</label>
                    <?php echo CHtml::activeTextField($customer, 'mobile_phone', array(
                        'class' => 'form-control',
                        'onchange' => CHtml::ajax(array(
                            'type' => 'GET',
                            'url' => CController::createUrl('ajaxHtmlUpdateCustomerDataTable'),
                            'update' => '#customer_data_container',
                        )),
                    )); ?>
                </div>
                <div class="filter-field">
                    <label>Email</label>
                    <?php echo CHtml::activeTextField($customer, 'email', array(
                        'class' => 'form-control',
                        'onchange' => CHtml::ajax(array(
                            'type' => 'GET',
                            'url' => CController::createUrl('ajaxHtmlUpdateCustomerDataTable'),
                            'update' => '#customer_data_container',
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

    <div id="customer_data_container">
        <?php $this->renderPartial('_customerDataTable', array(
            'customerDataProvider' => $customerDataProvider,
        )); ?>
    </div>
<?php echo CHtml::endForm(); ?>