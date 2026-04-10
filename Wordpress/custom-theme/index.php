<?php get_header(); ?>

<div class="container">
    <div class="gallery-grid">
        <?php
        if ( have_posts() ) : 
            while ( have_posts() ) : the_post(); ?>
                <article class="gallery-item">
                    <?php if ( has_post_thumbnail() ) : ?>
                        <div class="post-image">
                            <?php the_post_thumbnail('medium'); ?>
                        </div>
                    <?php endif; ?>
                    
                    <div class="post-content">
                        <h2><?php the_title(); ?></h2>
                        <div class="excerpt"><?php the_excerpt(); ?></div>
                    </div>
                </article>
            <?php endwhile; 
        else :
            echo '<p>Ingen billeder fundet. Husk at oprette indlæg med "Udvalgt billede".</p>';
        endif; 
        ?>
    </div>
</div>

<?php get_footer(); ?>