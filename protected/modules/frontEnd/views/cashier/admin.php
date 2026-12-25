<?php
/* @var $this RegistrationTransactionController */
/* @var $data RegistrationTransaction */

$this->breadcrumbs = array(
'Registration Transactions' => array('admin'),
'Manage',
);
?>
<div class="page-header d-print-none">
    <h1 class="page-title">Daftar Pembayaran</h1>
    <div class="page-actions">
        <?php echo CHtml::link('<i class="bi-plus-lg"></i> Tambah', array("invoiceList"), array('class' => 'btn btn-primary btn-sm')); ?>
    </div>
</div>

<div class="result-count">
    <?php echo ReportHelper::summaryText($dataProvider); ?>
</div>

<div class="table-responsive table-list">
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th style="min-width: 200px">Payment #</th>
                <th style="min-width: 150px">Tanggal</th>
                <th style="min-width: 150px">Customer</th>
                <th style="min-width: 150px">Asuransi</th>
                <th style="min-width: 150px">Total</th>
                <th style="min-width: 150px">Created By</th>
                <th style="min-width: 150px">Approval Status</th>
                <th style="min-width: 150px">Tanggal Input</th>
                <th style="min-width: 150px"></th>
            </tr>
            <tr class="table-light">
                <th>
                    <?php echo CHtml::activeTextField($model, 'payment_number', array(
                        'class' => 'form-control',
                        'onchange' => 'var url = ' . CJSON::encode($this->createUrl('admin')) . '; window.location.href = url + (url.indexOf("?") < 0 ? "?" : "&") + "PaymentIn[payment_number]=" + encodeURIComponent(this.value);',
                    )); ?>
                </th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($dataProvider->data as $data): ?>
                <tr id="sale_estimation_data_container">
                    <td><?php echo CHtml::encode(CHtml::value($data, 'payment_number')); ?></td>
                    <td><?php echo CHtml::encode(Yii::app()->dateFormatter->format("d MMM yyyy", CHtml::value($data, 'payment_date'))); ?></td>
                    <td><?php echo CHtml::encode(CHtml::value($data, 'customer.name')); ?></td>
                    <td><?php echo CHtml::encode(CHtml::value($data, 'insuranceCompany.name')); ?></td>
                    <td class="text-end"><?php echo CHtml::encode(Yii::app()->numberFormatter->format("#,##0.00", CHtml::value($data, 'payment_amount'))); ?></td>
                    <td><?php //echo CHtml::encode(CHtml::value($data, 'user.username')); ?></td>
                    <td><?php //echo CHtml::encode(CHtml::value($data, 'approvalStatus')); ?></td>
                    <td><?php echo CHtml::encode(Yii::app()->dateFormatter->format("d MMM yyyy", CHtml::value($data, 'created_datetime'))); ?></td>
                    <td>
                        <?php echo CHtml::link('<i class="bi-eye"></i>', array("view", "id" => $data->id), array('class' => 'btn btn-outline-secondary btn-sm btn-icon', 'title' => 'Lihat detail', 'aria-label' => 'Lihat detail')); ?>
                        <?php //echo CHtml::link('<i class="bi-pencil"></i>', array("update", "id" => $data->id), array('class' => 'btn btn-outline-secondary btn-sm btn-icon', 'title' => 'Ubah', 'aria-label' => 'Ubah')); ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="text-end">
        <?php $this->widget('system.web.widgets.pagers.CLinkPager', array(
            'pages' => $dataProvider->pagination,
        )); ?>
    </div>
</div>
