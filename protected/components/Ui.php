<?php

/**
 * Small display helpers shared by the views.
 */
class Ui {

    private static $statusTypes = array(
        // finished / fine
        'active' => 'success',
        'approved' => 'success',
        'paid' => 'success',
        'lunas' => 'success',
        'completed' => 'success',
        'finished' => 'success',
        'selesai service' => 'success',
        // in progress
        'processing' => 'info',
        'invoicing' => 'info',
        'mulai service' => 'info',
        'masuk bengkel' => 'info',
        'masuk lokasi' => 'info',
        'on-progress' => 'info',
        // waiting
        'draft' => 'warning',
        'pending' => 'warning',
        'waitlist' => 'warning',
        'partially paid' => 'warning',
        'need revision' => 'warning',
        // stopped
        'rejected' => 'danger',
        'inactive' => 'danger',
        'not active' => 'danger',
    );

    /**
     * Shows a status as a coloured label. A status without a known colour gets a neutral one.
     * @param string $status status text as stored in the database
     * @return string HTML, already encoded
     */
    public static function status($status) {
        $text = trim((string) $status);
        if ($text === '') {
            return '';
        }

        $key = strtolower($text);
        $type = isset(self::$statusTypes[$key]) ? self::$statusTypes[$key] : null;
        if ($type === null && strpos($key, 'cancel') !== false) {
            $type = 'danger';
        }

        return CHtml::tag('span', array('class' => 'status' . ($type === null ? '' : ' status-' . $type)), CHtml::encode($text));
    }

    /**
     * @return array the sidebar: group title => list of menu items.
     * 'on' lists the pages that highlight the item, as "module/controller/action" with * as wildcard.
     */
    public static function menu() {
        $menu = array(
            '' => array(
                array('label' => 'Dashboard', 'icon' => 'speedometer2', 'url' => '/site/index', 'on' => array('site/index')),
                array('label' => 'Status Kendaraan', 'icon' => 'car-front', 'url' => '/frontEnd/vehicleStatus/index', 'on' => array('frontEnd/vehicleStatus/*')),
            ),
            'Estimasi' => array(
                array('label' => 'Buat Estimasi', 'icon' => 'file-earmark-plus', 'url' => '/frontEnd/saleEstimation/create', 'on' => array('frontEnd/saleEstimation/create', 'frontEnd/saleEstimation/createWithVehicle')),
                array('label' => 'Daftar Estimasi', 'icon' => 'file-earmark-text', 'url' => '/frontEnd/saleEstimation/admin', 'on' => array('frontEnd/saleEstimation/*')),
                array('label' => 'Permintaan Harga', 'icon' => 'tag', 'url' => '/frontEnd/productPricingRequest/admin', 'on' => array('frontEnd/productPricingRequest/*')),
            ),
            'Bengkel' => array(
                array('label' => 'Registrasi GR/BR', 'icon' => 'clipboard-check', 'url' => '/frontEnd/registrationTransaction/admin', 'on' => array('frontEnd/registrationTransaction/*')),
                array('label' => 'Inspeksi Kendaraan', 'icon' => 'search', 'url' => '/frontEnd/vehicleInspection/admin', 'on' => array('frontEnd/vehicleInspection/*')),
            ),
            'Pembayaran' => array(
                array('label' => 'Invoice', 'icon' => 'receipt', 'url' => '/frontEnd/invoice/registrationList', 'on' => array('frontEnd/invoice/*')),
                array('label' => 'Kasir', 'icon' => 'cash-coin', 'url' => '/frontEnd/cashier/invoiceList', 'on' => array('frontEnd/cashier/*')),
            ),
            'Follow Up' => array(
                array('label' => 'Follow Up Customer', 'icon' => 'telephone', 'url' => '/frontEnd/followUp/adminSales', 'on' => array('frontEnd/followUp/adminSales', 'frontEnd/followUp/updateFeedback')),
                array('label' => 'Follow Up Service', 'icon' => 'tools', 'url' => '/frontEnd/followUp/adminService', 'on' => array('frontEnd/followUp/adminService')),
            ),
            'Data Master' => array(
                array('label' => 'Kendaraan', 'icon' => 'truck', 'url' => '/master/vehicle/admin', 'on' => array('master/vehicle/*')),
                array('label' => 'Customer', 'icon' => 'people', 'url' => '/master/customer/admin', 'on' => array('master/customer/*')),
            ),
        );

        // The attendance module is optional: without its entry in protected/config/main.php the links stay hidden.
        $attendance = Yii::app()->hasModule('attendance') ? Yii::app()->getModule('attendance') : null;
        if ($attendance !== null) {
            $menu['Absensi'] = array(
                array('label' => 'Absen', 'icon' => 'camera', 'url' => '/attendance/clock/index', 'on' => array('attendance/clock/*')),
            );
            if ($attendance->isAdmin()) {
                $menu['Absensi'][] = array('label' => 'Laporan Absensi', 'icon' => 'calendar-check', 'url' => '/attendance/log/index', 'on' => array('attendance/log/*', 'attendance/enroll/*', 'attendance/device/*'));
            }
        }

        return $menu;
    }

    /**
     * @param array $menu see {@link menu}
     * @param string $route route of the current page
     * @return array|null the first menu item that covers the page, with its 'group'
     */
    public static function activeItem($menu, $route) {
        foreach ($menu as $group => $items) {
            foreach ($items as $item) {
                foreach ($item['on'] as $pattern) {
                    if ($pattern === $route || (substr($pattern, -1) === '*' && strpos($route, substr($pattern, 0, -1)) === 0)) {
                        $item['group'] = $group;
                        return $item;
                    }
                }
            }
        }

        return null;
    }

}
