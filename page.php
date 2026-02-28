<?php
get_header();

while (have_posts()) {
    the_post();
?>
    <section class="container page">
        <article>
            <header>
                <h1 class="title">
                    <a class="title-link">
                        <?php the_title(); ?>
                    </a>
                </h1>
            </header>
            <?php the_content(); ?>
        </article>
    </section>

<?php
}

get_footer();
?>
