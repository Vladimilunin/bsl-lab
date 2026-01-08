<section class="section testimonial bg-grey">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7 col-md-12">
                <div class="section-heading text-center">
                    <span class="section-subtitle"><?= t('reviews_subtitle') ?></span>
                    <h2 class="text-lg mt-4"><?= t('reviews_title') ?></h2>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-12">
                <div class="swiper reviewSwiper">
                    <div class="swiper-wrapper">
                        
                        <div class="swiper-slide"> <!-- ОТЗЫВ 1 -->
                            <div class="test-item">
                                <div class="test-author-thumb d-flex align-items-center">
                                    <div class="img-block mr-4">
                                        <img src="images/clipart/user.svg" alt="<?= t('review_1_author') ?>" class="img-fluid">
                                    </div>
                                    <div class="test-author-info">
                                        <h4 class="mb-0"><?= t('review_1_author') ?></h4>
                                        <p><?= t('review_1_position') ?></p>
                                    </div>
                                </div>
                                <div class="testimonial-item-content">
                                    <p><?= t('review_1_text') ?></p>
                                </div>
                                <i class="ti-quote-right"></i>
                            </div>
                        </div>
                        
                        <div class="swiper-slide"> <!-- ОТЗЫВ 2 -->
                            <div class="test-item">
                                <div class="test-author-thumb d-flex align-items-center">
                                    <div class="img-block mr-4">
                                        <img src="images/clipart/user.svg" alt="<?= t('review_2_author') ?>" class="img-fluid">
                                    </div>
                                    <div class="test-author-info">
                                        <h4 class="mb-0"><?= t('review_2_author') ?></h4>
                                        <p><?= t('review_2_position') ?></p>
                                    </div>
                                </div>
                                <div class="testimonial-item-content">
                                    <p><?= t('review_2_text') ?></p>
                                </div>
                                <i class="ti-quote-right"></i>
                            </div>
                        </div>
                        
                        <div class="swiper-slide"> <!-- ОТЗЫВ 3 -->
                            <div class="test-item">
                                <div class="test-author-thumb d-flex align-items-center">
                                    <div class="img-block mr-4">
                                        <img src="images/clipart/user.svg" alt="<?= t('review_3_author') ?>" class="img-fluid">
                                    </div>
                                    <div class="test-author-info">
                                        <h4 class="mb-0"><?= t('review_3_author') ?></h4>
                                        <p><?= t('review_3_position') ?></p>
                                    </div>
                                </div>
                                <div class="testimonial-item-content">
                                    <p><?= t('review_3_text') ?></p>
                                </div>
                                <i class="ti-quote-right"></i>
                            </div>
                        </div>

                    </div> <!-- конец swiper-wrapper -->
                </div> <!-- конец reviewSwiper -->
            </div>
        </div>
    </div>
</section>