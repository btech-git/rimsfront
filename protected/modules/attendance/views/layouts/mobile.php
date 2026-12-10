<?php /* @var $this AttendanceController */ ?>
<?php $this->beginContent('//layouts/main'); ?>
<div class="bg-secondary text-white py-2 mb-3">
    <div class="container d-flex justify-content-between align-items-center" style="max-width: 560px">
        <a href="<?php echo Yii::app()->createUrl('site/index'); ?>" class="text-white text-decoration-none fw-bold">
            <i class="bi-fingerprint"></i> Absensi
        </a>
        <span class="small">
            <i class="bi-person-circle"></i> <?php echo CHtml::encode(Yii::app()->user->name); ?>
            &nbsp;<?php echo CHtml::link('Logout', array('/site/logout'), array('class' => 'text-white')); ?>
        </span>
    </div>
</div>
<div class="container pb-4" style="max-width: 560px">
    <?php echo $content; ?>
</div>
<?php $this->endContent(); ?>
