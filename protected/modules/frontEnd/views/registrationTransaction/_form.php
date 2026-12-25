<div id="transaction-form">
    <?php echo CHtml::beginForm(array(), 'POST'); ?>
    
    <div class="form">
        <?php echo CHtml::errorSummary($registrationTransaction->header); ?>

            <fieldset class="form-section">
                <legend class="form-section-title">Customer dan Kendaraan</legend>
                <div class="row">
                    <div class="col">
                        <?php if (!empty($customer)): ?>
                            <?php $this->renderPartial('_infoCustomerVehicle', array(
                                'registrationTransaction' => $registrationTransaction, 
                                'customer' => $customer,
                                'vehicleData' => $vehicleData,
                            )); ?>  
                        <?php else: ?>
                            <?php $this->renderPartial('_formCustomerVehicle', array(
                                'registrationTransaction' => $registrationTransaction, 
                                'vehicle' => $vehicle,
                                'vehicleDataProvider' => $vehicleDataProvider,
                            )); ?>  
                        <?php endif; ?>
                    </div>
                </div>
            </fieldset>
        
        <fieldset class="form-section">
            <legend class="form-section-title">Data Registrasi</legend>
            <div class="row">
                <div class="col">
                    <?php echo CHtml::activeLabelEx($registrationTransaction->header, 'transaction_date', array('class' => 'form-label', 'label' => 'Tanggal')); ?>
                    <?php $this->widget('zii.widgets.jui.CJuiDatePicker', array(
                        'model' => $registrationTransaction->header,
                        'attribute' => "transaction_date",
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
                    <?php echo CHtml::error($registrationTransaction->header,'transaction_date'); ?>
                </div>
                <div class="col">
                    <?php echo CHtml::label('BR/GR', false, array('class' => 'form-label')); ?>
                    <?php echo CHtml::activeDropDownList($registrationTransaction->header, 'repair_type', array(
                        '' => 'Pilih Service',
                        'GR' => 'GR',
                        'BR' => 'BR',
                    ), array('class' => 'form-select')); ?>
                    <?php echo CHtml::error($registrationTransaction->header,'repair_type'); ?>
                </div>
            </div>

            <div class="row">
                <div class="col">
                    <?php echo CHtml::label('Branch', false, array('class' => 'form-label')); ?>
                    <?php $branch = Branch::model()->findByPk($registrationTransaction->header->branch_id); ?>
                    <?php echo CHtml::textField('BranchName', $branch->name, array(
                        'class' => 'form-control', 
                        'readonly'=>true
                    )); ?>
                    <?php echo CHtml::error($registrationTransaction->header,'branch_id'); ?>
                </div>
                <div class="col">
                    <?php echo CHtml::label('Mekanik', false, array('class' => 'form-label')); ?>
                    <?php echo CHtml::activeDropDownlist($registrationTransaction->header, 'employee_id_assign_mechanic', CHtml::listData(Employee::model()->findAllByAttributes(array(
                        "branch_id" => 1, //User::model()->findByPk(Yii::app()->user->getId())->branch_id,
                        "position_id" => 1,
                    )), "id", "name"), array(
                        'class' => 'form-select', 
                        "empty" => "Pilih Mechanic"
                    )); ?>
                    <?php echo CHtml::error($registrationTransaction->header,'employee_id_assign_mechanic'); ?>
                </div>
            </div>
            <div class="row">
                <div class="col">
                    <?php echo CHtml::label('Salesman', false, array('class' => 'form-label')); ?>
                    <?php echo CHtml::activeDropDownlist($registrationTransaction->header, 'employee_id_sales_person', CHtml::listData(Employee::model()->findAllByAttributes(array(
                        "position_id" => 2,
                    )), "id", "name"), array(
                        'class' => 'form-select', 
                        "empty" => "Pilih Sales"
                    )); ?>
                    <?php echo CHtml::error($registrationTransaction->header,'employee_id_sales_person'); ?>
                </div>
                <div class="col">
                    <?php echo CHtml::label('Asuransi', false, array('class' => 'form-label')); ?>
                    <?php echo CHtml::activeDropDownlist($registrationTransaction->header,'insurance_company_id',CHtml::listData(InsuranceCompany::model()->findAll(),'id','name'),array(
                        'prompt'=>'-- Tanpa Asuransi --',
                        'class' => 'form-select'
                    )); ?>
                </div>
            </div>
            <div class="row">
                <div class="col">
                    <?php echo CHtml::activeLabelEx($registrationTransaction->header, 'problem', array('class' => 'form-label')); ?>
                    <?php echo CHtml::activeTextArea($registrationTransaction->header,'problem',array(
                        'rows' => 3, 
                        'cols' => 30, 
                        'class' => 'form-control'
                    )); ?>
                    <?php echo CHtml::error($registrationTransaction->header,'problem'); ?>
                </div>
                <div class="col">
                    <?php echo CHtml::activeLabelEx($registrationTransaction->header, 'note', array('class' => 'form-label')); ?>
                    <?php echo CHtml::activeTextArea($registrationTransaction->header,'note',array('rows'=>3, 'cols'=>30, 'class' => 'form-control')); ?>
                    <?php echo CHtml::error($registrationTransaction->header,'note'); ?>
                </div>
            </div>
        </fieldset>

        <fieldset class="form-section">
            <legend class="form-section-title">Suku Cadang</legend>
            <div class="detail" id="detail-product">
                <?php $this->renderPartial('_detailProduct', array(
                    'registrationTransaction' => $registrationTransaction,
                )); ?>
            </div>
        </fieldset>

        <fieldset class="form-section">
            <legend class="form-section-title">Jasa</legend>
            <div class="detail" id="detail-service">
                <?php $this->renderPartial('_detailService', array('registrationTransaction' => $registrationTransaction,)); ?>
            </div>
        </fieldset>

        <fieldset class="form-section">
            <legend class="form-section-title">Total Transaksi</legend>
            <div class="detail" id="detail-total">
                <?php $this->renderPartial('_detailTotal', array('registrationTransaction' => $registrationTransaction,)); ?>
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