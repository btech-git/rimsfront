<div class="result-count">
    <?php echo ReportHelper::summaryText($vehicleDataProvider); ?>
</div>

<div class="table-responsive table-list" id="vehicle-data-grid">
    <table class="table table-sm table-bordered table-hover" id="vehicle-data-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Plat #</th>
                <th>Customer</th>
                <th>Phone</th>
                <th>Merk</th>
                <th>Model</th>
                <th>Tipe</th>
                <th>Warna</th>
                <th></th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($vehicleDataProvider->data as $vehicle): ?>
                <tr>
                    <td><?php echo CHtml::encode(CHtml::value($vehicle, 'id')); ?></td>
                    <td><?php echo CHtml::encode(CHtml::value($vehicle, 'plate_number')); ?></td>
                    <td><?php echo CHtml::encode(CHtml::value($vehicle, 'customer.name')); ?></td>
                    <td><?php echo CHtml::encode(CHtml::value($vehicle, 'customer.mobile_phone')); ?></td>
                    <td><?php echo CHtml::encode(CHtml::value($vehicle, 'carMake.name')); ?></td>
                    <td><?php echo CHtml::encode(CHtml::value($vehicle, 'carModel.name')); ?></td>
                    <td><?php echo CHtml::encode(CHtml::value($vehicle, 'carSubModel.name')); ?></td>
                    <td><?php echo CHtml::encode(CHtml::value($vehicle, 'color.name')); ?></td>
                    <td>
                        <?php echo CHtml::link('<i class="bi-eye"></i>', array("view", "id" => $vehicle->id), array('class' => 'btn btn-outline-secondary btn-sm btn-icon', 'title' => 'Lihat detail', 'aria-label' => 'Lihat detail')); ?>
                        <?php echo CHtml::link('<i class="bi-pencil"></i>', array("update", "id" => $vehicle->id), array('class' => 'btn btn-outline-secondary btn-sm btn-icon', 'title' => 'Ubah', 'aria-label' => 'Ubah')); ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="text-end">
        <?php $this->widget('system.web.widgets.pagers.CLinkPager', array(
            'pages' => $vehicleDataProvider->pagination,
        )); ?>
    </div>
</div>