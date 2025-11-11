<?php

class RegistrationTransactionComponent extends CComponent {

    public $header;
    public $serviceDetails;
    public $productDetails;

    public function __construct($header, array $serviceDetails, array $productDetails) {
        $this->header = $header;
        $this->serviceDetails = $serviceDetails;
        $this->productDetails = $productDetails;
    }

    public function generateCodeNumber($currentMonth, $currentYear, $branchId) {
        $arr = array(1 => 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII');
        $cnYearCondition = "substring_index(substring_index(substring_index(transaction_number, '/', 2), '/', -1), '.', 1)";
        $cnMonthCondition = "substring_index(substring_index(substring_index(transaction_number, '/', 2), '/', -1), '.', -1)";
        $registrationTransaction = RegistrationTransaction::model()->find(array(
            'order' => ' id DESC',
            'condition' => "$cnYearCondition = :cn_year AND $cnMonthCondition = :cn_month AND branch_id = :branch_id",
            'params' => array(':cn_year' => $currentYear, ':cn_month' => $arr[$currentMonth], ':branch_id' => $branchId),
        ));

        if ($registrationTransaction == null) {
            $branchCode = Branch::model()->findByPk($branchId)->code;
        } else {
            $branchCode = $registrationTransaction->branch->code;
            $this->header->transaction_number = $registrationTransaction->transaction_number;
        }

        $this->header->setCodeNumberByNext('transaction_number', $branchCode, RegistrationTransaction::CONSTANT, $currentMonth, $currentYear);
    }

    public function addDetails($estimationId) {

        $saleEstimationHeader = SaleEstimationHeader::model()->findByPk($estimationId);

        if (!empty($saleEstimationHeader)) {
            foreach ($saleEstimationHeader->saleEstimationProductDetails as $productDetail) {
                $detailProduct = new RegistrationProduct();
                $detailProduct->product_id = $productDetail->product_id;
                $detailProduct->quantity = $productDetail->quantity;
                $detailProduct->discount = $productDetail->discount_value;
                $detailProduct->discount_type = $productDetail->discount_type;
                $detailProduct->sale_price = $productDetail->sale_price;
                $detailProduct->total_price = $productDetail->total_price;
                $detailProduct->sale_estimation_product_detail_id = $productDetail->id;
                $this->productDetails[] = $detailProduct;
            }
            foreach ($saleEstimationHeader->saleEstimationServiceDetails as $serviceDetail) {
                $detailService = new RegistrationService();
                $detailService->service_id = $serviceDetail->service_id;
                $detailService->price = $serviceDetail->price;
                $detailService->discount_price = $serviceDetail->discount_value;
                $detailService->discount_type = $serviceDetail->discount_type;
                $detailService->total_price = $serviceDetail->total_price;
                $detailService->service_type_id = $serviceDetail->service_type_id;
                $detailService->sale_estimation_service_detail_id = $serviceDetail->id;
                $this->serviceDetails[] = $detailService;
            }
            $this->header->total_product = $saleEstimationHeader->total_quantity_product; 
            $this->header->subtotal_product = $saleEstimationHeader->sub_total_product; 
            $this->header->subtotal_service = $saleEstimationHeader->sub_total_service; 
            $this->header->subtotal = $saleEstimationHeader->sub_total; 
            $this->header->tax_percentage = $saleEstimationHeader->tax_product_percentage; 
            $this->header->ppn_price = $saleEstimationHeader->tax_product_amount; 
            $this->header->grand_total = $saleEstimationHeader->grand_total; 
        }
    }

    public function removeServiceDetailAt($index) {
        array_splice($this->serviceDetails, $index, 1);
    }

    public function removeProductDetailAt($index) {
        array_splice($this->productDetails, $index, 1);
    }

    public function validate() {

        $valid = $this->header->validate(array('car_mileage', 'problem', 'insurance_company_id'));
        if ($this->header->isNewRecord) {
            $valid = $valid && $this->validateExistingCustomer();
        }

        if (count($this->productDetails) > 0) {
            foreach ($this->productDetails as $productDetail) {
                $fields = array('quantity');
                $valid = $productDetail->validate($fields) && $valid;
            }
        } else {
            $valid = true;
        }
        
        if (count($this->serviceDetails) > 0) {
            foreach ($this->productDetails as $productDetail) {
                $fields = array('price');
                $valid = $productDetail->validate($fields) && $valid;
            }
        } else {
            $valid = true;
        }

        return $valid;
    }

    public function validateExistingCustomer() {
        $valid = true;

        $registrationTransaction = RegistrationTransaction::model()->findByAttributes(array(
            'transaction_date' => $this->header->transaction_date, 
            'vehicle_id' => $this->header->vehicle_id
        ));

        if (!empty($registrationTransaction)) {
            $valid = false;
            $this->header->addError('error', 'Kendaraan customer sudah ada di database hari ini.');
        }

        return $valid;
    }

    public function save($dbConnection) {
        $dbTransaction = $dbConnection->beginTransaction();
        try {
            $valid = $this->validate() && IdempotentManager::build()->save() && $this->flush();
            if ($valid) {
                $dbTransaction->commit();
            } else {
                $dbTransaction->rollback();
            }
        } catch (Exception $e) {
            $dbTransaction->rollback();
            $valid = false;
            $this->header->addError('error', $e->getMessage());
        }

        return $valid;
    }

    public function flush() {
        $isNewRecord = $this->header->isNewRecord;
        $vehicle = Vehicle::model()->findByPk($this->header->vehicle_id);
        
        if ($isNewRecord) {
            $registrationTransaction = RegistrationTransaction::model()->findByAttributes(array('customer_id' => $this->header->customer_id));
            $this->header->is_new_customer = $registrationTransaction === null ? 1 : 0;
            $this->header->status = 'Registration';
            $this->header->vehicle_status = 'Masuk Lokasi';
            $this->header->repair_type = 'GR';
            $this->header->service_status = 'Pending';
            $this->header->product_status = 'Draft';
            $this->header->priority_level = 2;
            
            $vehicle->status_location = 'Masuk Lokasi';
            $vehicle->entry_datetime = date('Y-m-d H:i:s');
            $vehicle->entry_user_id = Yii::app()->user->id;
            $vehicle->update(array('status_location', 'entry_datetime', 'entry_user_id')); 

            $vehiclePositionTimer = new VehiclePositionTimer();
            $vehiclePositionTimer->vehicle_id = $this->header->vehicle_id;
            $vehiclePositionTimer->entry_date = date('Y-m-d');
            $vehiclePositionTimer->entry_time = date('H:i:s');
            $vehiclePositionTimer->process_date = null;
            $vehiclePositionTimer->process_time = null;
            $vehiclePositionTimer->exit_date = null;
            $vehiclePositionTimer->exit_time = null;
            $vehiclePositionTimer->save();
        } else {
            $this->header->status = 'Update Registration';
        }

        $this->header->total_quickservice = $this->totalQuickServiceQuantity;
        $this->header->total_quickservice_price = $this->subTotalQuickService;
        $this->header->total_service = $this->totalQuantityService;
        $this->header->subtotal_service = $this->subTotalService;
        $this->header->discount_service = $this->totalDiscountService;
        $this->header->total_service_price = $this->grandTotalService;
        $this->header->total_product = $this->totalQuantityProduct;
        $this->header->subtotal_product = $this->subTotalProduct;
        $this->header->discount_product = $this->totalDiscountProduct;
        $this->header->total_product_price = $this->grandTotalProduct;
        $this->header->grand_total = $this->grandTotalTransaction;
        $this->header->subtotal = $this->subTotalTransaction;
        $this->header->ppn_price = $this->taxItemAmount;
        $this->header->total_quantity_package = $this->totalQuantityPackage;
        $this->header->total_price_package = $this->totalPricePackage;
        $valid = $this->header->save(false);
        
        //save Service
        $criteria = new CDbCriteria;
        $criteria->condition = "registration_transaction_id =" . $this->header->id . " AND is_body_repair = 0";
        $services = RegistrationService::model()->findAll($criteria);
        $service_id = array();
        
        foreach ($services as $service) {
            $service_id[] = $service->id;
        }
        
        $new_service = array();

        //save request detail
        if (count($this->serviceDetails) > 0) {
            $serviceTypeIds = array();
            foreach ($this->serviceDetails as $serviceDetail) {
                if (!in_array($serviceDetail->service->service_type_id, $serviceTypeIds)) {
                    $registrationServiceManagement = new RegistrationServiceManagement();
                    $registrationServiceManagement->registration_transaction_id = $this->header->id;
                    $registrationServiceManagement->service_type_id = $serviceDetail->service->service_type_id;
                    $registrationServiceManagement->status = 'Waitlist';
                    $registrationServiceManagement->start = NULL;
                    $registrationServiceManagement->end = NULL;
                    $registrationServiceManagement->pause = NULL;
                    $registrationServiceManagement->resume = NULL;
                    $registrationServiceManagement->note = NULL;
                    $registrationServiceManagement->start_mechanic_id = NULL;
                    $registrationServiceManagement->finish_mechanic_id = NULL;
                    $registrationServiceManagement->pause_mechanic_id = NULL;
                    $registrationServiceManagement->resume_mechanic_id = NULL;
                    $registrationServiceManagement->assign_mechanic_id = NULL;
                    $registrationServiceManagement->supervisor_id = NULL;
                    $valid = $registrationServiceManagement->save(FALSE) && $valid;
                }
                $serviceTypeIds[] = $serviceDetail->service->service_type_id;
                
                $serviceDetail->registration_transaction_id = $this->header->id;
                $serviceDetail->service_type_id = $serviceDetail->service->service_type_id;
                $serviceDetail->total_price = $serviceDetail->totalAmount;
                $serviceDetail->start = NULL;
                $serviceDetail->end = NULL;
                $serviceDetail->pause = NULL;
                $serviceDetail->resume = NULL;
                $valid = $serviceDetail->save(false) && $valid;

                $new_service[] = $serviceDetail->id;

                $registrationRealizationService = RegistrationRealizationProcess::model()->findByAttributes(array(
                    'registration_transaction_id' => $this->header->id, 
                    'service_id' => $serviceDetail->service_id
                ));

                if (empty($registrationRealizationService)) {
                    $registrationRealizationService = new RegistrationRealizationProcess();
                    $registrationRealizationService->registration_transaction_id = $this->header->id;
                    $registrationRealizationService->name = $serviceDetail->service->name;
                    $registrationRealizationService->service_id = $serviceDetail->service_id;
                    $registrationRealizationService->registration_service_id = $serviceDetail->id;
                    $registrationRealizationService->detail = 'Pending';
                    $registrationRealizationService->save();
                }
            }
        }

        //delete 
        $delete_service_array = array_diff($service_id, $new_service);
        if ($delete_service_array != NULL) {
            
            $criteriaRealization = new CDbCriteria;
            $criteriaRealization->addInCondition('registration_service_id', $delete_service_array);
            RegistrationRealizationProcess::model()->deleteAll($criteriaRealization);
            
            $criteria = new CDbCriteria;
            $criteria->addInCondition('id', $delete_service_array);
            RegistrationService::model()->deleteAll($criteria);
        }

        //save Product
        $products = RegistrationProduct::model()->findAllByAttributes(array('registration_transaction_id' => $this->header->id));
        $product_id = array();
        
        foreach ($products as $product) {
            $product_id[] = $product->id;
        }
        $new_product = array();

        //save request detail
        if (count($this->productDetails) > 0) {
            foreach ($this->productDetails as $productDetail) {
                $productDetail->registration_transaction_id = $this->header->id;
                $productDetail->total_price = $productDetail->totalAmountProduct;
                $productDetail->quantity_movement_left = $productDetail->quantity - $productDetail->quantity_movement;
                $productDetail->hpp = $productDetail->product->hpp;

                $valid = $productDetail->save(false) && $valid;
                $new_product[] = $productDetail->id;
            }
        }

        //delete 
        $delete_product_array = array_diff($product_id, $new_product);
        if ($delete_product_array != NULL) {
            $criteria = new CDbCriteria;
            $criteria->addInCondition('id', $delete_product_array);
            RegistrationProduct::model()->deleteAll($criteria);
        }

        if ($isNewRecord && $valid) {
            $registrationRealization = new RegistrationRealizationProcess();
            $registrationRealization->registration_transaction_id = $this->header->id;
            $registrationRealization->name = 'Vehicle Inspection';
            $registrationRealization->detail = 'No';
            $registrationRealization->save();
        }

        $this->saveTransactionLog();
        
        return $valid;
    }

    public function saveTransactionLog() {
        $transactionLog = new TransactionLog();
        $transactionLog->transaction_number = $this->header->transaction_number;
        $transactionLog->transaction_date = $this->header->transaction_date;
        $transactionLog->log_date = date('Y-m-d');
        $transactionLog->log_time = date('H:i:s');
        $transactionLog->table_name = $this->header->tableName();
        $transactionLog->table_id = $this->header->id;
        $transactionLog->user_id = Yii::app()->user->id;
        $transactionLog->username = Yii::app()->user->username;
        $transactionLog->controller_class = Yii::app()->controller->module->id  . '/' . Yii::app()->controller->id;
        $transactionLog->action_name = Yii::app()->controller->action->id;
        $transactionLog->action_type = $this->actionType;
        
        $newData = $this->header->attributes;
        
        $newData['registrationProducts'] = array();
        foreach($this->productDetails as $detail) {
            $newData['registrationProducts'][] = $detail->attributes;
        }
        
        $newData['registrationServices'] = array();
        foreach($this->serviceDetails as $detail) {
            $newData['registrationServices'][] = $detail->attributes;
        }
        
        $transactionLog->new_data = json_encode($newData);

        $transactionLog->save();
    }

    public function getTotalQuantityService() {
        $quantity = 0;

        foreach ($this->serviceDetails as $detail) {
            $quantity = $quantity + 1;
        }

        return $quantity;
    }

    public function getSubTotalService() {
        $total = 0.00;

        foreach ($this->serviceDetails as $detail) {
            $total += $detail->totalAmount;
        }

        return $total;
    }

    public function getTotalDiscountService() {
        $total = 0.00;

        foreach ($this->serviceDetails as $detail) {
            $total += $detail->discountAmount;
        }

        return $total;
    }

    public function getGrandTotalService() {
        return $this->subTotalService; // - $this->totalDiscountService;
    }

    public function getTotalQuantityProduct() {
        $quantity = 0;

        foreach ($this->productDetails as $detail) {
            $quantity += $detail->quantity;
        }

        return $quantity;
    }

    public function getSubTotalProduct() {
        $total = 0.00;

        foreach ($this->productDetails as $detail) {
            $total += $detail->totalAmountProduct;
        }
        
        switch($this->header->ppn) {
            case 3: return $total / (1 + $this->header->tax_percentage / 100);
            default: return $total;
        }

        return $total;
    }

    public function getTotalDiscountProduct() {
        $total = 0.00;

        foreach ($this->productDetails as $detail) {
            $total += $detail->discountAmount;
        }

        return $total;
    }

    public function getGrandTotalProduct() {
        return $this->subTotalProduct; // - $this->totalDiscountProduct;
    }

    public function getTotalQuantityPackage() {
        $total = 0.00;

        foreach ($this->packageDetails as $detail) {
            $total += $detail->quantity;
        }
        
        return $total;
    }

    public function getTotalPricePackage() {
        $total = 0.00;

        foreach ($this->packageDetails as $detail) {
            $total += $detail->totalPrice;
        }
        
        return $total;
    }

    public function getSubTotalTransaction() {
        return $this->totalPricePackage + $this->grandTotalService + $this->grandTotalProduct;
    }

    public function getTaxItemAmount() {
        return ((int)$this->header->ppn == 2) ? 0 : $this->subTotalTransaction * $this->header->tax_percentage / 100;
    }

    public function getGrandTotalTransaction() {
        return $this->subTotalTransaction + $this->taxItemAmount;
    }
}