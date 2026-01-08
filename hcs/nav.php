<?php 
$top_nav = $args['top_nav'];
$bottom_nav = $args['bottom_nav'];
?>

<nav class="container">
    <div class="row">
        <div class="col-8 col-lg-4 pt-3 pb-3 d-flex justify-content-start align-middle">
            <a class="" href="/hcs/"
            ><img style="width: 100px; height: auto;" class="logo" src="<?php echo get_template_directory_uri(); ?>/dist/images/client-logo.svg" alt="Logo"
            ></a><h4 class="red-text float-start p-4 m-0 px-3" style="line-height: 1;">HEALTH CARE<br>SOLUTIONS</h4>
        </div>
        <div class="col-4 text-end col-lg-8 align-items-center-right">
            <a
                class="d-block d-lg-none"
                data-bs-toggle="offcanvas"
                href="#offcanvasNav"
                role="button"
                aria-controls="offcanvasNav"
                ><i class="bi bi-list"></i
                >
            </a>
            <div class="container d-none d-lg-block">
                <div class="row">
                    <?php if( ! empty( $top_nav ) ) { ?>
                        <div class="col-12 top-row">
                            <ul class="list-group list-group-horizontal">
                                <?php foreach( $top_nav as $a ) { ?>
                                    <li class="nav-item list-group-item">
                                        <a class="nav-link" href="<?php echo $a['link']['url']; ?>"><?php echo $a['link']['title']; ?></a>
                                    </li>
                                <?php } ?>
                            </ul>
                        </div>
                    <?php } ?>
                    <div class="col-12 bottom-row">
                        <ul class="list-group list-group-horizontal">
                            <?php foreach( $bottom_nav as $a ) { ?>
                                <li class="nav-item list-group-item <?php if( is_array( $a['children'] ) ) echo 'dropdown'; ?>">
                                    <a class="nav-link <?php echo $a['class']; ?> <?php if( is_array( $a['children'] ) ) echo 'dropdown-toggle'; ?>" 
                                    
                                    <?php if( is_array( $a['children'] ) ) { ?>
                                        href="<?php echo $a['link']['url']; ?>" role="button" data-bs-toggle="" aria-expanded="false" 
                                    <?php } else { ?>
                                        href="<?php echo $a['link']['url']; ?>"
                                    <?php } ?>
                                    
                                    ><?php echo $a['link']['title']; ?></a>
                                    
                                    <?php if( is_array( $a['children'] ) ) { ?>
                                    <ul class="dropdown-menu">
                                        <?php foreach( $a['children'] as $child ) {?>
                                            <li>
                                                <a class="dropdown-item" href="<?php echo $child['link']['url']; ?>"><?php echo $child['link']['title']; ?></a>
                                            </li>
                                        <?php } ?>
                                        
                                    </ul>
                                    <?php } ?>
                                </li>
                            <?php } ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</nav>