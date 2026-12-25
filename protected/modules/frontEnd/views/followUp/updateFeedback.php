<?php $this->breadcrumbs = array(
    'Material Request'=>array('admin'),
    'Create',
); ?>

<div class="page-header d-print-none">
    <h1 class="page-title">Feedback Customer</h1>
    <div class="page-actions">
        <?php echo CHtml::link('<i class="bi-arrow-left"></i> Daftar', array("adminSales"), array('class' => 'btn btn-outline-secondary btn-sm')); ?>
    </div>
</div>

<?php echo CHtml::beginForm(); ?>
    <table class="table detail-table">
        <tbody>
            <tr>
                <th>Transaction #</th>
                <td><?php echo CHtml::encode(CHtml::value($registrationTransaction, 'transaction_number')); ?></td>
                <th>Plat #</th>
                <td><?php echo CHtml::encode(CHtml::value($registrationTransaction, 'vehicle.plate_number')); ?></td>
            </tr>
            <tr>
                <th>Tanggal</th>
                <td><?php echo CHtml::encode(Yii::app()->dateFormatter->format("d MMMM yyyy", CHtml::value($registrationTransaction, 'transaction_date'))); ?></td>
                <th>Mobil Tipe</th>
                <td>
                    <?php echo CHtml::encode(CHtml::value($registrationTransaction, 'vehicle.carMake.name')); ?> -
                    <?php echo CHtml::encode(CHtml::value($registrationTransaction, 'vehicle.carModel.name')); ?> -
                    <?php echo CHtml::encode(CHtml::value($registrationTransaction, 'vehicle.carSubModel.name')); ?>
                </td>
            </tr>
            <tr>
                <th>Customer</th>
                <td><?php echo CHtml::encode(CHtml::value($registrationTransaction, 'customer.name')); ?></td>
                <th>Mileage (km)</th>
                <td><?php echo CHtml::encode(CHtml::value($registrationTransaction, 'vehicle_mileage')); ?></td>
            </tr>
            <tr>
                <th>Customer Type</th>
                <td><?php echo CHtml::encode(CHtml::value($registrationTransaction, 'customer.customer_type')); ?></td>
                <th>Problem</th>
                <td><?php echo CHtml::encode(CHtml::value($registrationTransaction, 'problem')); ?></td>
            </tr>
            <tr>
                <th>Sales Person</th>
                <td><?php echo CHtml::encode(CHtml::value($registrationTransaction, 'employeeIdSalesPerson.name')); ?></td>
                <th>Status</th>
                <td><?php echo Ui::status(CHtml::value($registrationTransaction, 'status')); ?></td>
            </tr>
            <tr>
                <th>Repair Type</th>
                <td><?php echo CHtml::encode(CHtml::value($registrationTransaction, 'repair_type')); ?></td>
                <th>Service Status</th>
                <td><?php echo Ui::status(CHtml::value($registrationTransaction, 'service_status')); ?></td>
            </tr>
            <tr>
                <th>Payment Status</th>
                <td><?php echo Ui::status(CHtml::value($registrationTransaction, 'payment_status')); ?></td>
                <th>Vehicle Status</th>
                <td><?php echo Ui::status(CHtml::value($registrationTransaction, 'vehicle_status')); ?></td>
            </tr>
            <tr>
                <th>Sales Order #</th>
                <td><?php echo CHtml::encode(CHtml::value($registrationTransaction, 'sales_order_number')); ?></td>
                <th>Sales Order Date</th>
                <td><?php echo CHtml::encode(CHtml::value($registrationTransaction, 'sales_order_date')); ?></td>
            </tr>
            <tr>
                <th>Work Order #</th>
                <td><?php echo CHtml::encode(CHtml::value($registrationTransaction, 'work_order_number')); ?></td>
                <th>Work Order date</th>
                <td><?php echo CHtml::encode(CHtml::value($registrationTransaction, 'work_order_date')); ?></td>
            </tr>
            <tr>
                <th>Invoice #</th>
                <td>
                    <?php $invoice = InvoiceHeader::model()->findByAttributes(array('registration_transaction_id' => $registrationTransaction->id)) ?>
                    <?php echo CHtml::encode(CHtml::value($invoice, 'invoice_number')); ?>
                </td>
                <th>Assigned Mechanic</th>
                <td><?php echo CHtml::encode(CHtml::value($registrationTransaction, 'employeeIdAssignMechanic.name')); ?></td>
            </tr>
        </tbody>
    </table>

    <?php if (!empty($registrationTransaction->registrationProducts)): ?>
        <fieldset class="form-section">
            <legend class="form-section-title">Produk</legend>
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Name</th>
                        <th>Quantity</th>
                        <th>Retail Price</th>
                        <th>Sale Price</th>
                        <th>Discount Type</th>
                        <th>Discount</th>
                        <th>Total Price</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($registrationTransaction->registrationProducts as $i => $product): ?>
                        <tr>
                            <td><?php echo $product->product->manufacturer_code; ?></td>
                            <td><?php echo $product->product->name; ?></td>
                            <td class="text-center"><?php echo $product->quantity; ?></td>
                            <td class="text-end"><?php echo number_format($product->retail_price,2); ?></td>
                            <td class="text-end"><?php echo number_format($product->sale_price,2); ?></td>
                            <td><?php echo $product->discount_type; ?></td>
                            <td><?php echo $product->discount_type == 'Percent' ? $product->discount : number_format($product->discount,0); ?></td>
                            <td class="text-end"><?php echo number_format($product->total_price,2); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td class="text-end" colspan="2">Total Qty</td>
                        <td class="text-center"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($registrationTransaction, "total_product"))); ?></td>
                        <td class="text-end" colspan="4">Sub Total Produk</td>
                        <td class="text-end"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($registrationTransaction, "total_product_price"))); ?></td>
                    </tr>
                </tfoot>
            </table>
        </fieldset>
    <?php endif; ?>

    <?php if (!empty($registrationTransaction->registrationServices)): ?>
        <fieldset class="form-section">
            <legend class="form-section-title">Jasa</legend>
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Claim</th>
                        <th>Price</th>
                        <th>Discount Type</th>
                        <th>Discount Price</th>
                        <th>Total Price</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($registrationTransaction->registrationServices as $i => $serviceDetail): ?>
                        <tr>
                            <td><?php echo $serviceDetail->service->name; ?></td>
                            <td><?php echo $serviceDetail->claim; ?></td>
                            <td class="text-end"><?php echo number_format($serviceDetail->price,2); ?></td>
                            <td><?php echo $serviceDetail->discount_type; ?></td>
                            <td><?php echo $serviceDetail->discount_type == 'Percent' ? $serviceDetail->discount_price : number_format($serviceDetail->discount_price,2);; ?></td>
                            <td class="text-end"><?php echo number_format($serviceDetail->total_price,2); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td class="text-end" colspan="5">Sub Total Jasa</td>
                        <td class="text-end"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($registrationTransaction, "total_service_price"))); ?></td>
                    </tr>
                </tfoot>
            </table>
        </fieldset>
    <?php endif; ?>

    <fieldset class="form-section">
        <legend class="form-section-title">Feedback Customer</legend>
        <div>
            <?php echo CHtml::activeTextArea($registrationTransaction, 'feedback', array(
                'class' => 'form-control',
                'rows' => 5
            )); ?>
        </div>

        
        <div class="form-actions">
            <?php echo CHtml::link('Batal', array('adminSales'), array('class' => 'btn btn-outline-secondary', 'onclick' => 'return confirm("Batalkan? Data yang belum disimpan akan hilang.");')); ?>
            <?php echo CHtml::submitButton('Simpan', array('name' => 'Submit', 'confirm' => 'Simpan data ini?', 'class' => 'btn btn-primary')); ?>
            <?php echo IdempotentManager::generate(); ?>
        </div>
    </fieldset>
<?php echo CHtml::endForm(); ?>
