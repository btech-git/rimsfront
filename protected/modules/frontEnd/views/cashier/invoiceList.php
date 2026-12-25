<?php
/* @var $this RegistrationTransactionController */
/* @var $data RegistrationTransaction */

$this->breadcrumbs = array(
'Registration Transactions' => array('admin'),
'Manage',
);
?>

<div class="page-header d-print-none">
    <h1 class="page-title">Kasir</h1>
    <div class="page-actions">
        <?php echo CHtml::link('<i class="bi-list-ul"></i> Daftar Pembayaran', array("admin"), array('class' => 'btn btn-outline-secondary btn-sm')); ?>
    </div>
</div>

<?php echo CHtml::beginForm(array('invoiceList'), 'get'); ?>
<div class="filter-bar">
    <div class="col">
        <div class="filter-grid">
            <div class="filter-field">
                <label>Invoice #</label>
                <?php echo CHtml::activeTextField($invoice, 'invoice_number', array(
                    'class' => 'form-control',
                    'onchange' => 'this.form.submit();',
                )); ?>
            </div>
            <div class="filter-field">
                <label>Tanggal</label>
                <?php $this->widget('zii.widgets.jui.CJuiDatePicker', array(
                    'model'=>$invoice,
                    'attribute'=>'invoice_date',
                    'options'=>array(
                        'dateFormat'=>'yy-mm-dd',
                    ),
                    'htmlOptions'=>array(
                        'class' => 'form-control',
                        'style'=>'margin-bottom:0px;',
                        'placeholder'=>'Semua tanggal',
                        'onchange' => 'this.form.submit();',
                    ),
                )); ?>
            </div>
            <div class="filter-field">
                <label>Asuransi</label>
                <?php echo CHtml::activeDropDownList($invoice, 'insurance_company_id', CHtml::listData(InsuranceCompany::model()->findAll(array('order' => 'name')), 'id', 'name'), array(
                    'empty' => 'Semua',
                    'class' => 'form-select',
                    'onchange' => 'this.form.submit();',
                )); ?>
            </div>
            <div class="filter-field">
                <label>Status</label>
                <?php echo CHtml::activeDropDownList($invoice, 'status', array(
                    '' => 'Semua',
                    'INVOICING' => 'INVOICING',
                    'PARTIALLY PAID' => 'PARTIALLY PAID',
                    'PAID' => 'PAID',
                ), array(
                    'class' => 'form-select',
                    'onchange' => 'this.form.submit();',
                )); ?>
            </div>
            <div class="filter-field">
                <label>Branch</label>
                <?php echo CHtml::activeDropDownList($invoice, 'branch_id', CHtml::listData(Branch::model()->findAll(), 'id', 'name'), array(
                    'empty' => 'Semua',
                    'class' => 'form-select',
                    'onchange' => 'this.form.submit();',
                )); ?>
            </div>
        </div>
    </div>
    <div class="filter-actions">
        <span class="filter-hint">Daftar diperbarui otomatis setelah filter diisi.</span>
        <?php echo CHtml::link('Reset Filter', array('invoiceList'), array('class' => 'btn btn-outline-secondary btn-sm')); ?>
    </div>
</div>

    <hr />

    <div id="product_data_container">
        <?php $this->renderPartial('_invoiceDataTable', array(
            'invoiceDataProvider' => $invoiceDataProvider,
        )); ?>
    </div>
<?php echo CHtml::endForm(); ?>