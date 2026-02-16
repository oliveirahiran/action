<?php get_header(); ?>

<?php 
$hero_bg_url = get_template_directory_uri() . '/assets/img/banner-hero.webp'; 
?>

<section class="hero-banner" style="background-image: linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url('<?php echo esc_url($hero_bg_url); ?>');">
    <div class="container">
        <h1 class="hero-title">Portal do Cliente</h1>
    </div>
</section>

<main class="site-main">
    <div class="container">
        
        <div class="posts-grid">
            <?php
            $args = array(
                'post_type'      => 'post',
                'posts_per_page' => 6,
                'ignore_sticky_posts' => 1
            );
            $home_query = new WP_Query( $args );

            if ( $home_query->have_posts() ) :
                while ( $home_query->have_posts() ) : $home_query->the_post();
                    
                    // Pega a primeira categoria do post para a etiqueta
                    $categories = get_the_category();
                    $cat_name = !empty($categories) ? $categories[0]->name : 'Conteúdos';
            ?>
                
                <article id="post-<?php the_ID(); ?>" <?php post_class('post-card'); ?>>
                    
                    <div class="post-thumbnail-wrapper">
                        <a href="<?php the_permalink(); ?>">
                            <?php if ( has_post_thumbnail() ) : ?>
                                <?php the_post_thumbnail( 'large' ); ?>
                            <?php else : ?>
                                <div class="no-thumbnail"></div>
                            <?php endif; ?>
                        </a>
                        
                        <span class="category-badge"><?php echo esc_html( $cat_name ); ?></span>
                    </div>

                    <div class="post-content">
                        <h2 class="post-title">
                            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                        </h2>
                        
                        <div class="post-excerpt">
                            <?php the_excerpt(); ?>
                        </div>

                        <a href="<?php the_permalink(); ?>" class="read-more-link">LEIA MAIS ></a>
                    </div>

                </article>

            <?php
                endwhile;
                wp_reset_postdata();
            else :
                echo '<p>Nenhum post encontrado.</p>';
            endif;
            ?>
        </div></div></main>

<?php get_footer(); ?>