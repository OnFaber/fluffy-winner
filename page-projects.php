<?php get_header(); ?>

<?php
$projects = new WP_Query(array(
    'posts_per_page' => 3,
    'post_type' => 'project'
));
?>
<section class="container list">
    <header>
        <h1 class="title">Progetti</h1>
    </header>
    <ul>
        <?php while ($projects->have_posts()) {
            $projects->the_post(); ?>
            <li>
                <a class="title" href="<?php the_permalink(); ?>">
                    <?php the_title(); ?>
                </a>
            </li>
        <?php
        }
        ?>
    </ul>
</section>
<?php get_footer(); ?>
