<?php
/* @var $this SiteController */
/* @var $model LoginForm */
$branches = CHtml::listData(Branch::model()->findAllByAttributes(array('status' => 'Active')), 'id', 'name');
?>
<div class="login-page">
    <div class="login-card">
        <img src="<?php echo Yii::app()->baseUrl . '/images/rap-logo.png'; ?>" width="150" class="d-block mb-4" alt="RAPERIND Motor" />
        <h1>Masuk</h1>
        <p class="text-muted mb-4">Gunakan akun RIMS Anda dan pilih branch tempat bertugas.</p>
        <?php echo CHtml::beginForm(); ?>
            <div class="mb-3">
                <?php echo CHtml::activeLabel($model, 'username', array('label' => 'Username', 'class' => 'form-label')); ?>
                <?php echo CHtml::activeTextField($model, 'username', array('autofocus' => 'autofocus', 'autocomplete' => 'username', 'autocapitalize' => 'none', 'class' => 'form-control')); ?>
                <?php echo CHtml::error($model, 'username', array('class' => 'invalid-feedback d-block')); ?>
            </div>
            <div class="mb-3">
                <?php echo CHtml::activeLabel($model, 'password', array('label' => 'Password', 'class' => 'form-label')); ?>
                <?php echo CHtml::activePasswordField($model, 'password', array('autocomplete' => 'current-password', 'class' => 'form-control')); ?>
                <?php echo CHtml::error($model, 'password', array('class' => 'invalid-feedback d-block')); ?>
            </div>
            <div class="mb-4">
                <?php echo CHtml::activeLabel($model, 'branchId', array('label' => 'Branch', 'class' => 'form-label')); ?>
                <?php echo CHtml::activeDropDownList($model, 'branchId', $branches, array('class' => 'form-select', 'empty' => 'Pilih Branch')); ?>
                <?php echo CHtml::error($model, 'branchId', array('class' => 'invalid-feedback d-block')); ?>
            </div>
            <div class="d-grid">
                <?php echo CHtml::submitButton('Masuk', array('class' => 'btn btn-primary')); ?>
            </div>
        <?php echo CHtml::endForm(); ?>
    </div>
</div>
