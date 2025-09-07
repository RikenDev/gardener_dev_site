<?php  get_header(); ?>

<div class="container-xxl py-5">
        <div class="container">
            <div class="text-center mx-auto wow fadeInUp" data-wow-delay="0.1s" style="max-width: 500px;">
                <p class="fs-5 fw-bold text-primary"><?php echo get_field('project_section_heading','options'); ?></p>
                <h1 class="display-5 mb-5"><?php echo get_field('project_section_description','options'); ?></h1>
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




<?php get_footer(); ?>
