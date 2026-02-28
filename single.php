<?php
get_header();
while (have_posts()) {
    the_post();
?>

    <div class="container">
        <a href="<?php echo site_url('/blog'); ?>">Back to Blogs</a>
    </div>

    <section class="container post">
        <article>
            <header>
                <h1 class="post-title"><?php the_title(); ?></h1>
                <div class="date">
                    <span class="posted-on">
                        <i class="fa-solid fa-calendar" aria-hidden="true"></i>
                        <time datetime="<?php the_time('c'); ?>">
                            <?php the_time('F j, Y'); ?>
                        </time>
                    </span>
                    <span class="reading-time">
                        <i class="fa-solid fa-clock" aria-hidden="true"></i>
                        3-minute read
                    </span>
                </div>
                <div class="authors">
                    <i class="fa-solid fa-user" aria-hidden="true"></i>
                    <?php echo get_the_author_posts_link() ?>
                </div>

                <div class="categories">
                    <i class="fa-solid fa-folder" aria-hidden="true"></i>
                    <?php echo get_the_category_list(' • '); ?>
                </div>

                <?php if (get_the_tag_list()) {
                ?>
                    <div class="tags">
                        <i class="fa-solid fa-tag" aria-hidden="true"></i>
                        <?php echo get_the_tag_list('', ' • '); ?>
                    </div>
                <?php
                } ?>
            </header>

            <div class="post-content">
                <?php the_content(); ?>
            </div>
        </article>
    </section>
<?php
}
get_footer();
?>
