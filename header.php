<!DOCTYPE html>
<html>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php bloginfo('name') ?></title>
    <?php wp_head();?>
</head>
<body <?php body_class();?> >
    <header>
        <a href="#intro" class="logo">
            <img src="<?php echo get_template_directory_uri(); ?>/logo.png" alt="logo"> 
        </a>
        <nav class="menu">
            <a href="#pricing">Membership</a>
            <a href="#about">About</a>
            <a href="#facilities">Facilities</a>
            <a href="#activities">Activities</a>
            <a href="#contact">Contact</a>
        </nav>
        <div class="actions">
            <button>Log in</button>
        </div>
    </header>