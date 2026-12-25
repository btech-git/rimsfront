<?php
/* @var $this RegistrationTransactionController */
/* @var $model RegistrationTransaction */

$this->breadcrumbs = array(
    'Registration Transactions' => array('admin'),
    $model->id,
);
?>

<div class="page-header d-print-none">
    <h1 class="page-title">Detail Registrasi GR/BR #<?php echo CHtml::encode(CHtml::value($model, 'id')); ?></h1>
    <div class="page-actions">
        <?php echo CHtml::link('<i class="bi-arrow-left"></i> Daftar', array("admin"), array('class' => 'btn btn-outline-secondary btn-sm')); ?>
        <?php echo CHtml::link('<i class="bi-pencil"></i> Ubah', array("update", 'id' => $model->id), array('class' => 'btn btn-primary btn-sm')); ?>
        <?php if (!empty($model->work_order_number) && $model->total_service > 0): ?>
            <?php echo CHtml::link('<i class="bi-printer"></i> Cetak Work Order', array("pdfWorkOrder", "id" => $model->id), array(
                'class' => 'btn btn-outline-secondary btn-sm',
                'target' => '_blank'
            )); ?>
        <?php endif; ?>
        <?php if (!empty($model->sales_order_number) && $model->status !== 'Finished'): ?>
            <?php echo CHtml::link('<i class="bi-printer"></i> Cetak Sales Order', array("pdfSaleOrder", "id" => $model->id), array(
                'class' => 'btn btn-outline-secondary btn-sm',
                'target' => '_blank'
            )); ?>
        <?php endif; ?>
        <?php if (empty($model->sales_order_number)): ?>
            <?php echo CHtml::link('<i class="bi-plus-lg"></i> Buat Sales Order', array("generateSalesOrder", "id" => $model->id), array('class' => 'btn btn-primary btn-sm')); ?>
        <?php endif; ?>

        <?php if (count($model->registrationServices) > 0 && empty($model->work_order_number)): ?>
            <?php echo CHtml::link('<i class="bi-plus-lg"></i> Buat Work Order', array("generateWorkOrder", "id" => $model->id), array('class' => 'btn btn-primary btn-sm')); ?>
        <?php endif; ?>

        <?php if (empty($invoices)): ?>
            <?php if (!empty($model->registrationServices) && (!empty($model->registrationProducts) && $model->getTotalQuantityMovementLeft() == 0)): ?>
                <?php echo CHtml::link('<i class="bi-check"></i> Persetujuan', array("updateApproval", "id" => $model->id), array('class' => 'btn btn-primary btn-sm')); ?>
            <?php elseif (!empty($model->registrationServices) && empty($model->registrationProducts)): ?>
                <?php echo CHtml::link('<i class="bi-check"></i> Persetujuan', array("updateApproval", "id" => $model->id), array('class' => 'btn btn-primary btn-sm')); ?>
            <?php elseif (empty($model->registrationServices) && !empty($model->registrationProducts) && $model->getTotalQuantityMovementLeft() == 0): ?>
                <?php echo CHtml::link('<i class="bi-check"></i> Persetujuan', array("updateApproval", "id" => $model->id), array('class' => 'btn btn-primary btn-sm')); ?>
            <?php endif; ?>
        <?php endif; ?>
        
        <?php if ($model->status == "Approved" && $model->status !== 'CANCELLED!!!'): ?>
            <?php echo CHtml::link('<i class="bi-plus-lg"></i> Buat Invoice', array("/frontEnd/invoice/create", "registrationId" => $model->id), array('class' => 'btn btn-primary btn-sm')); ?>
        <?php endif; ?>
    </div>
</div>

