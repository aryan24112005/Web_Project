<footer id="footer" class="footer position-relative light-background">

    <div class="container footer-top">

        <div class="row gy-4">

            <div class="col-lg-4 col-md-6 footer-about">

                <a href="<?= base_url(); ?>" class="logo d-flex align-items-center">

                    <span class="sitename">

                        <?= website_name(); ?>

                    </span>

                </a>

                <div class="footer-contact pt-3">

                    <p><?= nl2br(esc(website_address())); ?></p>

                    <p class="mt-3">

                        <strong>Phone :</strong>

                        <span><?= website_phone(); ?></span>

                    </p>

                    <p>

                        <strong>Email :</strong>

                        <span><?= website_email(); ?></span>

                    </p>

                </div>

                <div class="social-links d-flex mt-4">

                    <?php if (!empty(website_setting('facebook'))) : ?>
                        <a href="<?= website_setting('facebook'); ?>" target="_blank">
                            <i class="bi bi-facebook"></i>
                        </a>
                    <?php endif; ?>

                    <?php if (!empty(website_setting('instagram'))) : ?>
                        <a href="<?= website_setting('instagram'); ?>" target="_blank">
                            <i class="bi bi-instagram"></i>
                        </a>
                    <?php endif; ?>

                    <?php if (!empty(website_setting('twitter'))) : ?>
                        <a href="<?= website_setting('twitter'); ?>" target="_blank">
                            <i class="bi bi-twitter-x"></i>
                        </a>
                    <?php endif; ?>

                    <?php if (!empty(website_setting('linkedin'))) : ?>
                        <a href="<?= website_setting('linkedin'); ?>" target="_blank">
                            <i class="bi bi-linkedin"></i>
                        </a>
                    <?php endif; ?>

                    <?php if (!empty(website_setting('youtube'))) : ?>
                        <a href="<?= website_setting('youtube'); ?>" target="_blank">
                            <i class="bi bi-youtube"></i>
                        </a>
                    <?php endif; ?>

                </div>

            </div>

            <div class="col-lg-2 col-md-3 footer-links">

                <h4>Quick Links</h4>

                <ul>

                    <li><a href="<?= base_url('home') ?>">Home</a></li>

                    <li><a href="<?= base_url('about') ?>">About</a></li>

                    <li><a href="<?= base_url('course') ?>">Courses</a></li>

                    <li><a href="<?= base_url('event') ?>">Events</a></li>

                    <li><a href="<?= base_url('contact') ?>">Contact</a></li>

                </ul>

            </div>

            <div class="col-lg-6">

                <h4>About School</h4>

                <p>

                    <?= esc(website_setting('footer_text')); ?>

                </p>

            </div>

        </div>

    </div>

    <div class="container copyright text-center mt-4">

        <p>

            <?= website_setting('copyright_text'); ?>

        </p>

    </div>

</footer>