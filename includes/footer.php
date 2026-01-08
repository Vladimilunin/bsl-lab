<footer class="footer">
    <div class="container">
        <div class="row justify-content-start">
            <div class="col-lg-4 col-sm-6 mr-auto">
                <div class="footer-widget mb-5 mb-lg-0">
                    <h2 class="mb-4"><?= t('footer_company_name') ?></h2>
                    <p class="mb-4 footer-slogan"><?= t('footer_slogan') ?></p>
                </div>
            </div>

            <div class="col-lg-2 col-sm-6">
                <div class="footer-widget mb-5 mb-lg-0">
                    <h4 class="mb-4"><?= t('footer_products_heading') ?></h4>
                    <ul class="footer-links list-unstyled">
                        <li><a href="/reometr<?= !empty($current_lang) ? '?lang='.$current_lang : '' ?>"><?= t('footer_nav_rheometer') ?></a></li>
                        <li><a href="/repairs<?= !empty($current_lang) ? '?lang='.$current_lang : '' ?>"><?= t('footer_nav_spare_parts') ?></a></li>
                        <li><a href="/tools<?= !empty($current_lang) ? '?lang='.$current_lang : '' ?>"><?= t('footer_nav_tools') ?></a></li>
                        <li><a href="/downloads<?= !empty($current_lang) ? '?lang='.$current_lang : '' ?>"><?= t('footer_nav_support') ?></a></li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-3 col-sm-6">
                <div class="footer-widget mb-5 mb-lg-0">
                    <h4 class="mb-4"><?= t('footer_services_heading') ?></h4>
                    <ul class="footer-links list-unstyled">
                        <li><a href="/service<?= !empty($current_lang) ? '?lang='.$current_lang : '' ?>"><?= t('footer_spare_parts_mfg') ?></a></li>
                        <li><a href="/service<?= !empty($current_lang) ? '?lang='.$current_lang : '' ?>"><?= t('footer_service_maintenance') ?></a></li>
                        <li><a href="/service<?= !empty($current_lang) ? '?lang='.$current_lang : '' ?>"><?= t('footer_rheometer_repair') ?></a></li>
                        <li><a href="/service<?= !empty($current_lang) ? '?lang='.$current_lang : '' ?>"><?= t('footer_software_dev') ?></a></li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-3 col-sm-6">
                <div class="footer-widget mb-5 mb-lg-0">
                    <h4 class="mb-4"><?= t('footer_contacts_heading') ?></h4>
                    <ul class="list-unstyled">
                        <li><?= t('footer_address') ?></li>
                        <hr>
                        <small><?= t('footer_sales_dept') ?></small>
                        <li class="text-black font-weight-bold">+7 982 880 1096</li>
                        <small><?= t('footer_tech_support_dept') ?></small>
                        <li class="text-black font-weight-bold">+7 982 880 1822</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="row footer-btm mt-5 pt-4 border-top">
            <div class="col-lg-6 col-sm-6"></div>
            <div class="col-lg-6 col-sm-6">
                <div class="footer-btm-menu text-lg-right"></div>
            </div>
        </div>
    </div>
</footer>

<a class="scroll-to-top js-scroll-trigger" href="#top-header"><i class="ti-angle-up"></i></a>

<!-- Общие JS-скрипты -->
<script src="/plugins/jquery/jquery.min.js"></script>
<script src="/plugins/bootstrap/js/popper.min.js"></script>
<script src="/plugins/bootstrap/js/bootstrap.min.js"></script>
<script src="/plugins/venobox/venobox.min.js"></script>
<script src="/plugins/aos/aos.js"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@11.1.0/swiper-bundle.min.js"></script>
<script src="/js/isotope.min.js"></script>

<!-- Переводы и текущий язык для JS (если понадобятся в theme.js) -->
<script>
    window.siteCurrentLang = <?= json_encode($current_lang) ?>;
</script>
<script src="/js/theme.js"></script>