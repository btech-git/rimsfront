<?php

class ReportHelper extends CComponent
{
	public static function finalizeDataProvider($dataProvider, $page = array(), $sort = null, $date = array())
	{
		$pageSize = (empty($page['size'])) ? 10 : $page['size'];
		$pageSize = ($pageSize <= 0) ? 1 : $pageSize;
		$dataProvider->pagination->pageSize = $pageSize;

		$currentPage = (empty($page['current'])) ? 0 : $page['current'] - 1;
		$dataProvider->pagination->currentPage = $currentPage;

		if ($sort !== null)
			$dataProvider->criteria->order = $sort->orderBy;

		if (!empty($date['attribute']))
		{
			$startDate = (empty($date['start'])) ? date('Y-m-d') : $date['start'];
			$endDate = (empty($date['end'])) ? date('Y-m-d') : $date['end'];
			$dataProvider->criteria->addBetweenCondition($date['attribute'], $startDate, $endDate);
		}

		return $dataProvider;
	}

	public static function summaryInfo($currentPage, $pageSize, $totalItemCount)
	{
                $pageOffset = $currentPage - 1;
		$start = $pageOffset * $pageSize + 1;
		$end = ($pageOffset + 1) * $pageSize;
                if ($start > $totalItemCount) {
                    $start =  $totalItemCount;
                }
                if ($end > $totalItemCount) {
                    $end =  $totalItemCount;
                }

		$info = ($totalItemCount > 0) ? "Menampilkan {$start}-{$end} dari {$totalItemCount} data" : '';

		return $info;
	}

	public static function summaryText($dataProvider)
	{
		// The current page is only known after the rows are loaded.
		$count = $dataProvider->getItemCount(false);
		$start = $dataProvider->pagination->getCurrentPage(false) * $dataProvider->pagination->pageSize + 1;
		$end = $start + $count - 1;
		$total = $dataProvider->getTotalItemCount(false);

		$text = ($total > 0) ? "Menampilkan {$start}-{$end} dari {$total} data" : '';

		return $text;
	}

	public static function sortText($sort, $labels = array())
	{
		$text = 'Sort by: ';
		foreach ($sort->attributes as $i => $attribute)
		{
			$label = isset($labels[$i]) ? $labels[$i] : null;
			$text .= $sort->link($attribute, $label) . ' ';
		}

		return $text;
	}
}
