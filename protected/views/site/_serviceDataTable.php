<div class="result-count">
    <?php echo ReportHelper::summaryText($serviceDataProvider); ?>
</div>

<div class="table-responsive table-list" id="vehicle-data-grid">
    <table class="table table-sm table-bordered table-hover" id="vehicle-data-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Kode</th>
                <th>Jasa</th>
                <th>Kategori</th>
                <th>Tipe</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($serviceDataProvider->data as $service): ?>
                <tr>
                    <td><?php echo CHtml::encode(CHtml::value($service, 'id')); ?></td>
                    <td><?php echo CHtml::encode(CHtml::value($service, 'code')); ?></td>
                    <td><?php echo CHtml::encode(CHtml::value($service, 'name')); ?></td>
                    <td><?php echo CHtml::encode(CHtml::value($service, 'serviceCategory.name')); ?></td>
                    <td><?php echo CHtml::encode(CHtml::value($service, 'serviceType.name')); ?></td>

                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="text-end">
        <?php $this->widget('system.web.widgets.pagers.CLinkPager', array(
            'pages' => $serviceDataProvider->pagination,
        )); ?>
    </div>
</div>