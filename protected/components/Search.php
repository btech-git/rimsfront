<?php

class Search extends CComponent
{
	public static function bind($model, $data)
	{
		$model->unsetAttributes();
		$model->attributes = $data;
		return $model;
	}

	/**
	 * Limits a list of transactions (with customer_id and vehicle_id) by customer name and plate number.
	 * Uses subqueries, because the generated search() methods don't prefix their columns and can't be joined.
	 */
	public static function filterByCustomerAndPlate($criteria, $customerName, $plateNumber)
	{
		if ($customerName !== '') {
			$criteria->addCondition('t.customer_id IN (SELECT id FROM ' . Customer::model()->tableName() . ' WHERE name LIKE :filter_customer_name)');
			$criteria->params[':filter_customer_name'] = '%' . $customerName . '%';
		}

		if ($plateNumber !== '') {
			$criteria->addCondition('t.vehicle_id IN (SELECT id FROM ' . Vehicle::model()->tableName() . ' WHERE plate_number LIKE :filter_plate_number)');
			$criteria->params[':filter_plate_number'] = '%' . $plateNumber . '%';
		}
	}
}