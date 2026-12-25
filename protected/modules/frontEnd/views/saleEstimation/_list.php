<div class="<?php echo !$isSubmitted ? '' : 'd-none'; ?>" id="master-list">
    <ol class="steps">
        <li class="is-current" aria-current="step"><span>1</span> Pilih produk dan jasa</li>
        <li><span>2</span> Isi data estimasi</li>
    </ol>
    
    <?php $this->widget('zii.widgets.jui.CJuiTabs', array(
        'tabs' => array(
            'Produk' => array(
                'content' => $this->renderPartial('_listProduct', array(
                    'product' => $product, 
                    'productDataProvider' => $productDataProvider, 
                    'branches' => $branches,
                    'endDate' => $endDate,
                ), true),
            ),
            'Jasa' => array(
                'content' => $this->renderPartial('_listService', array(
                    'service' => $service,
                    'serviceDataProvider' => $serviceDataProvider,
                    'branches' => $branches,
                    'endDate' => $endDate,
                ), true),
            ),
        ),
        // additional javascript options for the tabs plugin
        'options' => array(
            'collapsible' => true,
        ),
        // set id for this widgets
        'id' => 'view_tab',
    )); ?>
    
    <div class="form-actions">
        <span class="page-note me-auto align-self-center" id="chosen-count" aria-live="polite"></span>
        <?php echo CHtml::htmlButton('Lanjut <i class="bi-arrow-right"></i>', array('id' => 'next-button', 'class' => 'btn btn-primary')); ?>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('#next-button').on('click', function() {
            $('#master-list').addClass('d-none');
            $('#transaction-form').removeClass('d-none');
            window.scrollTo(0, 0);
        });
    });
</script>
