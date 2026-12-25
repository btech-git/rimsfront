<?php /* @var $this Controller */ ?>
<?php $this->beginContent('//layouts/main'); ?>
<?php
    $menu = Ui::menu();
    $activeItem = Ui::activeItem($menu, $this->route);
    $branchId = Yii::app()->user->getState('branch_id');
    $branch = empty($branchId) ? null : Branch::model()->findByPk($branchId);
    if ($activeItem !== null) {
        $this->pageTitle = $activeItem['label'] . ' - ' . Yii::app()->name;
    }
?>
    <div class="app-progress" aria-hidden="true"></div>

    <aside class="app-side d-print-none" id="app-side">
        <a href="<?php echo $this->createUrl('/site/index'); ?>" class="app-brand">
            <img src="<?php echo Yii::app()->baseUrl . '/images/rap-logo.png'; ?>" alt="RAPERIND Motor" />
        </a>
        <nav class="app-nav" aria-label="Menu utama">
            <?php foreach ($menu as $group => $items): ?>
                <?php if ($group !== ''): ?>
                    <div class="side-group"><?php echo CHtml::encode($group); ?></div>
                <?php endif; ?>
                <?php foreach ($items as $item): ?>
                    <?php $isActive = $activeItem !== null && $activeItem['url'] === $item['url']; ?>
                    <a href="<?php echo $this->createUrl($item['url']); ?>" class="side-link<?php echo $isActive ? ' active' : ''; ?>"<?php echo $isActive ? ' aria-current="page"' : ''; ?>>
                        <i class="bi-<?php echo $item['icon']; ?>" aria-hidden="true"></i>
                        <?php echo CHtml::encode($item['label']); ?>
                    </a>
                <?php endforeach; ?>
            <?php endforeach; ?>
        </nav>
    </aside>
    <div class="app-shade"></div>

    <div class="app-main">
        <header class="app-top d-print-none">
            <button type="button" class="app-toggle" aria-label="Buka menu" aria-controls="app-side" aria-expanded="false"><i class="bi-list"></i></button>
            <div class="app-where">
                <?php if ($activeItem !== null): ?>
                    <?php echo $activeItem['group'] === '' ? '' : CHtml::encode($activeItem['group']) . ' / '; ?><strong><?php echo CHtml::encode($activeItem['label']); ?></strong>
                <?php endif; ?>
            </div>
            <?php if ($branch !== null): ?>
                <span class="app-branch"><i class="bi-building" aria-hidden="true"></i> <?php echo CHtml::encode($branch->name); ?></span>
            <?php endif; ?>
            <?php if (!Yii::app()->user->isGuest): ?>
                <span class="app-user"><i class="bi-person-circle" aria-hidden="true"></i> <?php echo CHtml::encode(Yii::app()->user->name); ?></span>
                <?php echo CHtml::link('<i class="bi-box-arrow-right"></i> Keluar', array('/site/logout'), array('class' => 'btn btn-outline-secondary btn-sm')); ?>
            <?php endif; ?>
        </header>
        <main class="app-content">
            <?php echo $content; ?>
        </main>
    </div>
    <div class="app-toasts" role="status" aria-live="polite"></div>
<?php $this->endContent(); ?>
