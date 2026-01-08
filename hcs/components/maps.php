<?php 
$location = null;
$zip = get_query_var('zip') ?? null;
$cookie = $_COOKIE['client_user_zip'] ?? null;
if( $zip ) {
    setcookie('client_user_zip', $zip, time()+86400, '/', get_field( 'cookie_domain', 'options' ) );
    $location = $zip;
}
else if( $cookie ) $location = $cookie;

$maps = $args['args']['maps'];
foreach( $maps as $key => $value ) {
    $group = $value['group_by_address'][0] ? "true" : null;
    $certified = $value['show_certified_only'][0] ? "true" : null;
    $maps[$key]['slug'] = sanitize_title( $value['title'] );
    $maps[$key]['agents'] = json_decode( hcs_get_agents( $value['endpoint_id'], $group, $certified, $location ) );
    // to do add color to fields
    if( $key == 0 ) $maps[$key]['color'] = 'blue';
    else $maps[$key]['color'] = 'red';
}
?>

<script type="text/javascript">
    jQuery(document).ready(function ($) {

        <?php foreach( $maps as $map ) { ?>

            $(".tab-link.<?php echo $map['slug']; ?>").on("click", function () {
                $("[aria-label='Close']").trigger("click");
                $(".map-border-bottom").removeClass("map-border-bottom-red");
                $(".map-border-bottom").removeClass("map-border-bottom-blue");
                $(".acf-map-alt").removeClass("top");
                $(".agents").removeClass("top");
                $(".acf-map-alt.map-<?php echo $map['slug']; ?>").addClass("top");
                $(".agents-<?php echo $map['slug']; ?>").addClass("top");
                $(".map-border-bottom").addClass("map-border-bottom-<?php echo $map['color']; ?>");
                $("#active-tab").val("<?php echo $map['slug']; ?>");
            });
        <?php } ?>
    });
</script>

<style type="text/css">

    <?php foreach( $maps as $map ) {
        $slug = $map['slug'];
        echo ".map-container .map-div .map-$slug.top {left: 0;}";
        //echo ".map-container .agents-div .agents-$slug.top {left: 0;}";
    } ?>

</style>

<div class="container map-container mb-1 p-2 pt-0 px-lg-0">
    <div class="row p-0 m-0 map-border-bottom map-border-bottom-blue">
        
        <?php foreach( $maps as $map ) { ?>

            <div class="col-auto order-2 order-md-1 <?php echo $map['color']; ?>-background white-text text-center <?php echo $map['slug']; ?> p-3 tab-link me-1"><?php echo $map['title']; ?></div>
        <?php } ?>

        <div class="d-block col-12 px-0 order-1 order-md-3 col-md d-md-flex align-middle justify-content-end text-md-end p-md-3"><a data-bs-toggle="modal" data-bs-target="#ZipModal" href="#">Find Closest To Me</a></div>

    </div>
    <div class="row p-0 m-0">
        <div class="col-12 p-0 map-div">
            
            <?php foreach( $maps as $key => $map ) { ?>

                <div class="acf-map acf-map-alt m-0 map-<?php echo $map['slug']; ?> <?php if( $key == 0 ) echo 'top'; ?>" data-zoom="16">

                    <?php if( ! empty( $map['agents'] ) ) foreach( $map['agents'] as $a ) { ?>
                    
                        <div class="marker" data-lat="<?php echo $a->Lat; ?>" data-lng="<?php echo $a->Lon; ?>" data-label="<?php echo $a->CompanyName; ?>" data-id="<?php echo $id; ?>"><span class="text-red"><?php echo $a->CompanyName; ?></span></div>
                    <?php } else { ?>

                        <div id="<?php echo $id; ?>" class="marker" data-lat="<?php echo get_field('client_lat', 'option'); ?>" data-lng="<?php echo get_field('client_lon', 'option'); ?>" data-label="<?php echo get_field('company_name', 'option'); ?>" data-id="id-<?php echo $id; ?>"><?php echo get_field('company_name', 'option'); ?></div>
                    <?php } ?>
                </div>
            <?php } ?>
        </div>

        <div class="col-12 agents-div p-0">

            <?php foreach( $maps as $key => $map ) { ?>

                <div class="white-background agents agents-<?php echo $map['slug']; ?>  <?php if( $key == 0 ) echo 'top'; ?>">

                    <?php $i = 0; if( ! empty( $map['agents'] ) ) foreach( $map['agents'] as $a ) {

                        $id = 'id-' . str_replace('.', '', abs( $a->Lat ) . abs( $a->Lat ) ); 
                        ?>

                        <div data-index="<?php echo $i; ?>" class="agent <?php if( $i != count( $map['agents'] ) - 1 ) echo 'border-bottom'; ?>  py-3 px-0 row m-0">
                            <div class="col-12 col-md-5">
                                <h6 class="red-text mb-0"><?php echo $a->CompanyName; ?></h6>
                                <address class="mb-0">
                                    <?php echo $a->Address . ' ' . $a->Unit; ?><br>
                                    <?php echo $a->City . ', ' . $a->State . ' ' . $a->Zip; ?>
                                </address>
                            </div>
                            <div class="col-12 col-md-5">
                                <?php if( isset( $a->ContactName ) ) { ?>
                                    <b>Representative Name(s):</b> <?php echo $a->ContactName; ?><br>
                                <?php } ?>
                                <?php if( isset( $a->Phone ) ) { ?>
                                    <b>Phone:</b> <?php echo $a->Phone; ?><br>
                                <?php } ?>
                                <?php if( isset( $a->Email ) ) { ?>
                                    <b>Email:</b> <a href="mailto:<?php echo $a->Email; ?>"><?php echo $a->Email; ?></a>
                                <?php } ?>
                            </div>
                            <?php if( isset( $a->Distance ) ) { ?>
                                <div class="col-12 col-md-2">
                                    <b><?php echo round( $a->Distance ); ?></b> miles away
                                </div>    
                            <?php } ?>
                        </div>
                        <?php
                    $i++; }
                    else { ?>
                        <div class="agent py-3 px-0">
                            <?php echo $map['empty_list_message']; ?>
                        </div>
                    <?php }
                    ?>
                </div>
            <?php } ?>
        </div>
    </div>
</div>