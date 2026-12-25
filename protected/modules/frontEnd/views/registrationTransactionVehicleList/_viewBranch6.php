<?php echo CHtml::beginForm(); ?>
    <div class="filter-bar">
        <h2>Data Kendaraan</h2>
        <div class="col">
            <div class="filter-grid">
                <div class="filter-field">
                    <label>Tanggal</label>
                    <div class="filter-range">
                        <div>
                    <?php $this->widget('zii.widgets.jui.CJuiDatePicker', array(
                        'name'=>'StartDate6',
                        'value' => $startDate6,
                        'options'=>array(
                            'dateFormat'=>'yy-mm-dd',
                        ),
                        'htmlOptions'=>array(
                            'class' => 'form-control',
                            'style'=>'margin-bottom:0px;',
                            'placeholder'=>'Dari',
                            'onchange' => CHtml::ajax(array(
                                'type' => 'GET',
                                'url' => CController::createUrl('ajaxHtmlUpdateRegistrationTransactionBranch6DataTable'),
                                'update' => '#registration_transaction_branch_6_data_container',
                            )),
                        ),
                    )); ?>
                        </div>
                        <div>
                    <?php $this->widget('zii.widgets.jui.CJuiDatePicker', array(
                        'name'=>'EndDate6',
                        'value' => $endDate6,
                        'options'=>array(
                            'dateFormat'=>'yy-mm-dd',
                        ),
                        'htmlOptions'=>array(
                            'class' => 'form-control',
                            'style'=>'margin-bottom:0px;',
                            'placeholder'=>'Sampai',
                            'onchange' => CHtml::ajax(array(
                                'type' => 'GET',
                                'url' => CController::createUrl('ajaxHtmlUpdateRegistrationTransactionBranch6DataTable'),
                                'update' => '#registration_transaction_branch_6_data_container',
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

    <div id="registration_transaction_branch_6_data_container">
        <?php $this->renderPartial('_branch6DataTable', array(
            'registrationTransactionVehicleList' => $registrationTransactionVehicleList,
        )); ?>
    </div>
<?php echo CHtml::endForm(); ?>