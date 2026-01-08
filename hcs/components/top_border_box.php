<?php
$args = $args['args'];
$logo_text = $args['logo_text'] ?? null;
$content = $args['content'] ?? null;
$right_button = $args['right_button'] ?? null;
$left = 'd-none';
$center = 'col-10 offset-1';
if( $logo_text ) {
    $left = 'col-12 col-md-2 text-center mb-3';
    $center = 'col-12 col-md';
}
?>

<div class="container">
    <div class="row rounded-3 mt-3 mb-1">
        <div class="col offset-1 col-10 rounded-3 py-3 border-top shadow border-10 mb-3">
            <div class="container">
                <div class="row">
                    <div class="<?php echo $left; ?>">
                        <img class="mb-3" src="<?php echo get_template_directory_uri(); ?>/dist/images/client-logo.svg" alt="Logo"><br>
                        <h5 class="blue-text"><?php echo $logo_text; ?></h5>
                    </div>
                    <div class="<?php echo $center; ?>">
                        <?php echo $content; ?>
                    </div>
                    <?php if( $right_button ) { ?>
                        <div class="col-12 col-md-2 d-md-flex justify-content-md-center align-items-center">
                            <a class="btn btn-blue" href="<?php echo $right_button['url']; ?>"><?php echo $right_button['title']; ?></a>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</div>