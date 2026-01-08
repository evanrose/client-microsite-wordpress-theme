<?php
$args = $args['args'];
$image = $args['image'] ?? null;
$content = $args['content'] ?? null;
$logo_text = $args['logo_text'] ?? null;
//https://wpbeaches.com/create-multiple-marker-map-from-acf-google-map-location-field-and-a-cpt/
?>

<div class="container">
    <div class="row split-hero">
        <div class="col-7 d-none d-md-block" style="
        background-image: url(<?php echo $image['url']; ?>);
        background-size:cover;
        background-position:center;
        background-repeat:no-repeat;
        "></div>
        <div class="col-12 col-md-5 p-4 <?php if( $logo_text ) echo 'text-center'; ?>">
            <?php if( $logo_text ) { ?>
                <img style="width: 75%; height: auto;" class="mb-3" src="<?php echo get_template_directory_uri(); ?>/dist/images/client-logo.svg" alt="Logo"><br>
                <h1 class="blue-text"><?php echo $logo_text; ?></h1>
            <?php } else { ?>
                <?php echo $content; ?>
            <?php } ?>
        </div>
    </div>
</div>