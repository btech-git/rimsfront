<?php

/**
 * The side menu. Only attendance pages are listed for now; the other modules are left out on purpose.
 */
class AttendanceMenu {

    /**
     * @return array menu items for the current user.
     * 'on' lists the pages that highlight the item, as "module/controller/action" with * as wildcard.
     */
    public static function items() {
        // The attendance module is optional: without its entry in protected/config/main.php the menu is empty.
        $attendance = Yii::app()->hasModule('attendance') ? Yii::app()->getModule('attendance') : null;
        if ($attendance === null) {
            return array();
        }

        $items = array();
        if ($attendance->isAdmin()) {
            $items[] = array('label' => 'Log Absensi', 'icon' => 'list-check', 'url' => '/attendance/log/index', 'on' => array('attendance/log/index', 'attendance/log/view'));
            $items[] = array('label' => 'Rekap Harian', 'icon' => 'calendar-check', 'url' => '/attendance/log/summary', 'on' => array('attendance/log/summary'));
            $items[] = array('label' => 'Daftar Wajah', 'icon' => 'person-bounding-box', 'url' => '/attendance/enroll/index', 'on' => array('attendance/enroll/*'));
            $items[] = array('label' => 'Perangkat', 'icon' => 'tablet', 'url' => '/attendance/device/index', 'on' => array('attendance/device/*'));
        }
        $items[] = array('label' => 'Halaman Absen', 'icon' => 'camera', 'url' => '/attendance/clock/index', 'on' => array('attendance/clock/*'));

        return $items;
    }

    /**
     * @param array $items see {@link items}
     * @param string $route route of the current page
     * @return array|null the first menu item that covers the page
     */
    public static function activeItem($items, $route) {
        foreach ($items as $item) {
            foreach ($item['on'] as $pattern) {
                if ($pattern === $route || (substr($pattern, -1) === '*' && strpos($route, substr($pattern, 0, -1)) === 0)) {
                    return $item;
                }
            }
        }

        return null;
    }

}