<div>
<?php echo CHtml::beginForm(); ?>
    <table class="table detail-table">
        <tbody>
            <tr>
                <td>Transaction #</td>
                <td><?php echo CHtml::encode(CHtml::value($model, 'transaction_number')); ?></td>
                <td>Customer</td>
                <td><?php echo CHtml::encode(CHtml::value($model, 'customer.name')); ?></td>
            </tr>
            <tr>
                <td>Tanggal</td>
                <td><?php echo CHtml::encode(Yii::app()->dateFormatter->format("d MMMM yyyy HH:mm", CHtml::value($model, 'transaction_date'))); ?></td>
                <td>Tipe</td>
                <td><?php echo CHtml::encode(CHtml::value($model, 'customer.customer_type')); ?></td>
            </tr>
            <tr>
                <td>Repair Type</td>
                <td><?php echo CHtml::encode(CHtml::value($model, 'repair_type')); ?></td>
                <td>Alamat</td>
                <td><?php echo CHtml::encode(CHtml::value($model, 'customer.address')); ?></td>
            </tr>
            <tr>
                <td>Document Status</td>
                <td><?php echo Ui::status(CHtml::value($model, 'status')); ?></td>
                <td>Mobile Phone</td>
                <td><?php echo CHtml::encode(CHtml::value($model, 'customer.mobile_phone')); ?></td>
            </tr>
            <tr>
                <td>Insurance Company</td>
                <td><?php echo CHtml::encode(CHtml::value($model, 'insuranceCompany.name')); ?></td>
                <td>Email</td>
                <td><?php echo CHtml::encode(CHtml::value($model, 'customer.email')); ?></td>
            </tr>
            <tr>
                <td>Vehicle Status</td>
                <td><?php echo Ui::status(CHtml::value($model, 'vehicle.status_location')); ?></td>
                <td>Plate #</td>
                <td><?php echo CHtml::encode(CHtml::value($model, 'vehicle.plate_number')); ?></td>
            </tr>
            <tr>
                <td>Problem</td>
                <td><?php echo CHtml::encode(CHtml::value($model, 'problem')); ?></td>
                <td>Kendaraan</td>
                <td>
                    <?php echo CHtml::encode(CHtml::value($model, 'vehicle.carMake.name')); ?> -
                    <?php echo CHtml::encode(CHtml::value($model, 'vehicle.carModel.name')); ?> -
                    <?php echo CHtml::encode(CHtml::value($model, 'vehicle.carSubModel.name')); ?>
                </td>
            </tr>
            <tr>
                <td>Sales Person</td>
                <td><?php echo CHtml::encode(CHtml::value($model, 'employeeIdSalesPerson.name')); ?></td>
                <td>Mileage (KM)</td>
                <td><?php echo CHtml::encode(CHtml::value($model, 'vehicle_mileage')); ?></td>
            </tr>
            <tr>
                <td>Mekanik</td>
                <td><?php echo CHtml::encode(CHtml::value($model, 'employeeIdAssignMechanic.name')); ?></td>
                <td>WO #</td>
                <td><?php echo CHtml::encode(CHtml::value($model, 'work_order_number')); ?></td>
            </tr>
            <tr>
                <td>Status Service</td>
                <td><?php echo Ui::status(CHtml::value($model, 'service_status')); ?></td>
                <td>SO #</td>
                <td><?php echo CHtml::encode(CHtml::value($model, 'sales_order_number')); ?></td>
            </tr>
            <tr>
                <td>Status Barang</td>
                <td><?php echo ($model->totalQuantityMovementLeft > 0) ? 'Pending' : 'Completed'; ?></td>
                <td>Invoice #</td>
                <td>
                    <?php $invoice = InvoiceHeader::model()->findByAttributes(array('registration_transaction_id' => $model->id, 'user_id_cancelled' => null)) ?>
                    <?php echo CHtml::encode(CHtml::value($invoice, 'invoice_number')); ?>
                </td>
            </tr>
            <tr>
                <td>Kondisi Awal</td>
                <td><?php echo CHtml::encode(CHtml::value($model, 'initial_condition_memo')); ?></td>
                <td>Rekomendasi Awal</td>
                <td><?php echo CHtml::encode(CHtml::value($model, 'initial_recommendation')); ?></td>
            </tr>
            <tr>
                <td>Kondisi Akhir</td>
                <td><?php echo CHtml::encode(CHtml::value($model, 'final_condition_memo')); ?></td>
                <td>Rekomendasi Akhir</td>
                <td><?php echo CHtml::encode(CHtml::value($model, 'final_recommendation')); ?></td>
            </tr>
        </tbody>
    </table>

    <hr />

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Memo</th>
                <th>Tanggal</th>
                <th>Dikirim Oleh</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($registrationMemos) > 0): ?>
                <?php foreach ($registrationMemos as $i => $registrationMemo): ?>
                    <tr>
                        <td><?php echo CHtml::encode($registrationMemo->memo); ?></td>
                        <td><?php echo $registrationMemo->date_time; ?></td>
                        <td><?php echo $registrationMemo->user->username; ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="3" class="text-center">Belum ada pesan</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
    <div class="page-actions">
        <?php echo CHtml::link('<i class="bi-plus-lg"></i> Memo', array("addMemo", "id" => $model->id), array('class' => 'btn btn-primary btn-sm')); ?>
        <?php //echo CHtml::link('<i class="bi-plus-lg"></i> Kondisi & Rekomendasi', array("addRecommendation", "id" => $model->id), array('class' => 'btn btn-primary btn-sm')); ?>
    </div>
</div>

<hr />

<div class="detail">
    <fieldset>
        <legend class="form-section-title">Detail</legend>
        <?php
        $tabsArray = array();
        $tabsArray['Billing'] = array(
            'id' => 'billing',
            'content' => $this->renderPartial('_viewBilling', array(
                'model' => $model,
                'products' => $products,
                'services' => $services,
            ), TRUE)
        );
        $tabsArray['Movement'] = array(
            'id' => 'movement',
            'content' => $this->renderPartial('_viewMovement', array(
                'model' => $model,
                'products' => $products,
            ), TRUE)
        );
        $tabsArray['History'] = array(
            'id' => 'history',
            'content' => $this->renderPartial('_viewHistory', array(
                'model' => $model
            ), TRUE)
        );
        ?>
        <?php $this->widget('zii.widgets.jui.CJuiTabs', array(
            'tabs' => $tabsArray,
            // additional javascript options for the tabs plugin
            'options' => array('collapsible' => true),
        )); ?>
    </fieldset>
</div>

<?php echo CHtml::endForm(); ?>

<?php $this->beginWidget('zii.widgets.jui.CJuiDialog', array(
    'id' => 'cancel-message-dialog',
    // additional javascript options for the dialog plugin
    'options' => array(
        'title' => 'Cancel Message',
        'autoOpen' => false,
        'width' => 'auto',
        'modal' => false,
    ),
));?>
<div>
    <?php $hasFlash = Yii::app()->user->hasFlash('message'); ?>
    <?php if ($hasFlash): ?>
        <div class="flash-error">
            <?php echo Yii::app()->user->getFlash('message'); ?>
        </div>
    <?php endif; ?>
</div>
<?php $this->endWidget('zii.widgets.jui.CJuiDialog'); ?>

<script>
    $(document).ready(function() {
        var hasFlash = <?php echo $hasFlash ? 'true' : 'false' ?>;
        if (hasFlash) {
            $("#cancel-message-dialog").dialog({modal: 'false'});
        }
    });
</script>