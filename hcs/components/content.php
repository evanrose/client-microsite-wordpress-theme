<?php
$args = $args['args'];
$tib = $args['top_icon_border'] ?? null; 
$background = $args['gray_background'][0] ?? null;
$content = $args['content'] ?? null;
?>

<div class="container container-content mb-1">
    <div class="row <?php if( $tib ) echo 'top-border-icon border-top'; ?>">

        <?php if( $tib ) { ?>
            <div class="col-12 center-icon text-center"><img src="<?php echo get_template_directory_uri(); ?>/hcs/assets/images/icons/<?php echo $tib['value']; ?>.svg" alt="Icon"></div>
        <?php } ?>

        <?php if( $content ) { ?>

            <div class="col-12 <?php if( $background ) echo 'gray-background mb-3'; ?> p-4">
                <?php echo $content; ?>
            </div>
        <?php } ?>
    </div>
</div>