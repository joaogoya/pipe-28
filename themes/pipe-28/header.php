<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

   <link rel="icon"
        href="<?php bloginfo('template_url'); ?>/assets/images/logo.png"
        type="image/png">

    <?php wp_head(); ?>
</head> 
<body <?php body_class(); ?>> 
<?php wp_body_open(); ?> 

    <header id="masthead" class="site-header">
        <?php get_template_part('includes/navigation/topbar'); ?>
        <?php get_template_part('includes/navigation/navbar'); ?>
        <?php get_template_part('includes/navigation/navbarfixed'); ?>
    </header>