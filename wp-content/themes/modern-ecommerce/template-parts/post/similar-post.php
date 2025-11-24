<?php
/**
 * The template for displaying similar posts
 * 
 * @subpackage Modern Ecommerce
 * @since 1.0
 */

$modern_ecommerce_post_args = array(
    'posts_per_page'    => '3',
    'orderby'           => 'rand',
    'post__not_in'      => array( get_the_ID() ),
);
$related_by = get_theme_mod( 'modern_ecommerce_display_similar_post', 'category' );
$taxonomy   = ( $related_by === 'tag' ) ? 'post_tag' : 'category';

$related = wp_get_post_terms( get_the_ID(), $taxonomy );
$modern_ecommerce_ids = array();
foreach( $related as $term ) {
    $modern_ecommerce_ids[] = $term->term_id;
}

if ( ! empty( $modern_ecommerce_ids ) ) {
    if ( $taxonomy === 'category' ) {
        $modern_ecommerce_post_args['category__in'] = $modern_ecommerce_ids;
    } else {
        $modern_ecommerce_post_args['tag__in'] = $modern_ecommerce_ids;
    }
}

$related_posts = new WP_Query( $modern_ecommerce_post_args );

if ( $related_posts->have_posts() ) : ?>
    <div id="Category-section" class="similar-post">
        <h3 class="text-center pb-3"><?php echo esc_html(get_theme_mod('modern_ecommerce_similar_text',__('Explore More','modern-ecommerce'))); ?></h3>
        <div class="row">
            <?php while ( $related_posts->have_posts() ) : $related_posts->the_post(); ?>
                <div class="col-lg-4 col-md-6">
                    <div class="postbox smallpostimage p-3">
                        <?php $blog_archive_ordering = get_theme_mod('archieve_post_order', array('title', 'image', 'excerpt','btn'));
                        foreach ($blog_archive_ordering as $post_data_order) :
                            if ('title' === $post_data_order) :?>
                                <h3 class="text-center"><a href="<?php the_permalink(); ?>"><?php the_title();?></a></h3>
                            <?php elseif ('image' === $post_data_order) :?>
                                <?php
                                    if(has_post_thumbnail()) { ?>
                                    <div class="box-content-post text-center">
                                        <?php the_post_thumbnail(); ?>
                                    </div>
                                <?php }?>
                            <?php elseif ('excerpt' === $post_data_order) :?>
                                <p class="text-center"><?php modern_ecommerce_custom_excerpt(); ?></p>
                            <?php elseif ('btn' === $post_data_order) :?>
                                <div class="link-more mb-2 text-center">
                                    <a class="more-link" href="<?php echo esc_url( get_permalink() );?>"><?php echo esc_html(get_theme_mod('modern_ecommerce_read_more_text',__('Read More','modern-ecommerce'))); ?></a>
                                </div>
                            <?php endif;
                        endforeach;
                        ?>       
                        <div class="clearfix"></div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
<?php endif;
wp_reset_postdata();