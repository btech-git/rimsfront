<?php
/* @var $this VehicleController */
/* @var $model Vehicle */

$this->breadcrumbs=array(
	'Vehicle'=>array('admin'),
	'Vehicles'=>array('admin'),
	//$model->id=>array('view','id'=>$model->id),
	'Update',
);

$this->menu=array(
	array('label'=>'List Vehicle', 'url'=>array('index')),
	array('label'=>'Create Vehicle', 'url'=>array('create')),
	array('label'=>'View Vehicle', 'url'=>array('view', 'id'=>$model->id)),
	array('label'=>'Manage Vehicle', 'url'=>array('admin')),
);
?>

<div class="page-header d-print-none">
    <h1 class="page-title">Update Lokasi <?php echo CHtml::encode($model->plate_number); ?></h1>
    <div class="page-actions">
        <?php echo CHtml::link('<i class="bi-car-front"></i> Detail Kendaraan', array('/master/vehicle/view', 'id' => $model->id), array('class' => 'btn btn-outline-secondary btn-sm')); ?>
    </div>
</div>

<div id="maincontent">

    <table class="table detail-table">
        <tbody>
            <tr>
                <th>Mobil Tipe</th>
                <td>
                    <?php echo CHtml::encode(CHtml::value($model, 'carMake.name')); ?> -
                    <?php echo CHtml::encode(CHtml::value($model, 'carModel.name')); ?> -
                    <?php echo CHtml::encode(CHtml::value($model, 'carSubModel.name')); ?>
                </td>
                <th>Plat #</th>
                <td><?php echo CHtml::encode(CHtml::value($model, 'plate_number')); ?></td>
            </tr>
            <tr>
                <th>Tahun</th>
                <td><?php echo CHtml::encode(CHtml::value($model, 'year')); ?></td>
                <th>Rangka #</th>
                <td><?php echo CHtml::encode(CHtml::value($model, 'frame_number')); ?></td>
            </tr>
            <tr>
                <th>Warna</th>
                <td><?php echo CHtml::encode(CHtml::value($model, 'colors.name')); ?></td>
                <th>Mesin #</th>
                <td><?php echo CHtml::encode(CHtml::value($model, 'machine_number')); ?></td>
            </tr>
            <tr>
                <th>Transmisi</th>
                <td><?php echo CHtml::encode(CHtml::value($model, 'transmission')); ?></td>
                <th>Bensin/Diesel</th>
                <td><?php echo CHtml::encode(CHtml::value($model, 'fuel_type')); ?></td>
            </tr>
            <tr>
                <th>Power</th>
                <td><?php echo CHtml::encode(CHtml::value($model, 'power')); ?></td>
                <th>Drivetrain</th>
                <td><?php echo CHtml::encode(CHtml::value($model, 'drivetrain')); ?></td>
            </tr>
            <tr>
                <th>Asuransi</th>
                <td><?php echo CHtml::encode(CHtml::value($model, 'insuranceCompany.name')); ?></td>
                <th>Chasis</th>
                <td><?php echo CHtml::encode(CHtml::value($model, 'chasis_code')); ?></td>
            </tr>
            <tr>
                <th>Lokasi</th>
                <td><?php echo Ui::status(CHtml::value($model, 'status_location')); ?></td>
                <th>Note</th>
                <td><?php echo CHtml::encode(CHtml::value($model, 'notes')); ?></td>
            </tr>
        </tbody>
    </table>
        
    <?php $customer = Customer::model()->findByPk($model->customer_id); ?>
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
        <?php if ($statusErrorMessage !== ''): ?>
            <div class="errorSummary"><?php echo CHtml::encode($statusErrorMessage); ?></div>
        <?php endif; ?>
        <fieldset class="form-section">
            <legend class="form-section-title">Lokasi Baru</legend>
            <p class="page-note">Langkah berikutnya untuk kendaraan ini: <strong><?php echo CHtml::encode($nextStatus); ?></strong>.</p>
            <?php echo CHtml::activeDropDownList($model, 'status_location', array(
                'Masuk Lokasi' => 'Masuk Lokasi',
                'On-Progress' => 'On-Progress',
                'Keluar Lokasi' => 'Keluar Lokasi',
            ), array('empty' => 'Pilih Status', 'class' => 'form-select', 'aria-label' => 'Lokasi baru', 'options' => array($nextStatus => array('selected' => true)))); ?>
            <?php echo CHtml::error($model, 'status_location'); ?>
        </fieldset>
        
        <div class="form-actions">
            <?php echo CHtml::submitButton('Simpan', array('class' => 'btn btn-primary')); ?>
        </div>

        <?php $this->endWidget(); ?>

    </div><!-- form -->
</div>
