<?php get_header(); ?>

<?php 
// Busca a imagem de destaque para usar no banner
$post_bg_url = get_the_post_thumbnail_url(get_the_ID(), 'full'); 
?>

<section class="hero-banner post-hero" style="background-image: linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url('<?php echo esc_url($post_bg_url); ?>');">
    <div class="container">
        </div>
</section>

<main class="single-post-page">
    <div class="container">
        <div class="post-narrow-container">
            <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
                
                <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                    
                    <header class="post-full-header">
                        <div class="featured-image-wrapper">
                            <?php the_post_thumbnail('full'); ?>
                            <?php 
                            $categories = get_the_category();
                            if ( !empty($categories) ) : 
                            ?>
                                <span class="category-pill"><?php echo esc_html($categories[0]->name); ?></span>
                            <?php endif; ?>
                        </div>

                        <div class="post-meta">
                            <span class="post-date">
                                <span class="dashicons dashicons-calendar-alt"></span>
                                <?php echo get_the_date(); ?>
                            </span>
                            
                            <?php 
                            $tags = get_the_tags();
                            if ( $tags ) : 
                            ?>
                                <span class="post-tags">
                                    <span class="dashicons dashicons-tag"></span>
                                    <?php 
                                        $tag_names = array();
                                        foreach ( $tags as $tag ) { $tag_names[] = $tag->name; }
                                        echo implode(', ', $tag_names); 
                                    ?>
                                </span>
                            <?php endif; ?>
                        </div>

                        <h1 class="post-main-title"><?php the_title(); ?></h1>
                        <p class="post-author">Autor: <?php the_author(); ?></p>
                    </header>

                    <div class="post-entry-content">
                        <?php the_content(); ?>
                    </div>

                </article>

            <?php endwhile; endif; ?>
        </div>
    </div> 
</main>

<?php get_footer(); ?>