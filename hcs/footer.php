<?php 
$footer = $args['footer'];
$nav = $footer['navigation'] ?? [];
$off_nav[] = $args['top_navigation'] ?? [];
$off_nav[] = $args['bottom_navigation'] ?? [];
$disclaimer = $footer['disclaimer'] ?? null;
$cta = $footer['cta'] ?? null;
?>

    <footer class="container-fluid pt-5 mt-auto">
        <div class="row">
            <div class="col">
                <div class="container">
                    <div class="row">
                        <div class="col-12 col-md-7 mb-3  text-center text-md-start">
                            <img
                            style="width: 150px; height: auto"
                            class="footer-logo"
                            src="<?php echo get_template_directory_uri(); ?>/hcs/assets/images/client-logo.svg"
                            alt="Logo"
                            >
                        </div>
                        <div class="col-12 col-md-2 mb-3 text-center text-md-start">
                            <ul class="m-0 p-0">
                                <?php foreach( $nav as $a ) { ?>
                                    <li><a href="<?php echo $a['link']['url']; ?>"><?php echo $a['link']['title']; ?></a></li>
                                <?php } ?>
                            </ul>
                        </div>
                        <div class="col-12 col-md-3 mb-3 text-center text-md-end">
                            <?php if( $cta ) { ?>
                                <a href="<?php echo $cta['url']; ?>" class="btn btn-red"><?php echo $cta['title']; ?></a>
                            <?php } ?>
                        </div>
                    </div>
                    <?php if( $disclaimer ) { ?>
                        <div class="row">
                            <div class="col footer-text border-top border-white py-3">
                                <?php echo $disclaimer; ?>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </footer>
    <script 
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    id="bootstrap-scripts-js"
    ></script>

    <script 
    src="https://maps.googleapis.com/maps/api/js?key=<?php echo get_field( 'hcs_options_google_maps_api_key', 'option' ); ?>&callback=Function.prototype"
    id="google-maps-js" defer
    ></script>

    
    <script 
    src="<?php echo get_template_directory_uri(); ?>/hcs/assets/js/scripts.js"
    id="client-scripts-js?version=<?php echo get_field('version_number', 'options'); ?>"
    ></script>

    <script type="text/javascript">
    jQuery(document).ready(function ($) {

        <?php 
            if( $zip = get_query_var('zip') ) { ?>
                
                localStorage.setItem("client_user_zip", "<?php echo $zip; ?>");
                
            <?php }
            if ( $active_tab = get_query_var('active-tab') ) { ?>
        
                $(".tab-link.<?php echo $active_tab; ?>").trigger('click');
        <?php } ?>

        $("#zip-field").val( "<?php echo urlencode($_COOKIE['client_user_zip']); ?>" );
    });
</script>

    <div class="offcanvas offcanvas-end offcanvas-nav" tabindex="-1" id="offcanvasNav">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title" id="offcanvasLabel"></h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
            <ul class="navbar-nav justify-content-end flex-grow-1 pe-3">
                <?php foreach( $off_nav as $nav ) { ?>
                    <?php if( is_array( $nav ) ) foreach( $nav as $a ) { ?>
                        <li class="nav-item">
                            <a class="nav-link <?php echo $a['class']; ?>" href="<?php echo $a['link']['url']; ?>"><?php echo $a['link']['title']; ?></a>
                            <?php if( is_array( $a['children'] ) ) { ?>
                            <ul class="">
                                <?php foreach( $a['children'] as $child ) {?>
                                    <li>
                                        <a class="nav-link" href="<?php echo $child['link']['url']; ?>"><?php echo $child['link']['title']; ?></a>
                                    </li>
                                <?php } ?>
                            </ul>
                            <?php } ?>
                        </li>
                    <?php } ?>
                <?php } ?>
            </ul>
        </div>
    </div>

     <div class="modal" tabindex="-1" id="ZipModal">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form>
            <div class="modal-body">
                <p>Enter your zip to show agents' distances from you.</p>
                <input id="zip-field" type="text" class="form-control" placeholder="12345" name="zip" >
                <input id="active-tab" type="hidden" name="active-tab" value="">
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-red">Submit</button>
            </div>
            </div>
        </div>
    </div>

</body>
</html>        