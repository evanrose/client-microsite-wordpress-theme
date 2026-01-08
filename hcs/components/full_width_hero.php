<?php
$args = $args['args'];
$image = $args['image'] ?? null;
$content = $args['content'] ?? null;
?>

<div class="container">
    <div class="row full-hero" style="
        background-image: url(<?php echo $image['url']; ?>);
        background-size:cover;
        background-position:center;
        background-repeat:no-repeat;
        ">
        <div class="col-12 offset-1 px-0 py-5">
            <div>
                <?php echo $content; ?>
            </div>
        </div>
    </div>
</div>