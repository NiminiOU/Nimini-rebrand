<?php
/*
Template Name: Front Page
*/

defined( 'ABSPATH' ) || exit;
get_header(); ?>

<!-- Hero Section -->
<section class="bg-secondary">
    <div class="flex justify-center items-center px-16 h-full">
        <h1 class="text-2xl text-background uppercase font-bold mb-4 lg:text-6xl md:text-4xl sm:text-2xl">Meie teeme E-poode!</h1>
        <div id="hero-section">
            <div id="threejs-container" style="width: 100%; height: 100vh;"></div>
        </div>
    </div>
</section>
<!-- Hero Section End -->

<?php get_footer(); ?>