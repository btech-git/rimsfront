<?php
/* @var $this VehicleInspectionController */
/* @var $model VehicleInspection */

$this->breadcrumbs = array(
    'Vehicle Inspections' => array('admin'),
    'Manage',
);

?>

<div class="page-header d-print-none">
    <h1 class="page-title">Riwayat Inspeksi <?php echo CHtml::encode($vehicle->plate_number); ?></h1>
    <div class="page-actions">
        <?php echo CHtml::link('<i class="bi-arrow-left"></i> Daftar', array('/frontEnd/vehicleInspection/admin'), array('class' => 'btn btn-outline-secondary btn-sm')); ?>
    </div>
</div>

<div id="maincontent">
    <p class="page-note"><?php echo CHtml::encode(CHtml::value($vehicle, 'customer.name')); ?>, rangka # <?php echo CHtml::encode($vehicle->frame_number); ?></p>
        <?php $this->widget('zii.widgets.grid.CGridView', array(
            'id' => 'vehicle-inspection-grid',
            'dataProvider' => $vehicleInspectionDataProvider,
            'filter' => $vehicleInspection,
            'template' => '{items}<div class="clearfix">{summary}{pager}</div>',
            'pager' => array(
                'cssFile' => false,
                'header' => '',
            ),
            'columns' => array(
                'inspection_date',
                array('name' => 'inspection_id', 'value' => '$data->inspection->name'),
                'status',
                array(
                    'class' => 'CButtonColumn',
                    'template' => '{view} {update} {delete}',
                    'buttons' => array(
                        'view' => array(
                            'visible' => 'Yii::app()->user->checkAccess("frontDesk.vehicleInspection.view")'
                        ),
                        'update' => array(
                            'label' => 'Update',
                            'url' => 'Yii::app()->createUrl("frontEnd/vehicleInspection/update", array("id"=>$data->id, "vehicleId"=>$_GET["vehicleId"], "wonumber"=>$_GET["wonumber"]))',
                            'visible' => 'Yii::app()->user->checkAccess("frontDesk.vehicleInspection.update")'
                        ),
                        'delete' => array(
                            'visible' => 'Yii::app()->user->checkAccess("frontDesk.vehicleInspection.delete")'
                        ),
                    ),
                ),
            ),
        )); ?>
</div>
