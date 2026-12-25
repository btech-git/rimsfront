<div>
    <?php echo CHtml::beginForm(array(), 'POST'); ?>
    
    <div class="form">
        <?php echo CHtml::errorSummary($model); ?>

        <fieldset class="form-section">
            <legend class="form-section-title">Data Customer</legend>
            <div class="row">
                <div class="col">
                    <?php echo CHtml::activeLabelEx($model, 'name', array('class' => 'form-label')); ?>
                    <?php echo CHtml::activeTextField($model, "name", array('class' => 'form-control',)); ?>
                    <?php echo CHtml::error($model, 'name'); ?>
                </div>
                <div class="col">
                    <?php echo CHtml::activeLabelEx($model, 'email', array('class' => 'form-label')); ?>
                    <?php echo CHtml::activeTextField($model, "email", array('class' => 'form-control',)); ?>
                    <?php echo CHtml::error($model,'email'); ?>
                </div>
            </div>

            <div class="row">
                <div class="col">
                    <?php echo CHtml::activeLabelEx($model, 'customer_type', array('class' => 'form-label')); ?>
                    <?php echo CHtml::activeDropDownlist($model, 'customer_type', array(
                        'Company' => 'Company', 
                        'Individual' => 'Individual',
                    ), array(
                        'prompt' => 'Pilih Type',
                        'class' => 'form-select',
                    )); ?>
                    <?php echo CHtml::error($model, 'customer_type'); ?>
                </div>
                <div class="col">
                    <?php echo CHtml::activeLabelEx($model, 'phone', array('class' => 'form-label')); ?>
                    <?php echo CHtml::activeTextField($model, "phone", array('class' => 'form-control',)); ?>
                    <?php echo CHtml::error($model, 'phone'); ?>
                </div>
            </div>
            
            <div class="row">
                <div class="col">
                    <?php echo CHtml::activeLabelEx($model, 'flat_rate', array('class' => 'form-label')); ?>
                    <?php echo CHtml::activeTextField($model, "flat_rate", array('class' => 'form-control',)); ?>
                    <?php echo CHtml::error($model, 'flat_rate'); ?>
                </div>
                <div class="col">
                    <?php echo CHtml::activeLabelEx($model, 'mobile_phone', array('class' => 'form-label')); ?>
                    <?php echo CHtml::activeTextField($model, "mobile_phone", array('class' => 'form-control',)); ?>
                    <?php echo CHtml::error($model,'mobile_phone'); ?>
                </div>
            </div>
            <div class="row">
                <div class="col">
                    <?php $range = range(10, 100, 5); ?>
                    <?php echo CHtml::activeLabelEx($model, 'tenor', array('class' => 'form-label')); ?>
                    <?php echo CHtml::activeDropDownlist($model, 'tenor', array_combine($range, $range), array(
                        'prompt' => 'Pilih Tenor',
                        'class' => 'form-select',
                    )); ?>
                    <?php echo CHtml::error($model, 'tenor'); ?>
                </div>
                <div class="col">
                    <?php echo CHtml::activeLabelEx($model, 'fax', array('class' => 'form-label')); ?>
                    <?php echo CHtml::activeTextField($model, "fax", array('class' => 'form-control',)); ?>
                    <?php echo CHtml::error($model, 'fax'); ?>
                </div>
            </div>
            <div class="row">
                <div class="col">
                    <?php echo CHtml::activeLabelEx($model, 'birthdate', array('class' => 'form-label')); ?>
                    <?php $this->widget('zii.widgets.jui.CJuiDatePicker', array(
                        'model' => $model,
                        'attribute' => "birthdate",
                        'options' => array(
                            'dateFormat' => 'yy-mm-dd',
                            'changeMonth' => true,
                            'changeYear' => true,
                        ),
                        'htmlOptions' => array(
                            'readonly' => true,
                            'class' => 'form-control readonly-form-input',
                        ),
                    )); ?>
                    <?php echo CHtml::error($model, 'birthdate'); ?>
                </div>
                <div class="col">
                    <?php echo CHtml::activeLabelEx($model, 'zipcode', array('class' => 'form-label')); ?>
                    <?php echo CHtml::activeTextField($model, "zipcode", array('class' => 'form-control',)); ?>
                    <?php echo CHtml::error($model, 'zipcode'); ?>
                </div>
            </div>
            <div class="row">
                <div class="col">
                    <?php echo CHtml::activeLabelEx($model, 'default_payment_type', array('class' => 'form-label')); ?>
                    <?php echo CHtml::activeDropDownlist($model, 'default_payment_type', array(
                        '1' => 'Cash, Credit, Debit',
                        '2' => 'Down Payment',
                        '3' => 'Terms of Payment',
                    ), array(
                        'prompt' => 'Pilih Payment Type',
                        'class' => 'form-select',
                    )); ?>
                    <?php echo CHtml::error($model, 'default_payment_type'); ?>
                </div>
                <div class="col">
                    <?php echo CHtml::activeLabelEx($model, 'city_id', array('class' => 'form-label')); ?>
                    <?php echo CHtml::activeDropDownlist($model, 'city_id', CHtml::listData(City::model()->findAll(array('order' => 'name')), 'id', 'name'), array(
                        'prompt' => 'Pilih City',
                        'class' => 'form-select',
                    )); ?>
                    <?php echo CHtml::error($model, 'city_id'); ?>
                </div>
            </div>
            <div class="row">
                <div class="col">
                    <?php echo CHtml::activeLabelEx($model, 'status', array('class' => 'form-label')); ?>
                    <?php echo CHtml::activeDropDownlist($model, 'status', array(
                        'Active' => 'Active',
                        'Inactive' => 'Inactive',
                    ), array(
                        'prompt' => 'Pilih Status',
                        'class' => 'form-select',
                    )); ?>
                    <?php echo CHtml::error($model, 'status'); ?>
                </div>
                <div class="col">
                    <?php echo CHtml::activeLabelEx($model, 'province_id', array('class' => 'form-label')); ?>
                    <?php echo CHtml::activeDropDownlist($model, 'province_id', CHtml::listData(Province::model()->findAll(array('order' => 'name')), 'id', 'name'), array(
                        'prompt' => 'Pilih Propinsi',
                        'class' => 'form-select',
                    )); ?>
                    <?php echo CHtml::error($model, 'province_id'); ?>
                </div>
            </div>
            <div class="row">
                <div class="col">
                    <?php echo CHtml::activeLabelEx($model, 'note', array('class' => 'form-label', 'label' => 'Catatan')); ?>
                    <?php echo CHtml::activeTextArea($model,'note',array('class' => 'form-control')); ?>
                    <?php echo CHtml::error($model, 'note'); ?>
                </div>
                <div class="col">
                    <?php echo CHtml::activeLabelEx($model, 'address', array('class' => 'form-label')); ?>
                    <?php echo CHtml::activeTextArea($model, "address", array('class' => 'form-control',)); ?>
                    <?php echo CHtml::error($model, 'address'); ?>
                </div>
            </div>
        </fieldset>

        <div class="form-actions">
            <?php echo CHtml::link('Batal', array('admin'), array('class' => 'btn btn-outline-secondary', 'onclick' => 'return confirm("Batalkan? Data yang belum disimpan akan hilang.");')); ?>
            <?php echo CHtml::submitButton('Simpan', array('name' => 'Submit', 'confirm' => 'Simpan data ini?', 'class' => 'btn btn-primary')); ?>
            <?php echo IdempotentManager::generate(); ?>
        </div>
    </div>
    
    <?php echo CHtml::endForm(); ?>
</div>