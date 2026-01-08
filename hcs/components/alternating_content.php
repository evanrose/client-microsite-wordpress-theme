<?php
$args = $args['args'];
$rows = $args['rows'];
$i = 1;
?>

<div class="container container-alternating-content mb-1 mt-3">
    
    <?php foreach( $rows as $r ) { ?>

        <?php 
            $order = [ 2 , 1 ];
            if( $i & 1 ) $order = [ 1, 2 ];
            $padding = 'px-md-5';
            if( isset( $r['image']['url'] ) ) $padding = 'px-0 py-0';
        ?>

        <div class="row mb-3">
            <div class="col-12 d-md-none mb-1 mt">
                <?php if( $r['image']['url'] ) { ?>
                    <img src="<?php echo $r['image']['url'] ?>" alt="<?php echo $r['image']['alt'] ?>">
                <?php } elseif( $r['or_content'] ) echo $r['or_content']; ?>
            </div>
            <div class="col-12 d-md-none mb-1">
                <?php echo $r['content']; ?>
            </div>
            <div class="col-6 d-none d-md-block <?php echo $padding; ?> mb-1 order-<?php echo $order[0]; ?>">
                <?php if( isset( $r['image']['url'] ) ) { ?>
                    <img src="<?php echo $r['image']['url'] ?>" alt="<?php echo $r['image']['alt'] ?>">
                <?php } elseif( isset( $r['or_content'] ) ) echo $r['or_content']; ?>
            </div>
            <div class="col-6 d-none d-md-block order-<?php echo $order[1]; ?> p-3">
                <?php echo $r['content']; ?>
            </div>
        </div>
    <?php $i++; } ?>
</div>