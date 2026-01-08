<?php
$sections = $args['args']['sections'];
$i = 0;
?>

<div class="container"><div class="row mb-3"><div class="col">
    <?php foreach( $sections as $s ) { ?>
        <div class="container-fluid">
        <div class="row faq-drawer mb-3">
            <input class="faq-drawer__trigger" id="faq-drawer-<?php echo $i; ?>" type="checkbox">
            <label class="faq-drawer__title p-2" for="faq-drawer-<?php echo $i; ?>"><?php echo $s['title']; ?></label>
            <div class="faq-drawer__content-wrapper">
                <div class="faq-drawer__content">
                    <?php unset( $f ); foreach( $s['files'] as $f ) { ?>
                        <div class="row border-bottom m-1">
                            <div class="col-12 col-sm-10 p-0">
                                <h4 class="mt-1 mb-1" id="<?php echo sanitize_title($f['title']); ?>">
                                    <a href="<?php echo $f['file']; ?>">
                                        <?php echo $f['title']; ?>
                                    </a>
                                </h4>
                                <p class="description mb-1"><?php echo $f['description']; ?></p>
                            </div>
                            <div class="col-12 col-sm-2 d-sm-flex justify-content-end align-items-center mb-1 ps-0">
                                <?php if( $f['file'] ) { ?>
                                    <a class="btn btn-blue" href="<?php echo $f['file']; ?>" target="_blank">Download</a>
                                <?php } ?>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
        </div>
    <?php $i++; } ?>
</div></div></div>