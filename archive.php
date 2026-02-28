<?php get_header(); ?>

<section class="container list">
    <header>
        <h1 class="title">
            <?php the_archive_title(); ?>
        </h1>
        <!-- <h2><?php the_archive_description() ?></h2> -->
    </header>

    <ul>
        <?php while (have_posts()) { the_post(); ?>
            <li>
                <span class="date">
                    <?php the_time('F j, Y'); ?>
                </span>
                <a class="title" href="<?php the_permalink(); ?>">
                    <?php the_title(); ?>
                </a>
            </li>
            <?php
            
                 }
     ?>
         </ul>
<?php

    echo paginate_links(array(
        'type' => 'list'
    ));
    ?>
</section>
<?php get_footer() ?>
