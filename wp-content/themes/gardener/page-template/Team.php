<?php
/**
* Template Name:Team
*/
get_header(); ?>

    <!-- Page Header Start -->
    <div class="container-fluid page-header py-5 mb-5 wow fadeIn" data-wow-delay="0.1s">
        <div class="container text-center py-5">
            <h1 class="display-3 text-white mb-4 animated slideInDown">Our Team</h1>
            <nav aria-label="breadcrumb animated slideInDown">
                <ol class="breadcrumb justify-content-center mb-0">
                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                    <li class="breadcrumb-item"><a href="#">Pages</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Our Team</li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- Page Header End -->


    <!-- Team Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="text-center mx-auto wow fadeInUp" data-wow-delay="0.1s" style="max-width: 500px;">
                <p class="fs-5 fw-bold text-primary"><?php echo get_field('team_heading'); ?></p>
                <h1 class="display-5 mb-5"><?php echo get_field('team_description'); ?></h1>
            </div>
            <div class="row g-4">
            <?php if( have_rows('team_detail') ): while( have_rows('team_detail') ) : the_row(); ?>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="team-item rounded">
                        <img class="img-fluid" src="<?php echo get_sub_field('member_image'); ?>" alt="">
                        <div class="team-text">
                            <h4 class="mb-0"><?php echo get_sub_field('member_name'); ?></h4>
                            <p class="text-primary"><?php echo get_sub_field('member_postion'); ?></p>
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