<div class="result-count">
    <?php echo ReportHelper::summaryText($customerDataProvider); ?>
</div>

<div class="table-responsive table-list" id="vehicle-data-grid">
    <table class="table table-sm table-bordered table-hover" id="vehicle-data-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Customer</th>
                <th>HP #</th>
                <th>Email</th>
                <th>Tipe</th>
                <th>Status</th>
                <th style="width: 8%"></th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($customerDataProvider->data as $customer): ?>
                <tr>
                    <td><?php echo CHtml::encode(CHtml::value($customer, 'id')); ?></td>
                    <td><?php echo CHtml::encode(CHtml::value($customer, 'name')); ?></td>
                    <td><?php echo CHtml::encode(CHtml::value($customer, 'mobile_phone')); ?></td>
                    <td><?php echo CHtml::encode(CHtml::value($customer, 'email')); ?></td>
                    <td><?php echo CHtml::encode(CHtml::value($customer, 'customer_type')); ?></td>
                    <td><?php echo Ui::status(CHtml::value($customer, 'status')); ?></td>
                    <td>
                        <?php echo CHtml::link('<i class="bi-eye"></i>', array("view", "id" => $customer->id), array('class' => 'btn btn-outline-secondary btn-sm btn-icon', 'title' => 'Lihat detail', 'aria-label' => 'Lihat detail')); ?>
                        <?php echo CHtml::link('<i class="bi-pencil"></i>', array("update", "id" => $customer->id), array('class' => 'btn btn-outline-secondary btn-sm btn-icon', 'title' => 'Ubah', 'aria-label' => 'Ubah')); ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="text-end">
        <?php $this->widget('system.web.widgets.pagers.CLinkPager', array(
            'pages' => $customerDataProvider->pagination,
        )); ?>
    </div>
</div>