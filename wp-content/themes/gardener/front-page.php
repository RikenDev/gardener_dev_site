
<?php get_header(); ?>

    <!-- Carousel Start -->
    <div class="container-fluid p-0 wow fadeIn" data-wow-delay="0.1s">
        <div id="header-carousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                
                <div class="carousel-item active">
                    <img class="w-100" src="<?php echo get_field('carousel_active_items')['carousel_active_image']; ?>" alt="Image">
                    <div class="carousel-caption">
                        <div class="container">
                            <div class="row justify-content-center">
                                <div class="col-lg-8">
                                    <h1 class="display-1 text-white mb-5 animated slideInDown"><?php echo get_field('carousel_active_items')['carousel_heading']; ?></h1>
                                    <a href="" class="btn btn-primary py-sm-3 px-sm-4"><?php echo get_field('carousel_active_items')['carouel_btntxt']; ?></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="carousel-item">
                    <img class="w-100" src="<?php echo get_field('carousel_normal_items')['carousel_image']; ?>" alt="Image">
                    <div class="carousel-caption">
                        <div class="container">
                            <div class="row justify-content-center">
                                <div class="col-lg-7">
                                    <h1 class="display-1 text-white mb-5 animated slideInDown"><?php echo get_field('carousel_normal_items')['carousel_heading']; ?></h1>
                                    <a href="" class="btn btn-primary py-sm-3 px-sm-4"><?php echo get_field('carousel_normal_items')['carousel_btntxt']; ?></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#header-carousel"
                data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#header-carousel"
                data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </div>
    <!-- Carousel End -->


    <!-- Top Feature Start -->
    <div class="container-fluid top-feature py-5 pt-lg-0">
        <div class="container py-5 pt-lg-0">
            <div class="row gx-0">
            <?php if( have_rows('feature_items') ): while( have_rows('feature_items') ) : the_row(); ?>

                <div class="col-lg-4 wow fadeIn" data-wow-delay="0.1s">
                    <div class="bg-white shadow d-flex align-items-center h-100 px-5" style="min-height: 160px;">
                        <div class="d-flex">
                            <div class="flex-shrink-0 btn-lg-square rounded-circle bg-light">
                                <i class="fa <?php echo get_sub_field('feature_icon'); ?> text-primary"></i>
                            </div>
                            <div class="ps-3">
                                <h4><?php echo get_sub_field('feature_heading'); ?></h4>
                                <span><?php echo get_sub_field('feature_text'); ?></span>
                            </div>
                        </div>
                    </div>
                </div>
             <?php endwhile; endif; ?>

            </div>
        </div>
    </div>
    <!-- Top Feature End -->


    <!-- About Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="row g-5 align-items-end">
                <div class="col-lg-3 col-md-5 wow fadeInUp" data-wow-delay="0.1s">
                    <img class="img-fluid rounded" data-wow-delay="0.1s" src="<?php echo get_field('about_image'); ?>">
                </div>
                <div class="col-lg-6 col-md-7 wow fadeInUp" data-wow-delay="0.3s">
                    <h1 class="display-1 text-primary mb-0"><?php echo get_field('about_heading'); ?></h1>
                    <p class="text-primary mb-4"><?php echo get_field('about_text'); ?></p>
                    <h1 class="display-5 mb-4"><?php echo get_field('about__heading_2'); ?></h1>
                    <p class="mb-4"><?php echo get_field('about_para_2'); ?></p>
                    <a class="btn btn-primary py-3 px-4" href=""><?php echo get_field('about_btntxt'); ?></a>
                </div>
                <div class="col-lg-3 col-md-12 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="row g-5">
                    <?php if( have_rows('award_items') ): while( have_rows('award_items') ) : the_row(); ?>

                        <div class="col-12 col-sm-6 col-lg-12">
                            <div class="border-start ps-4">
                                <i class="fa <?php echo get_sub_field('award_icon'); ?> fa-3x text-primary mb-3"></i>
                                <h4 class="mb-3"><?php echo get_sub_field('award_heading'); ?></h4>
                                <span><?php echo get_sub_field('award_text'); ?></span>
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
    <div class="container-fluid facts my-5 py-5" data-parallax="scroll" data-image-src="<?php echo get_field('counter_section_image'); ?>">
        <div class="container py-5">
            <div class="row g-5">
            <?php if( have_rows('facts') ): while( have_rows('facts') ) : the_row(); ?>

                <div class="col-sm-6 col-lg-3 text-center wow fadeIn" data-wow-delay="<?php echo get_sub_field('facts_delay'); ?>">
                    <h1 class="display-4 text-white" data-toggle="counter-up"><?php echo get_sub_field('facts_heading'); ?></h1>
                    <span class="fs-5 fw-semi-bold text-light"><?php echo get_sub_field('facts_tag'); ?></span>
                </div>
            <?php endwhile; endif; ?>

            </div>
        </div>
    </div>
    <!-- Facts End -->


    <!-- Features Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="row g-5 align-items-center">
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s">
                    <p class="fs-5 fw-bold text-primary"><?php echo get_field('feature')['feature_text']; ?></p>
                    <h1 class="display-5 mb-4"><?php echo get_field('feature')['feature_heading']; ?></h1>
                    <p class="mb-4"><?php echo get_field('feature')['feature_para']; ?></p>
                    <a class="btn btn-primary py-3 px-4" href=""><?php echo get_field('feature')['feature_btntxt']; ?>   </a>
                </div>
                <div class="col-lg-6">
                    <div class="row g-4 align-items-center">
                        <div class="col-md-6">
                            <div class="row g-4">
                            <?php if( have_rows('feature_data') ): while( have_rows('feature_data') ) : the_row(); ?>

                                <div class="col-12 wow fadeIn" data-wow-delay="0.3s">
                                    <div class="text-center rounded py-5 px-4" style="box-shadow: 0 0 45px rgba(0,0,0,.08);">
                                        <div class="btn-square bg-light rounded-circle mx-auto mb-4" style="width: 90px; height: 90px;">
                                            <i class="fa <?php echo get_sub_field('feature_icon'); ?> fa-3x text-primary"></i>
                                        </div>
                                        <h4 class="mb-0"><?php echo get_sub_field('feature_heading'); ?></h4>
                                    </div>
                                </div>
                            <?php endwhile; endif; ?>


                            </div>
                        </div>
                        <div class="col-md-6 wow fadeIn" data-wow-delay="0.7s">
                            <div class="text-center rounded py-5 px-4" style="box-shadow: 0 0 45px rgba(0,0,0,.08);">
                                <div class="btn-square bg-light rounded-circle mx-auto mb-4" style="width: 90px; height: 90px;">
                                    <i class="fa <?php echo get_field('feature_tools')['tools_icon']; ?> fa-3x text-primary"></i>
                                </div>
                                <h4 class="mb-0"><?php echo get_field('feature_tools')['tools_heading']; ?></h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Features End -->


    <!-- Service Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="text-center mx-auto wow fadeInUp" data-wow-delay="0.1s" style="max-width: 500px;">
            <?php echo get_field('service_section_detail'); ?>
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

                                <img class="img-fluid" src="<?php echo get_template_directory_uri().'/assets/img/icon/icon-3.png'; ?>" alt="Icon">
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
    <!-- Service End -->


    <!-- Quote Start -->
    <div class="container-fluid quote my-5 py-5" data-parallax="scroll" data-image-src="<?php echo get_field('quote_image'); ?>">
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-lg-7">
                    <div class="bg-white rounded p-4 p-sm-5 wow fadeIn" data-wow-delay="0.5s">
                        <h1 class="display-5 text-center mb-5">Get A Free Quote</h1>
                        <?php echo get_field('quote_contact_form'); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quote End -->


    <!-- Projects Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="text-center mx-auto wow fadeInUp" data-wow-delay="0.1s" style="max-width: 500px;">
            <?php echo get_field('project_detail'); ?>
            </div>
            <div class="row wow fadeInUp" data-wow-delay="0.3s">
                <div class="col-12 text-center">
                    <ul class="list-inline rounded mb-5" id="portfolio-flters">
                        <li class="mx-2 active" data-filter="*">All</li>

                        <?php $terms = get_terms( array(
                                    'taxonomy' => 'project',
                                    'hide_empty' => false,
                                    ));
                            // var_dump($terms);?>
                        <?php  if ( ! empty( $terms )):?>
                        <?php foreach ( $terms as $term ): ?>
                        <li class="mx-2" data-filter=".<?php echo $term->slug; ?>"><?php echo $term->name; ?></li>
                        <?php endforeach; endif; ?>
                    </ul>
                </div>
            </div>
            <div class="row g-4 portfolio-container">
            <?php
                    $args = array(  
                        'post_type' => 'projects',
                        'post_status' => 'publish',

                    ); 
                    
                    $loop = new WP_Query( $args ); 
                ?>
                <?php while ( $loop->have_posts() ) : $loop->the_post();
                $terms = get_the_terms(get_the_ID(), 'project');
                $term_classes = '';
                if ($terms) {
                    foreach ($terms as $term) {
                        $term_classes .= $term->slug . ' '; // Build class string for filtering
                    }
                }
                ?>
            
                <div class="col-lg-4 col-md-6 portfolio-item <?php echo esc_attr($term_classes); ?> wow fadeInUp" data-wow-delay="0.1s">
                    <div class="portfolio-inner rounded">
                        <img class="img-fluid" src="<?php echo get_the_post_thumbnail_url(); ?>" alt="">
                        <div class="portfolio-text">
                            <h4 class="text-white mb-4"><?php echo the_title(); ?></h4>
                            <div class="d-flex">
                                <a class="btn btn-lg-square rounded-circle mx-2" href="img/service-1.jpg" data-lightbox="portfolio"><i class="fa fa-eye"></i></a>
                                <a class="btn btn-lg-square rounded-circle mx-2" href=""><i class="fa fa-link"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endwhile; wp_reset_postdata(); ?> 

            </div>
        </div>
    </div>
    <!-- Projects End -->


    <!-- Team Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="text-center mx-auto wow fadeInUp" data-wow-delay="0.1s" style="max-width: 500px;">
               <?php echo get_field('team_detail'); ?>
            </div>
            <div class="row g-4">
            <?php if( have_rows('team') ): while( have_rows('team') ) : the_row(); ?>

                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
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


    <!-- Testimonial Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-5 wow fadeInUp" data-wow-delay="0.1s">
                   <?php echo get_field('testimonial_detail'); ?>
                </div>
                <div class="col-lg-7 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="owl-carousel testimonial-carousel">

                        <?php if( have_rows('testimony') ): while( have_rows('testimony') ) : the_row(); ?>
                        <div class="testimonial-item">
                            <img class="img-fluid rounded mb-3" src="<?php echo get_sub_field('testimony_image'); ?>" alt="">
                            <p class="fs-5"><?php echo get_sub_field('testimony_para'); ?></p>
                            <h4><?php echo get_sub_field('testimony_name'); ?></h4>
                            <span><?php echo get_sub_field('testimony_position'); ?></span>
                        </div>
                        <?php endwhile; endif; ?>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Testimonial End -->

    <?php get_footer(); ?>
