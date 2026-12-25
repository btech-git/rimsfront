<?php /* @var $this Controller */ ?>
<?php $this->beginContent('//layouts/main'); ?>
    <div class="container-fluid">
        <div class="row flex-nowrap">
            <div class="col-auto col-md-3 col-xl-2 px-sm-2 px-0 bg-secondary">
                <div class="d-flex flex-column align-items-center align-items-sm-start px-3 pt-2 text-white min-vh-100">
                    <a href="<?php echo Yii::app()->createUrl('site/index'); ?>" class="d-flex align-items-center pb-3 mb-md-0 me-md-auto text-white text-decoration-none">
                        <span class="fs-5 d-none d-sm-inline">
                            <img src="<?php echo Yii::app()->baseUrl . '/images/rap-logo.png' ?>" width="150px" />
                        </span>
                    </a>
                    <?php $activeClass = 'bg-light border border-3 border-primary rounded'; ?>
                    <?php $activeTextClass = 'text-dark'; ?>
                    <?php $inactiveTextClass = 'text-light'; ?>
                    <div class="mb-sm-auto mb-0 overflow-auto" style="max-height: 512px">
                        <ul class="nav nav-pills flex-column align-items-center align-items-sm-start" id="menu">
                            <?php // Only attendance is listed for now, see AttendanceMenu. ?>
                            <?php $menuItems = Yii::app()->hasModule('attendance') && Yii::app()->getModule('attendance') !== null ? AttendanceMenu::items() : array(); ?>
                            <?php foreach ($menuItems as $item): ?>
                                <li class="w-100">
                                    <a href="<?php echo $this->createUrl($item['url']); ?>" class="nav-link px-0 align-middle">
                                        <span class="ps-1 <?php echo $inactiveTextClass; ?>"><?php echo CHtml::encode($item['label']); ?></span>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <div class="dropdown pb-4">
                        <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" id="dropdownUser1" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi-person-circle" style="font-size: 2rem"></i>
                            &nbsp;
                            <span class="d-none d-sm-inline mx-1"><?php echo Yii::app()->user->name; ?></span>
                            <?php echo CHtml::link('Logout', array('/site/logout'), array('class' => 'dropdown-item')); ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-dark text-small shadow">
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <?php //if (!Yii::app()->user->isGuest): ?>
                                    <?php echo CHtml::link('Logout', array('/site/logout'), array('class' => 'dropdown-item')); ?>
                                <?php //endif; ?> 
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-auto col-md-9 col-xl-10 py-3">
                <div class="container-fluid" style="font-size: 12px">
                    <?php echo $content; ?>
                </div>
            </div>
        </div>
    </div>
<?php $this->endContent(); ?>