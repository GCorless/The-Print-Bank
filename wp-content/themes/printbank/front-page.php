<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>

    <header class="hero">
        <nav class="nav">
            <a class="home" href="#home">Home</a>
            <a class="contact" href="#contact">Contact Us</a>
        </nav>
        <img class="logo" src="<?php echo esc_url(get_theme_file_uri('assets/PrintBankLogo.svg')); ?>" alt="The Print Bank">
        
    </header>
    <?php
    // fetch the about section's values from ACF (edited on the Home page in the wp-admin)
    $about_title = get_field('about_title');
    $about_text  = get_field('about_text');
    ?>
    <section class="about">
        <?php if ($about_title) : ?>
            <div class="title"><?php echo esc_html($about_title); ?></div>
        <?php endif; ?>

        <?php if ($about_text) : ?>
            <div class="body"><?php echo wp_kses_post($about_text); ?></div>
        <?php endif; ?>
    </section>

    <div class="showcase">
        <section class="products">
            <p>Business Cards // Flyers // Posters // Postcards // Gift Tags // Stickers // Letterheads // Notebooks // Planners // Greeting Cards // Banners // Bookmarks // Signs // Compliment Slips // Vouchers // Menus // Roller Banners // Folders // Exhibition Stands</p>
        </section>

        <section class="gallery">
            <div class="frame image1"><img src="<?php echo esc_url(get_theme_file_uri('assets/Image1.jpg')); ?>" alt=""></div>
            <div class="frame image2"><img src="<?php echo esc_url(get_theme_file_uri('assets/Image2.jpg')); ?>" alt=""></div>
            <div class="frame image3"><img src="<?php echo esc_url(get_theme_file_uri('assets/Image3.jpg')); ?>" alt=""></div>
        </section>
    </div>

    <footer class="site-footer">
        Designed and Built by <a href="https://www.thedesignbank.co.uk" target="_blank" rel="noopener">The Design Bank</a>
    </footer>

    <?php wp_footer(); ?>
</body>
</html>