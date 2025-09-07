<?php  get_header();   ?>

<div class="container-xxl py-5">
        <div class="container">
            <div class="text-center mx-auto wow fadeInUp" data-wow-delay="0.1s" style="max-width: 500px;">
                <p class="fs-5 fw-bold text-primary"><?php echo get_field('service_heading','options'); ?></p>
                <h1 class="display-5 mb-5"><?php echo get_field('service_description','options'); ?></h1>
            </div>
            <div class="row g-4">
            <?php
                    $args = array(  
                        'post_type' => 'services',
                        'post_status' => 'publish',

                    ); 
                    
                    $loop = new WP_Query( $args ); 
                ?>
               <?php while ( $loop->have_posts() ) : $loop->the_post();?>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="service-item rounded d-flex h-100">
                        <div class="service-img rounded">
                            <img class="img-fluid" src="<?php echo get_the_post_thumbnail_url(); ?>" alt="">
                        </div>
                        <div class="service-text rounded p-5">
                            <div class="btn-square rounded-circle mx-auto mb-3">
                                <img class="img-fluid" src="<?php echo get_field('service_icon'); ?>" alt="Icon">
                            </div>
                            <h4 class="mb-3"><?php echo the_title(); ?></h4>
                            <p class="mb-4"><?php echo the_excerpt(); ?></p>
                            <a class="btn btn-sm" href="<?php the_permalink(); ?>"><i class="fa fa-plus text-primary me-2"></i>Read More</a>
                        </div>
                    </div>
                </div>
                <?php endwhile; wp_reset_postdata(); ?>

            </div>
        </div>
    </div>

<?php get_footer(); ?>

