<?php
/**
* Template Name:About
*/
get_header(); ?>

    <!-- Page Header Start -->
    <div class="container-fluid page-header py-5 mb-5 wow fadeIn" data-wow-delay="0.1s">
        <div class="container text-center py-5">
            <h1 class="display-3 text-white mb-4 animated slideInDown">About Us</h1>
            <nav aria-label="breadcrumb animated slideInDown">
                <ol class="breadcrumb justify-content-center mb-0">
                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                    <li class="breadcrumb-item"><a href="#">Pages</a></li>
                    <li class="breadcrumb-item active" aria-current="page">About</li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- Page Header End -->


    <!-- About Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="row g-5 align-items-end">
                <div class="col-lg-3 col-md-5 wow fadeInUp" data-wow-delay="0.1s">
                    <img class="img-fluid rounded" data-wow-delay="0.1s" src="<?php echo get_field('award_section_image'); ?>">
                </div>
                <div class="col-lg-6 col-md-7 wow fadeInUp" data-wow-delay="0.3s">
                    <h1 class="display-1 text-primary mb-0"><?php echo get_field('display_heading'); ?></h1>
                    <p class="text-primary mb-4"><?php echo get_field('display_primary_text'); ?></p>
                    <h1 class="display-5 mb-4"><?php echo get_field('display_5_heading'); ?></h1>
                    <p class="mb-4"><?php echo get_field('display_para'); ?></p>
                    <a class="btn btn-primary py-3 px-4" href=""><?php echo get_field('btn_text'); ?></a>
                </div>
                <div class="col-lg-3 col-md-12 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="row g-5">
                    <?php if( have_rows('border_detail') ): while( have_rows('border_detail') ) : the_row(); ?>

                        <div class="col-12 col-sm-6 col-lg-12">
                            <div class="border-start ps-4">
                                <i class="fa <?php echo get_sub_field('border_icon'); ?> fa-3x text-primary mb-3"></i>
                                <h4 class="mb-3"><?php echo get_sub_field('border_heading'); ?></h4>
                                <span><?php echo get_sub_field('border_text'); ?></span>
                            </div>
                        </div>
                    <?php endwhile; endif; ?>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- About End -->


    <!-- Facts Start -->
    <div class="container-fluid facts my-5 py-5" data-parallax="scroll" data-image-src="img/carousel-1.jpg">
        <div class="container py-5">
            <div class="row g-5">
            <?php if( have_rows('happy_client_section') ): while( have_rows('happy_client_section') ) : the_row(); ?>

                <div class="col-sm-6 col-lg-3 text-center wow fadeIn" data-wow-delay="<?php echo get_sub_field('data_wow_delay'); ?>">
                    <h1 class="display-4 text-white" data-toggle="counter-up"><?php echo get_sub_field('counter_up'); ?></h1>
                    <span class="fs-5 fw-semi-bold text-light"><?php echo get_sub_field('heading'); ?></span>
                </div>
            <?php endwhile; endif; ?>  

            </div>
        </div>
    </div>
    <!-- Facts End -->


    <!-- Team Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="text-center mx-auto wow fadeInUp" data-wow-delay="0.1s" style="max-width: 500px;">
                <p class="fs-5 fw-bold text-primary"><?php echo get_sub_field('our_team_section_heading'); ?></p>
                <h1 class="display-5 mb-5"><?php echo get_sub_field('our_team_section_para'); ?></h1>
            </div>
            <div class="row g-4">
            <?php if( have_rows('our_team_section') ): while( have_rows('our_team_section') ) : the_row(); ?>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="<?php echo get_sub_field('data_delay'); ?>">
                    <div class="team-item rounded">
                        <img class="img-fluid" src="<?php echo get_sub_field('team_image'); ?>" alt="">
                        <div class="team-text">
                            <h4 class="mb-0"><?php echo get_sub_field('team_heading'); ?></h4>
                            <p class="text-primary"><?php echo get_sub_field('team_position'); ?></p>
                            <div class="team-social d-flex">
                                <a class="btn btn-square rounded-circle me-2" href=""><i class="fab fa-facebook-f"></i></a>
                                <a class="btn btn-square rounded-circle me-2" href=""><i class="fab fa-twitter"></i></a>
                                <a class="btn btn-square rounded-circle me-2" href=""><i class="fab fa-instagram"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; endif; ?> 

            </div>
        </div>
    </div>
    <!-- Team End -->

<?php get_footer(); ?>