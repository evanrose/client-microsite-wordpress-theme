<?php
$args = $args['args'];
?>

<div class="container icon_across">
    <div class="row border-top">
        <div class="col text-center"><h2 class="pt-3 pb-0 m-0"><?php echo $args['title']; ?></h2></div>
    </div>
    <div class="row p-4 border-bottom row-cols-1 row-cols-md-<?php echo count( $args['cards'] ); ?> mb-2">
        <?php foreach( $args['cards'] as $card ) { ?>
            <div class="col text-center">
                <img src="<?php echo get_template_directory_uri(); ?>/hcs/assets/images/icons/<?php echo $card['icon_name']; ?>-icon.svg" alt="<?php echo $card['title']; ?> Icon">
                <br>
                <strong class="blue-text"><?php echo $card['title']; ?></strong>
            </div>
        <?php } ?>
    </div>
</div>