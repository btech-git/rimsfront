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
                        'name'=>'StartDate3',
                        'value' => $startDate3,
                        'options'=>array(
                            'dateFormat'=>'yy-mm-dd',
                        ),
                        'htmlOptions'=>array(
                            'class' => 'form-control',
                            'style'=>'margin-bottom:0px;',
                            'placeholder'=>'Dari',
                            'onchange' => CHtml::ajax(array(
                                'type' => 'GET',
                                'url' => CController::createUrl('ajaxHtmlUpdateRegistrationTransactionBranch3DataTable'),
                                'update' => '#registration_transaction_branch_3_data_container',
                            )),
                        ),
                    )); ?>
                        </div>
                        <div>
                    <?php $this->widget('zii.widgets.jui.CJuiDatePicker', array(
                        'name'=>'EndDate3',
                        'value' => $endDate3,
                        'options'=>array(
                            'dateFormat'=>'yy-mm-dd',
                        ),
                        'htmlOptions'=>array(
                            'class' => 'form-control',
                            'style'=>'margin-bottom:0px;',
                            'placeholder'=>'Sampai',
                            'onchange' => CHtml::ajax(array(
                                'type' => 'GET',
                                'url' => CController::createUrl('ajaxHtmlUpdateRegistrationTransactionBranch3DataTable'),
                                'update' => '#registration_transaction_branch_3_data_container',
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

    <div id="registration_transaction_branch_3_data_container">
        <?php $this->renderPartial('_branch3DataTable', array(
            'registrationTransactionVehicleList' => $registrationTransactionVehicleList,
        )); ?>
    </div>
<?php echo CHtml::endForm(); ?>