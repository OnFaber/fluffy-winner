<?php

get_header();

?>

<section class="container list">
    <header>
        <h1 class="title">Posts</h1>
    </header>
    <ul>
        <?php while (have_posts()) {
            the_post();
        ?>
            
            <li>
                <span class="date"><?php echo get_the_date('F j, Y'); ?></span>
                <a class="title" href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
            </li>
            
        <?php
        } ?>
    </ul>

    <ul>
        <?php echo paginate_links(array(
            'type' => 'list'
        )); ?>
    </ul>
</section>

<?php

get_footer();

?>
