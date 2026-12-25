<?php /* @var $this AttendanceController */ ?>
<?php foreach (Yii::app()->user->getFlashes() as $key => $message): ?>
    <div class="alert alert-<?php echo $key === 'success' ? 'success' : 'warning'; ?>"><?php echo CHtml::encode($message); ?></div>
<?php endforeach; ?>
