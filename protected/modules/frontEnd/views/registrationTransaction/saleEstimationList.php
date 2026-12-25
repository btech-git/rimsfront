<div class="page-header d-print-none">
    <h1 class="page-title">Estimasi Belum Diproses</h1>
    <div class="page-actions">
        <?php echo CHtml::link('<i class="bi-arrow-left"></i> Daftar', array("admin"), array('class' => 'btn btn-outline-secondary btn-sm')); ?>
    </div>
</div>

<?php echo CHtml::beginForm(); ?>
    <div class="filter-bar">
        <div class="col">
            <div class="filter-grid">
                <div class="filter-field">
                    <label>Transaksi #</label>
                    <?php echo CHtml::activeTextField($saleEstimationHeader, 'transaction_number', array(
                        'class' => 'form-control',
                        'onchange' => CHtml::ajax(array(
                            'type' => 'GET',
                            'url' => CController::createUrl('ajaxHtmlUpdateSaleEstimationDataTable'),
                            'update' => '#sale_estimation_data_container',
                        )),
                    )); ?>
                </div>
                <div class="filter-field">
                    <label>Tanggal</label>
                    <?php echo CHtml::activeTextField($saleEstimationHeader, 'transaction_date', array(
                        'class' => 'form-control',
                        'onchange' => CHtml::ajax(array(
                            'type' => 'GET',
                            'url' => CController::createUrl('ajaxHtmlUpdateSaleEstimationDataTable'),
                            'update' => '#sale_estimation_data_container',
                        )),
                    )); ?>
                </div>
            </div>
            <div class="filter-grid">
                <div class="filter-field">
                    <label>Customer</label>
                    <?php echo CHtml::activeTextField($saleEstimationHeader, 'customer_id', array(
                        'class' => 'form-control',
                        'onchange' => CHtml::ajax(array(
                            'type' => 'GET',
                            'url' => CController::createUrl('ajaxHtmlUpdateSaleEstimationDataTable'),
                            'update' => '#sale_estimation_data_container',
                        )),
                    )); ?>
                </div>
                <div class="filter-field">
                    <label>Plat #</label>
                    <?php echo CHtml::activeTextField($saleEstimationHeader, 'transaction_date', array(
                        'class' => 'form-control',
                        'onchange' => CHtml::ajax(array(
                            'type' => 'GET',
                            'url' => CController::createUrl('ajaxHtmlUpdateSaleEstimationDataTable'),
                            'update' => '#sale_estimation_data_container',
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

    <div id="product_data_container">
        <?php $this->renderPartial('_saleEstimationDataTable', array(
            'saleEstimationHeaderDataProvider' => $saleEstimationHeaderDataProvider,
        )); ?>
    </div>
<?php echo CHtml::endForm(); ?>
