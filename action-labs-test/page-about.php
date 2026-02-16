<?php
/*
Template Name: Sobre Nós
*/
get_header(); ?>

<main class="about-page">
    <div class="container about-container">
        <div class="about-content-wrapper">
        
        <header class="about-header">
            <h1 class="about-title">Sobre nós</h1>
            <p class="about-subtitle">Norem ipsum dolor sit amet, consectetur adipiscing elit.</p>
        </header>

        <section class="about-content">
            <?php
            while ( have_posts() ) : the_post();
                the_content(); 
            endwhile;
            ?>
        </section>

            </div>
    </div>
</main>

<?php get_footer(); ?>
