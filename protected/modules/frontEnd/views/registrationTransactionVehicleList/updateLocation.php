<?php
/* @var $this VehicleController */
/* @var $vehicle Vehicle */

$this->breadcrumbs=array(
	'Vehicle'=>array('admin'),
	'Vehicles'=>array('admin'),
	//$vehicle->id=>array('view','id'=>$vehicle->id),
	'Update',
);

$this->menu=array(
	array('label'=>'List Vehicle', 'url'=>array('index')),
	array('label'=>'Create Vehicle', 'url'=>array('create')),
	array('label'=>'View Vehicle', 'url'=>array('view', 'id'=>$vehicle->id)),
	array('label'=>'Manage Vehicle', 'url'=>array('admin')),
);
?>

<div class="page-header d-print-none">
    <h1 class="page-title">Update Lokasi <?php echo CHtml::encode($vehicle->plate_number); ?></h1>
    <div class="page-actions">
        <?php echo CHtml::link('<i class="bi-car-front"></i> Detail Kendaraan', array('/master/vehicle/view', 'id' => $vehicle->id), array('class' => 'btn btn-outline-secondary btn-sm')); ?>
    </div>
</div>

<div id="maincontent">

    <table class="table detail-table">
        <tbody>
            <tr>
                <th>Mesin #</th>
                <td><?php echo CHtml::encode(CHtml::value($vehicle, 'machine_number')); ?></td>
                <th>Plat #</th>
                <td><?php echo CHtml::encode(CHtml::value($vehicle, 'plate_number')); ?></td>
            </tr>
            <tr>
                <th>Rangka #</th>
                <td><?php echo CHtml::encode(CHtml::value($vehicle, 'frame_number')); ?></td>
                <th>Mobil Tipe</th>
                <td>
                    <?php echo CHtml::encode(CHtml::value($vehicle, 'carMake.name')); ?> -
                    <?php echo CHtml::encode(CHtml::value($vehicle, 'carModel.name')); ?> -
                    <?php echo CHtml::encode(CHtml::value($vehicle, 'carSubModel.name')); ?>
                </td>
            </tr>
            <tr>
                <th>Warna</th>
                <td><?php echo CHtml::encode(CHtml::value($vehicle, 'color.name')); ?></td>
                <th>Tahun</th>
                <td><?php echo CHtml::encode(CHtml::value($vehicle, 'year')); ?></td>
            </tr>
            <tr>
                <th>Transmisi</th>
                <td><?php echo CHtml::encode(CHtml::value($vehicle, 'transmission')); ?></td>
                <th>Bensin/Diesel</th>
                <td><?php echo CHtml::encode(CHtml::value($vehicle, 'fuel_type')); ?></td>
            </tr>
            <tr>
                <th>Power</th>
                <td><?php echo CHtml::encode(CHtml::value($vehicle, 'power')); ?></td>
                <th>Drivetrain</th>
                <td><?php echo CHtml::encode(CHtml::value($vehicle, 'drivetrain')); ?></td>
            </tr>
            <tr>
                <th>Asuransi</th>
                <td><?php echo CHtml::encode(CHtml::value($vehicle, 'insuranceCompany.name')); ?></td>
                <th>Chasis</th>
                <td><?php echo CHtml::encode(CHtml::value($vehicle, 'chasis_code')); ?></td>
            </tr>
            <tr>
                <th>Lokasi</th>
                <td><?php echo Ui::status(CHtml::value($vehicle, 'status_location')); ?></td>
                <th>Note</th>
                <td><?php echo CHtml::encode(CHtml::value($vehicle, 'notes')); ?></td>
            </tr>
        </tbody>
    </table>
        
    <?php $customer = Customer::model()->findByPk($vehicle->customer_id); ?>
    <div class="panel">
        <h2>Customer</h2>
        <?php echo CHtml::link(CHtml::encode(CHtml::value($customer, 'name')), array('/master/customer/view', 'id' => CHtml::value($customer, 'id')), array('target' => '_blank')); ?>
        (<?php echo CHtml::encode(CHtml::value($customer, 'customer_type')); ?>)<br />
        <?php echo CHtml::encode(CHtml::value($customer, 'address')); ?>, <?php echo CHtml::encode(CHtml::value($customer, 'city.name')); ?><br />
        <?php echo CHtml::encode(CHtml::value($customer, 'mobile_phone')); ?>
    </div>
    
    <div class="form">
        <?php $form = $this->beginWidget('CActiveForm', array(
            'id' => 'vehicle-form',
            'enableAjaxValidation' => false,
        )); ?>
        <fieldset class="form-section">
            <legend class="form-section-title">Lokasi Baru</legend>
            <?php echo CHtml::activeDropDownList($vehicle, 'status_location', array(
                'Masuk Bengkel' => 'Masuk Bengkel',
                'Mulai Service' => 'Mulai Service',
                'Selesai Service' => 'Selesai Service',
                'Keluar Bengkel' => 'Keluar Bengkel',
            ), array('empty' => 'Pilih Status', 'class' => 'form-select', 'aria-label' => 'Lokasi baru')); ?>
            <?php echo CHtml::error($vehicle, 'status_location'); ?>
        </fieldset>
        
        <div class="form-actions">
            <?php echo CHtml::submitButton('Simpan', array('class' => 'btn btn-primary')); ?>
        </div>

        <?php $this->endWidget(); ?>

    </div><!-- form -->
</div>
