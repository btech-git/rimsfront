<div class="table-responsive">
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Service</th>
                <th style="width: 15%">Price</th>
                <th style="width: 10%">Disc Type</th>
                <th style="width: 10%">Discount</th>
                <th style="width: 15%">Total Price</th>
                <th style="width: 5%">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($registrationTransaction->serviceDetails as $i => $serviceDetail): ?>
                <tr>
                    <td>
                        <?php echo CHtml::activeHiddenField($serviceDetail, "[$i]service_id"); ?>
                        <?php echo CHtml::activeHiddenField($serviceDetail, "[$i]service_type_id"); ?>
                        <?php echo CHtml::activeHiddenField($serviceDetail, "[$i]sale_estimation_service_detail_id"); ?>
                        <?php echo CHtml::encode(CHtml::value($serviceDetail, 'service.name')); ?>
                    </td>
                    <td>
                        <?php echo CHtml::activeTextField($serviceDetail, "[$i]price", array(
                            'onchange' => CHtml::ajax(array(
                                'type' => 'POST',
                                'dataType' => 'JSON',
                                'url' => CController::createUrl('ajaxJsonTotalService', array('id' => $registrationTransaction->header->id, 'index'=>$i)),
                                'success' => 'function(data) {
                                    $("#total_amount_' . $i . '").html(data.totalPriceService);
                                    $("#total_discount").html(data.totalDiscount);
                                    $("#sub_total_service").html(data.subTotalService);
                                    $("#sub_total_transaction").html(data.subTotalTransaction);
                                    $("#tax_total_transaction").html(data.taxTotalTransaction);
                                    $("#grand_total_transaction").html(data.grandTotalTransaction);
                                }',
                            )),
                            'class' => "form-control",
                        )); ?>
                    </td>
                    <td>
                        <?php echo CHtml::activeDropDownList($serviceDetail,"[$i]discount_type", array(
                            'Nominal' => 'Nominal',
                            'Percent' => '%'
                        ), array('prompt'=>'Pilih Discount Type')); ?>
                    </td>
                    <td>
                        <?php echo CHtml::activeTextField($serviceDetail,"[$i]discount_price", array(
                            'size' => 5,
                            'onchange'=>CHtml::ajax(array(
                                'type'=>'POST',
                                'dataType'=>'JSON',
                                'url'=>CController::createUrl('ajaxJsonTotalService', array('id'=>$registrationTransaction->header->id, 'index'=>$i)),
                                'success'=>'function(data) {
                                    $("#total_amount_' . $i . '").html(data.totalPriceService);
                                    $("#total_discount").html(data.totalDiscount);
                                    $("#sub_total_service").html(data.subTotalService);
                                    $("#sub_total_transaction").html(data.subTotalTransaction);
                                    $("#tax_total_transaction").html(data.taxTotalTransaction);
                                    $("#grand_total_transaction").html(data.grandTotalTransaction);
                                }',
                            )),
                            'class' => "form-control",
                        )); ?>
                    </td>
                    <td class="text-end">
                        <?php echo CHtml::activeHiddenField($serviceDetail,"[$i]total_price",array('readonly'=>true)); ?>
                        <span id="total_amount_<?php echo $i; ?>">
                            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($serviceDetail, 'total_price'))); ?>
                        </span>
                    </td>
                    <td>
                        <?php if ($registrationTransaction->header->isNewRecord): ?>
                            <?php echo CHtml::htmlButton('<i class="bi-trash"></i>', array(
                                'class' => 'btn btn-outline-secondary btn-sm btn-icon',
                                'title' => 'Hapus baris',
                                'aria-label' => 'Hapus baris',
                                'onclick' => CHtml::ajax(array(
                                    'type' => 'POST',
                                    'url' => CController::createUrl('ajaxHtmlRemoveServiceDetail', array('id' => $registrationTransaction->header->id, 'index' => $i)),
                                    'update' => '#detail-service',
                                )),
                            )); ?>
                        <?php else: ?>
                            <?php echo CHtml::htmlButton('<i class="bi-trash"></i>', array(
                                'class' => 'btn btn-outline-secondary btn-sm btn-icon',
                                'title' => 'Hapus baris',
                                'aria-label' => 'Hapus baris',
                                'onclick' => CHtml::ajax(array(
                                    'type' => 'POST',
                                    'url' => CController::createUrl('ajaxHtmlRemoveServiceDetail', array('id' => $registrationTransaction->header->id, 'index' => $i)),
                                    'update' => '#detail-service',
                                )),
                            )); ?>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <td class="text-end fw-bold" colspan="4">Total Jasa</td>
                <td class="text-end fw-bold">
                    <span id="sub_total_service">
                        <?php echo CHtml::encode(Yii::app()->numberFormatter->format("#,##0.00", CHtml::value($registrationTransaction->header, 'subtotal_service'))); ?>                                                
                    </span>
                </td>
                <td></td>
            </tr>
        </tfoot>
    </table>
</div>
