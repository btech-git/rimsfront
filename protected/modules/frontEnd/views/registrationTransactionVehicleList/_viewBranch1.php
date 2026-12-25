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
                        'name'=>'StartDate1',
                        'value' => $startDate1,
                        'options'=>array(
                            'dateFormat'=>'yy-mm-dd',
                        ),
                        'htmlOptions'=>array(
                            'class' => 'form-control',
                            'style'=>'margin-bottom:0px;',
                            'placeholder'=>'Dari',
                            'onchange' => CHtml::ajax(array(
                                'type' => 'GET',
                                'url' => CController::createUrl('ajaxHtmlUpdateRegistrationTransactionBranch1DataTable'),
                                'update' => '#registration_transaction_branch_1_data_container',
                            )),
                        ),
                    )); ?>
                        </div>
                        <div>
                    <?php $this->widget('zii.widgets.jui.CJuiDatePicker', array(
                        'name'=>'EndDate1',
                        'value' => $endDate1,
                        'options'=>array(
                            'dateFormat'=>'yy-mm-dd',
                        ),
                        'htmlOptions'=>array(
                            'class' => 'form-control',
                            'style'=>'margin-bottom:0px;',
                            'placeholder'=>'Sampai',
                            'onchange' => CHtml::ajax(array(
                                'type' => 'GET',
                                'url' => CController::createUrl('ajaxHtmlUpdateRegistrationTransactionBranch1DataTable'),
                                'update' => '#registration_transaction_branch_1_data_container',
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

    <div id="registration_transaction_branch_1_data_container">
        <?php $this->renderPartial('_branch1DataTable', array(
            'registrationTransactionVehicleList' => $registrationTransactionVehicleList,
        )); ?>
    </div>
<?php echo CHtml::endForm(); ?>