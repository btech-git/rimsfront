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
            </tr>
        </thead>

        <tbody>
            <?php foreach ($customerDataProvider->data as $customer): ?>
                <tr>
                    <td><?php echo CHtml::encode(CHtml::value($customer, 'id')); ?></td>
                    <td><?php echo CHtml::link($customer->name, array("/master/customer/view", "id"=>$customer->id), array("target" => "_blank")); ?></td>
                    <td><?php echo CHtml::encode(CHtml::value($customer, 'mobile_phone')); ?></td>
                    <td><?php echo CHtml::encode(CHtml::value($customer, 'email')); ?></td>
                    <td><?php echo CHtml::encode(CHtml::value($customer, 'customer_type')); ?></td>
                    <td><?php echo Ui::status(CHtml::value($customer, 'status')); ?></td>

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