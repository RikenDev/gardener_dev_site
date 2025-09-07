<div class="container-fluid bg-dark text-light footer mt-5 py-5 wow fadeIn" data-wow-delay="0.1s">
        <div class="container py-5">
            <div class="row g-5">
                <div class="col-lg-3 col-md-6">
                    <h4 class="text-white mb-4">Our Office</h4>
                    <?php if( have_rows('footer_contact_detail','options') ): while( have_rows('footer_contact_detail','options') ) : the_row(); ?>
                      <p class="mb-2"><i class="fa <?php echo get_sub_field('contact_icon'); ?> me-3"></i><?php echo get_sub_field('contact_title'); ?></p>
                    <?php  endwhile; endif; ?>

                    <div class="d-flex pt-2">
                    <?php if( have_rows('social_icon_detail','options') ): while( have_rows('social_icon_detail','options') ) : the_row(); ?>
                         <a class="btn btn-square btn-outline-light rounded-circle me-2" href="<?php echo get_sub_field('social_icon_link'); ?>"><i class="fab <?php echo get_sub_field('social_icon'); ?>"></i></a>
                    <?php  endwhile; endif; ?>
                     </div>
                </div>
                <?php if( have_rows('social_field_detail','options') ): while( have_rows('social_field_detail','options') ) : the_row(); ?>
                <div class="col-lg-3 col-md-6">

                    <h4 class="text-white mb-4"><?php echo get_sub_field('field_heading'); ?></h4>
                    <?php if( have_rows('social_subfield','options') ): while( have_rows('social_subfield','options') ) : the_row(); ?>
                    <a class="btn btn-link" href=""><?php echo get_sub_field('subfield_name'); ?></a>
                    <?php  endwhile; endif; ?>
                </div>
                <?php  endwhile; endif; ?>
                <div class="col-lg-3 col-md-6">
                    <h4 class="text-white mb-4"><?php echo get_field('newsletter_heading','options'); ?></h4>
                    <p><?php echo get_field('newsletter_para','options'); ?></p>
                    <?php echo get_field('newsletter','options'); ?>
                </div>
            </div>
        </div>
    </div>
    <!-- Footer End -->


    <!-- Copyright Start -->
    <div class="container-fluid copyright py-4">
        <div class="container">
            <div class="row">
                <?php echo get_field('site_details','options'); ?>
                <div class="col-md-6 text-center text-md-end">
                    <!--/*** This template is free as long as you keep the footer author’s credit link/attribution link/backlink. If you'd like to use the template without the footer author’s credit link/attribution link/backlink, you can purchase the Credit Removal License from "https://htmlcodex.com/credit-removal". Thank you for your support. ***/-->
                    <?php echo get_field('footer_copyright','options'); ?>
                </div>
            </div>
        </div>
    </div>
    <!-- Copyright End -->


    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-primary btn-lg-square rounded-circle back-to-top"><i class="bi bi-arrow-up"></i></a>


    <?php wp_footer(); ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
