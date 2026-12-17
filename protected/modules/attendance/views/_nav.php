<?php /* @var $this AttendanceController */ ?>
<?php $route = $this->id . '/' . $this->action->id; ?>
<ul class="nav nav-tabs mb-3">
    <li class="nav-item">
        <?php echo CHtml::link('Log Absensi', array('/attendance/log/index'), array('class' => 'nav-link' . ($route === 'log/index' || $route === 'log/view' ? ' active' : ''))); ?>
    </li>
    <li class="nav-item">
        <?php echo CHtml::link('Rekap Harian', array('/attendance/log/summary'), array('class' => 'nav-link' . ($route === 'log/summary' ? ' active' : ''))); ?>
    </li>
    <li class="nav-item">
        <?php echo CHtml::link('Daftar Wajah', array('/attendance/enroll/index'), array('class' => 'nav-link' . ($this->id === 'enroll' ? ' active' : ''))); ?>
    </li>
    <li class="nav-item">
        <?php echo CHtml::link('Perangkat', array('/attendance/device/index'), array('class' => 'nav-link' . ($this->id === 'device' ? ' active' : ''))); ?>
    </li>
    <li class="nav-item ms-auto">
        <?php echo CHtml::link('<i class="bi-camera"></i> Halaman Absen', array('/attendance/clock/index'), array('class' => 'nav-link')); ?>
    </li>
</ul>
<?php foreach (Yii::app()->user->getFlashes() as $key => $message): ?>
    <div class="alert alert-<?php echo $key === 'success' ? 'success' : 'warning'; ?>"><?php echo CHtml::encode($message); ?></div>
<?php endforeach; ?>
