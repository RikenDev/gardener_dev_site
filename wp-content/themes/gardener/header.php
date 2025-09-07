<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Gardener - Gardening Website Template</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Jost:wght@500;600;700&family=Open+Sans:wght@400;500&display=swap" rel="stylesheet">  

    <!-- Icon Font Stylesheet -->
    <?php wp_head(); ?>

</head>

<body>
    <!-- Spinner Start -->
    <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;"></div>
    </div>
    <!-- Spinner End -->


    <!-- Topbar Start -->
    <div class="container-fluid bg-dark text-light px-0 py-2">
        <div class="row gx-0 d-none d-lg-flex">
            <div class="col-lg-7 px-5 text-start">

                <div class="h-100 d-inline-flex align-items-center me-4">
                    <span class="fa <?php echo get_field('topbar_icon','options'); ?>-alt me-2"></span>
                    <span><?php echo get_field('topbar_text','options'); ?></span>
                </div>
                <div class="h-100 d-inline-flex align-items-center">
                    <span class="far <?php echo get_field('topbar_icon_2','options'); ?> me-2"></span>
                    <span><?php echo get_field('topbar_text_2','options'); ?></span>
                </div>

            </div>
            <div class="col-lg-5 px-5 text-end">
                <div class="h-100 d-inline-flex align-items-center mx-n2">
                    <span>Follow Us:</span>
                    <?php if( have_rows('header_icon_detail','options') ): while( have_rows('header_icon_detail','options') ) : the_row(); ?>

                    <a class="btn btn-link text-light" href="<?php echo get_sub_field('header_icon_link'); ?>"><i class="fab <?php echo get_sub_field('header_icon'); ?>"></i></a>

                    <?php  endwhile; endif; ?>
                </div>
            </div>
        </div>
    </div>
    <!-- Topbar End -->


    <!-- Navbar Start -->
    <nav class="navbar navbar-expand-lg bg-white navbar-light sticky-top p-0">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="navbar-brand d-flex align-items-center px-4 px-lg-5">
               <img src="<?php echo wp_get_attachment_image_src(get_theme_mod('custom_logo'), 'full')[0]; ?>" alt="">
        </a>
        <button type="button" class="navbar-toggler me-4" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarCollapse">
            <div class="navbar-nav ms-auto p-4 p-lg-0">
                <?php
                    wp_nav_menu(array(
                        'theme_location' => 'my-primary-menu',
                        'depth' => 2,
                        'container' => "",
                        "container_class" => "",
                        'menu_class'  => 'navbar-nav ml-auto',
                    ));
                ?>
            </div>
            <a href="" class="btn btn-primary py-4 px-lg-4 rounded-0 d-none d-lg-block">Get A Quote<i class="fa fa-arrow-right ms-3"></i></a>
        </div>
    </nav>
