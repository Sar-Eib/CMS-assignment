<?php
/*
Template Name: Full Width Page (No Sidebar)
*/

get_header(); ?>

<div class="container full-width-template">
    <?php
    if ( have_posts() ) : 
        while ( have_posts() ) : the_post(); ?>
            <article>
                <h1 style="color: #764ba2; text-align: center;"><?php the_title(); ?></h1>
                
                <?php if ( has_post_thumbnail() ) : ?>
                    <div class="featured-image-full" style="margin-bottom: 20px;">
                        <?php the_post_thumbnail('large', ['style' => 'width:100%; height:auto; border-radius:10px;']); ?>
                    </div>
                <?php endif; ?>

                <div class="entry-content">
                    <?php the_content(); ?>
                </div>
            </article>
        <?php endwhile; 
    endif; 
    ?>
</div>

<style>
    .full-width-template {
        max-width: 1000px; /* Gør den bredere end standard-indlæg */
    }
    .entry-content {
        font-size: 1.1rem;
        line-height: 1.8;
    }
</style>

<?php get_footer(); ?>