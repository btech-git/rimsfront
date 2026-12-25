<?php echo CHtml::beginForm(); ?>
    <div class="page-header d-print-none">
        <h1 class="page-title">Data Permintaan Harga</h1>
        <div class="page-actions">
            <?php echo CHtml::link('<i class="bi-plus-lg"></i> Tambah', array("create"), array('class' => 'btn btn-primary btn-sm')); ?>
        </div>
    </div>

    <div id="customer_data_container">
        <div class="result-count">
            <?php echo ReportHelper::summaryText($dataProvider); ?>
        </div>

        <div class="table-responsive" id="vehicle-data-grid">
            <table class="table table-sm table-bordered table-hover" id="vehicle-data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Produk</th>
                        <th>Tanggal</th>
                        <th>Quantity</th>
                        <th>User Request</th>
                        <th>Note Request</th>
                        <th>Branch Request</th>
                        <th>Tanggal Reply</th>
                        <th>Recommended Price</th>
                        <th>User Reply</th>
                        <th>Note Reply</th>
                        <th>Branch Reply</th>
                        <th style="width: 8%"></th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($dataProvider->data as $model): ?>
                        <tr>
                            <td><?php echo CHtml::encode(CHtml::value($model, 'id')); ?></td>
                            <td><?php echo CHtml::encode(CHtml::value($model, 'product_name')); ?></td>
                            <td><?php echo CHtml::encode(CHtml::value($model, 'request_date')); ?></td>
                            <td><?php echo CHtml::encode(CHtml::value($model, 'quantity')); ?></td>
                            <td><?php echo CHtml::encode(CHtml::value($model, 'userIdRequest.username')); ?></td>
                            <td><?php echo CHtml::encode(CHtml::value($model, 'request_note')); ?></td>
                            <td><?php echo CHtml::encode(CHtml::value($model, 'branchIdRequest.code')); ?></td>
                            <td><?php echo CHtml::encode(CHtml::value($model, 'reply_date')); ?></td>
                            <td><?php echo CHtml::encode(CHtml::value($model, 'recommended_price')); ?></td>
                            <td><?php echo CHtml::encode(CHtml::value($model, 'userIdReply.username')); ?></td>
                            <td><?php echo CHtml::encode(CHtml::value($model, 'reply_note')); ?></td>
                            <td><?php echo CHtml::encode(CHtml::value($model, 'branchIdReply.code')); ?></td>
                            <td>
                                <?php echo CHtml::link('<i class="bi-eye"></i>', array("view", "id" => $model->id), array('class' => 'btn btn-outline-secondary btn-sm btn-icon', 'title' => 'Lihat detail', 'aria-label' => 'Lihat detail')); ?>
                                <?php echo CHtml::link('<i class="bi-pencil"></i>', array("update", "id" => $model->id), array('class' => 'btn btn-outline-secondary btn-sm btn-icon', 'title' => 'Ubah', 'aria-label' => 'Ubah')); ?>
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
    </div>
<?php echo CHtml::endForm(); ?>