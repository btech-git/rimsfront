<?php /* @var $this AttendanceController */ ?>
<?php $this->beginContent('//layouts/app'); ?>
<div class="clock-top py-2 mb-3">
    <div class="container d-flex justify-content-between align-items-center" style="max-width: 560px">
        <span class="fw-bold"><i class="bi-fingerprint"></i> Absensi</span>
        <?php if (!Yii::app()->user->isGuest): ?>
            <span class="small">
                <?php if ($this->module->isAdmin()): ?>
                    <?php echo CHtml::link('<i class="bi-arrow-left"></i> Menu', array('/attendance/log/index'), array('class' => 'text-white me-3')); ?>
                <?php endif; ?>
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
