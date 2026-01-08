<section class="section cta-2">
    <div class="container">
        <div class="row justify-content-end">
            <div class="col-lg-6">
                <div class="cta-content">
                    <h2 class="text-lg mb-3"><?= t('feedback_title') ?></h2>
                    <p><?= t('feedback_text') ?></p>
                    <a href="/contact<?= !empty($current_lang) ? '?lang='.$current_lang : '' ?>" class="btn btn-white"><?= t('feedback_button') ?><i class="ti-angle-double-right ml-2"></i></a>
                </div>
            </div>
        </div>
    </div>
</section>