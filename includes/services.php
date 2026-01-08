<div class="row">
    <div class="col-lg-4 col-md-6">
        <div class="pricing-box p-5">
            <div class="icon">
                <i class="ti-layers text-lg text-color"></i>
            </div>
            <h4 class="mt-2"><?= t('services_box1_title') ?></h4>
            <hr>
            <ul class="price-features list-unstyled">
                <li><i class="ti-check mr-2"></i><?= t('services_box1_li1') ?></li>
                <li><i class="ti-check mr-2"></i><?= t('services_box1_li2') ?></li>
                <li><i class="ti-check mr-2"></i><?= t('services_box1_li3') ?></li>
                <li><i class="ti-check mr-2"></i><?= t('services_box1_li4') ?></li>
            </ul>
            <a href="/service<?= !empty($current_lang) ? '?lang='.$current_lang : '' ?>" class="btn btn-main btn-round-full"><?= t('services_box_btn_order') ?></a>
        </div>
    </div>

    <div class="col-lg-4 col-md-6">
        <div class="pricing-box p-5">
            <div class="featured"><?= t('services_box2_tag') // "Полезное" / "Useful" ?></div>
            <div class="icon">
                <i class="ti-settings text-lg text-color"></i>
            </div>
            <h4 class="mt-2"><?= t('services_box2_title') ?></h4>
            <hr>
            <ul class="price-features list-unstyled">
                <li><i class="ti-check mr-2"></i><?= t('services_box2_li1') ?></li>
                <li><i class="ti-check mr-2"></i><?= t('services_box2_li2') ?></li>
                <li><i class="ti-check mr-2"></i><?= t('services_box2_li3') ?></li>
                <li><i class="ti-check mr-2"></i><?= t('services_box2_li4') ?></li>
            </ul>
            <a href="/service<?= !empty($current_lang) ? '?lang='.$current_lang : '' ?>" class="btn btn-main-2"><?= t('services_box_btn_order') ?></a>
        </div>
    </div>

    <div class="col-lg-4 col-md-6">
        <div class="pricing-box p-5">
            <div class="icon">
                <i class="ti-panel text-lg text-color"></i>
            </div>
            <h4 class="mt-2"><?= t('services_box3_title') ?></h4>
            <hr>
            <ul class="price-features list-unstyled">
                <li><i class="ti-check mr-2"></i><?= t('services_box3_li1') ?></li>
                <li><i class="ti-check mr-2"></i><?= t('services_box3_li2') ?></li>
                <li><i class="ti-check mr-2"></i><?= t('services_box3_li3') ?></li>
                <li><i class="ti-check mr-2"></i><?= t('services_box3_li4') ?></li>
            </ul>
            <a href="/service<?= !empty($current_lang) ? '?lang='.$current_lang : '' ?>" class="btn btn-main"><?= t('services_box_btn_order') ?></a>
        </div>
    </div>
</div>