<?php /* @var $this AttendanceController */ ?>
<?php $this->beginContent('//layouts/main'); ?>
<div class="clock-top py-2 mb-3">
    <div class="container d-flex justify-content-between align-items-center" style="max-width: 560px">
        <span class="fw-bold"><i class="bi-fingerprint"></i> Absensi</span>
        <?php if (!Yii::app()->user->isGuest): ?>
            <span class="small">
                <i class="bi-person-circle"></i> <?php echo CHtml::encode(Yii::app()->user->name); ?>
                &nbsp;<?php echo CHtml::link('Keluar', array('/site/logout'), array('class' => 'text-white')); ?>
            </span>
        <?php endif; ?>
    </div>
</div>
<div class="container pb-4" style="max-width: 560px">
    <?php echo $content; ?>
</div>
<?php $this->endContent(); ?>
