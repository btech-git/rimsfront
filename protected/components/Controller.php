<?php
/**
 * Controller is the customized base controller class.
 * All controller classes for this application should extend from this base class.
 */
class Controller extends CController
{
	/**
	 * @var string the default layout for the controller view. Defaults to '//layouts/column1',
	 * meaning using a single column layout. See 'protected/views/layouts/column1.php'.
	 */
	public $layout='//layouts/column1';
	/**
	 * @var array context menu items. This property will be assigned to {@link CMenu::items}.
	 */
	public $menu=array();
	/**
	 * @var array the breadcrumbs of the current page. The value of this property will
	 * be assigned to {@link CBreadcrumbs::links}. Please refer to {@link CBreadcrumbs::links}
	 * for more details on how to specify this property.
	 */
	public $breadcrumbs=array();

	/**
	 * Defaults for the Yii widgets, set here so they don't depend on each server's protected/config/main.php.
	 */
	public function init()
	{
		parent::init();
		Yii::app()->widgetFactory->widgets['CLinkPager'] = array(
			'header' => '',
			'maxButtonCount' => 7,
			'firstPageLabel' => '&laquo;',
			'prevPageLabel' => '&lsaquo; Sebelumnya',
			'nextPageLabel' => 'Berikutnya &rsaquo;',
			'lastPageLabel' => '&raquo;',
		);
		Yii::app()->widgetFactory->widgets['CGridView'] = Yii::app()->widgetFactory->widgets['CListView'] = array(
			'summaryText' => 'Menampilkan {start}-{end} dari {count} data',
			'emptyText' => 'Tidak ada data',
		);
	}
}
