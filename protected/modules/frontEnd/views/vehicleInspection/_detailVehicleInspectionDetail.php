<?php $this->renderPartial('_legend'); ?>

<?php $section = null; ?>
<?php foreach ($vehicleInspection->vehicleInspectionDetails as $i => $vehicleInspectionDetail): ?>
    <?php if ($vehicleInspectionDetail->section_id != $section): ?>
        <?php $section = $vehicleInspectionDetail->section_id; ?>
        <div class="inspection-section"><?php echo CHtml::encode($vehicleInspectionDetail->section->name); ?></div>
    <?php endif; ?>

    <?php $checklistTypeModules = InspectionChecklistTypeModule::model()->findAllByAttributes(array('checklist_type_id' => $vehicleInspectionDetail->checklist_type_id)); ?>
    <div class="inspection-item">
        <?php echo CHtml::activeHiddenField($vehicleInspectionDetail, "[$i]section_id", array('value' => $vehicleInspectionDetail->section_id)); ?>
        <?php echo CHtml::activeHiddenField($vehicleInspectionDetail, "[$i]module_id", array('value' => $vehicleInspectionDetail->module_id)); ?>
        <?php echo CHtml::activeHiddenField($vehicleInspectionDetail, "[$i]checklist_type_id", array('value' => $vehicleInspectionDetail->checklist_type_id)); ?>

        <span class="inspection-name"><?php echo CHtml::encode($vehicleInspectionDetail->module->name); ?></span>
        <span class="inspection-options">
            <?php foreach ($checklistTypeModules as $key => $checklistTypeModule): ?>
                <?php $checklistModule = $checklistTypeModule->checklistModule; ?>
                <?php if ($checklistTypeModule->checklistType->type == "Radio"): ?>
                    <label class="d-inline-flex align-items-center gap-2" title="<?php echo CHtml::encode($checklistModule->name); ?>">
                        <?php echo CHtml::radioButton("VehicleInspectionDetail[$i][checklist_module_id]", $vehicleInspectionDetail->checklist_module_id == $checklistModule->id, array(
                            'id' => 'VehicleInspectionDetail_' . $i . '_checklist_module_id_' . $key,
                            'class' => strtolower($checklistModule->color_indicator),
                            'value' => $checklistModule->id,
                            'aria-label' => $vehicleInspectionDetail->module->name . ': ' . $checklistModule->name,
                        )); ?>
                        <?php echo $checklistTypeModule->checklistType->show_label == 'Yes' ? CHtml::encode($checklistModule->name) : ''; ?>
                    </label>
                <?php else: ?>
                    <?php echo CHtml::activeTextField($vehicleInspectionDetail, "[$i]value", array('class' => 'form-control', 'aria-label' => $vehicleInspectionDetail->module->name)); ?>
                    <?php echo CHtml::activeHiddenField($vehicleInspectionDetail, "[$i]checklist_module_id", array('value' => $checklistModule->id)); ?>
                <?php endif; ?>
            <?php endforeach; ?>
        </span>
        <?php echo CHtml::error($vehicleInspectionDetail, "[$i]checklist_module_id"); ?>
    </div>
<?php endforeach; ?>

<?php if (empty($vehicleInspection->vehicleInspectionDetails)): ?>
    <p class="page-note mb-0">Pilih jenis inspeksi di atas untuk menampilkan daftar pemeriksaan.</p>
<?php endif; ?>
