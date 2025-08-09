<?php
/*
* Template Name: News List
* Description: ニュース一覧ページ
*/

?>

<?php
$q = new WP_Query(array(
  'post_type'      => 'news',
  'post_status'    => 'publish',
  'orderby'        => 'date',
  'order'          => 'DESC',
)); ?>
<?php if ($q->have_posts()) : ?>
  <?php while ($q->have_posts()) : $q->the_post(); ?>
    <div class="news-list__item">
      <a href="<?php the_permalink(); ?>" class="news-list__link">
        <div class="news-list__img-wrap">
          <?php if (has_post_thumbnail()) : ?>
            <?php the_post_thumbnail('thumbnail', array('class' => 'news-list__img')); ?>
          <?php else : ?>
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/no-image.png" alt="No Image" class="news-list__img" />
          <?php endif; ?>
        </div>
        <div class="news-list__content">
          <h2 class="news-list__title"><?php the_title(); ?></h2>
          <p class="news-list__date"><?php echo get_the_date(); ?></p>
        </div>
      </a>
    </div>
  <?php endwhile; ?>
<?php endif;
wp_reset_postdata(); ?>