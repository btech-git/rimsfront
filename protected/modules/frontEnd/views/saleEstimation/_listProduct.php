<?php echo CHtml::beginForm(); ?>
    <div class="filter-bar">
        <h2>List Produk</h2>
        <div class="col">
            <div class="filter-grid">
                <div class="filter-field">
                    <label>Brand</label>
                    <?php echo CHtml::activeDropDownList($product, 'brand_id', CHtml::listData(Brand::model()->findAll(array('order' => 'name ASC')), 'id', 'name'), array(
                        'class' => 'form-select',
                        'empty' => 'Semua',
                        'onchange' => CHtml::ajax(array(
                            'type' => 'GET',
                            'url' => CController::createUrl('ajaxHtmlUpdateProductSubBrandSelect'),
                            'update' => '#product_sub_brand',
                        )) . 
                        CHtml::ajax(array(
                            'type' => 'GET',
                            'url' => CController::createUrl('ajaxHtmlUpdateProductStockTable'),
                            'update' => '#product_data_container',
                        )),
                    )); ?>
                </div>
                <div class="filter-field">
                    <label>Sub Brand</label>
                    <div id="product_sub_brand">
                        <?php $this->renderPartial('_productSubBrandSelect', array(
                            'product' => $product,
                        )); ?>
                    </div>
                </div>
                <div class="filter-field">
                    <label>Sub Brand Series</label>
                    <div id="product_sub_brand_series">
                        <?php $this->renderPartial('_productSubBrandSeriesSelect', array(
                            'product' => $product,
                        )); ?>
                    </div>
                </div>
            </div>
            <div class="filter-grid">
                <div class="filter-field">
                    <label>Master Kategori</label>
                    <?php echo CHtml::activeDropDownList($product, 'product_master_category_id', CHtml::listData(ProductMasterCategory::model()->findAll(array('order' => 'name ASC')), 'id', 'name'), array(
                        'empty' => 'Semua',
                        'class' => 'form-select',
                        'onchange' => CHtml::ajax(array(
                            'type' => 'GET',
                            'url' => CController::createUrl('ajaxHtmlUpdateProductSubMasterCategorySelect'),
                            'update' => '#product_sub_master_category',
                        )) .
                        CHtml::ajax(array(
                            'type' => 'GET',
                            'url' => CController::createUrl('ajaxHtmlUpdateProductStockTable'),
                            'update' => '#product_data_container',
                        )),
                    )); ?>
                </div>
                <div class="filter-field">
                    <label>Sub Master Kategori</label>
                    <div id="product_sub_master_category">
                        <?php $this->renderPartial('_productSubMasterCategorySelect', array(
                            'product' => $product,
                        )); ?>
                    </div>
                </div>
                <div class="filter-field">
                    <label>Sub Kategori</label>
                    <div id="product_sub_category">
                        <?php $this->renderPartial('_productSubCategorySelect', array(
                            'product' => $product,
                        )); ?>
                    </div>
                </div>
            </div>
            <div class="filter-grid">
                <div class="filter-field">
                    <label>ID</label>
                    <?php echo CHtml::activeTextField($product, 'id', array(
                        'class' => 'form-control',
                        'onchange' => CHtml::ajax(array(
                            'type' => 'GET',
                            'url' => CController::createUrl('ajaxHtmlUpdateProductStockTable'),
                            'update' => '#product_data_container',
                        )),
                    )); ?>
                </div>
                <div class="filter-field">
                    <label>Code</label>
                    <?php echo CHtml::activeTextField($product, 'manufacturer_code', array(
                        'class' => 'form-control',
                        'onchange' => CHtml::ajax(array(
                            'type' => 'GET',
                            'url' => CController::createUrl('ajaxHtmlUpdateProductStockTable'),
                            'update' => '#product_data_container',
                        )),
                    )); ?>
                </div>
                <div class="filter-field">
                    <label>Name</label>
                    <?php echo CHtml::activeTextField($product, 'name', array(
                        'class' => 'form-control',
                        'onchange' => CHtml::ajax(array(
                            'type' => 'GET',
                            'url' => CController::createUrl('ajaxHtmlUpdateProductStockTable'),
                            'update' => '#product_data_container',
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
        <?php $this->renderPartial('_productDataTable', array(
            'productDataProvider' => $productDataProvider,
            'branches' => $branches,
            'endDate' => $endDate,
        )); ?>
    </div>
<?php echo CHtml::endForm(); ?>
