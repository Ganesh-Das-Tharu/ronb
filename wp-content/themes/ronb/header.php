<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package ronb
 */

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <?php wp_head(); ?>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="https://fonts.googleapis.com/css2?family=Mukta:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <title>Home</title>


</head>

<body>


    <div class="wrapper">

        <!-- Header Top Ads -->
        <div class="header-top-mobile-only-ads">
            <div class="container">
                <div class="header-ads">
                    
                </div>
            </div>
        </div>
        <!-- Header Top Ads End -->

        <!-- Header Top -->
        <div class="header-top">
            <div class="container">
                <div class="ht-wrap">
                    <div class="h-logo-wrap">
                        <div class="logo">
                            <a href="<?php echo home_url(); ?>">

                                <?php
                                if (has_custom_logo()) {
                                    the_custom_logo();
                                } else {
                                    bloginfo('name');
                                }
                                ?>

                            </a>
                            <span><?php echo nepali_date(); ?></span>
                        </div>
                        <div class="m-right">
                            <div class="search mobile-only">
                                <div class="search-box">
                                    <i class="flaticon-search"></i>
                                </div>
                                <div class="search-overlay">
                                    <div class="d-table">
                                        <div class="d-table-cell">
                                            <div class="search-overlay-layer"></div>
                                            <div class="search-overlay-layer"></div>
                                            <div class="search-overlay-layer"></div>
                                            <div class="search-overlay-close">
                                                <span class="search-overlay-close-line"></span>
                                                <span class="search-overlay-close-line"></span>
                                            </div>
                                            <div class="search-overlay-form">
                                                <form>
                                                    <input type="text" class="input-search"
                                                        placeholder="Search here...">
                                                    <button type="submit"><i class="flaticon-search"></i></button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="toggle-btn mobile-only">
                                <div class="toggle-wrap">
                                    <span></span>
                                    <span></span>
                                    <span></span>
                                </div>
                                <div class="toggle-wrap">
                                    <span></span>
                                    <span></span>
                                    <span></span>
                                </div>
                                <div class="toggle-wrap">
                                    <span></span>
                                    <span></span>
                                    <span></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="header-ads desktop-only">
                        
                    </div>
                </div>
            </div>
        </div>
        <!-- Header Top End -->

        <!-- Header -->
        <header id="header" class="header">
            <div class="container">
                <div class="h-wrap">
                    <nav class="navbar navbar-expand-md navbar-light">

                        <?php
                        wp_nav_menu(array(
                            'theme_location' => 'top-menu',
                            'container' => 'div',
                            'container_class' => 'collapse navbar-collapse',
                            'container_id' => 'navbarNavDropdown',
                            'menu_class' => 'navbar-nav',
                        ));
                        ?>
                    </nav>
                    <div class="header-right">
                        <div class="search desktop-only">
                            <div class="search-box">
                                <i class="flaticon-search"></i>
                            </div>
                            <div class="search-overlay">
                                <div class="d-table">
                                    <div class="d-table-cell">
                                        <div class="search-overlay-layer"></div>
                                        <div class="search-overlay-layer"></div>
                                        <div class="search-overlay-layer"></div>
                                        <div class="search-overlay-close">
                                            <span class="search-overlay-close-line"></span>
                                            <span class="search-overlay-close-line"></span>
                                        </div>
                                        <div class="search-overlay-form">
                                            <form>
                                                <input type="text" class="input-search" placeholder="Search here...">
                                                <button type="submit"><i class="flaticon-search"></i></button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="toggle-btn desktop-only">
                            <div class="toggle-wrap">
                                <span></span>
                                <span></span>
                                <span></span>
                            </div>
                            <div class="toggle-wrap">
                                <span></span>
                                <span></span>
                                <span></span>
                            </div>
                            <div class="toggle-wrap">
                                <span></span>
                                <span></span>
                                <span></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>
        <!-- Header End -->

        <!-- Mobile Menu -->
        <div id="mySidenav" class="sidenav">
            <div class="mobile-logo">
                <a href="<?php echo home_url(); ?>">

                    <?php
                    if (has_custom_logo()) {
                        the_custom_logo();
                    } else {
                        bloginfo('name');
                    }
                    ?>

                </a>

                <a href="javascript:void(0)" id="close-btn" class="closebtn">&times;</a>
            </div>
            <div class="no-bdr1">
                <?php
                wp_nav_menu(array(
                    'theme_location' => 'mobile-menu',
                    'container' => false,
                    'menu_id' => 'menu1',
                ));
                ?>
            </div>
        </div>
        <!-- Mobile Menu End -->

        <!-- Has News -->
        <div class="has-news">
            <div class="container">
                <div class="has-news-wrap">
                    <h3>समाचार</h3>
                    <ul>
                        <li><a href="#">स्थिरताका बादशाह</a></li>
                        <li><a href="#">मोबाइल पड्किँदा</a></li>
                        <li><a href="#">जियोफिजिकल</a></li>
                        <li><a href="#">लुम्बिनी प्रदेश उपनिर्वाचन</a></li>
                        <li><a href="#">करदातालाई सम्मान</a></li>
                        <li><a href="#">वागमती संसदीय</a></li>
                        <li><a href="#">ओली नै प्रधानमन्त्री</a></li>
                        <li><a href="#">स्थिरताका बादशाह</a></li>
                    </ul>
                </div>
            </div>
        </div>
        <!-- Has News End -->