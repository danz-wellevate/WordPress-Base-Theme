<?php
/**
 * Explore Pricing Block Template
 *
 * @package SDEV
 * @subpackage SDEV WP
 * @since SDEV WP Theme 2.0
 */  

    // Support custom "anchor" values.
    $anchor = '';
    if ( ! empty( $block['anchor'] ) ) {
        $anchor = 'id="' . esc_attr( $block['anchor'] ) . '" ';
    }

    // Get acf fields value and set default
    $theme = get_field('theme') ?: 'light';
    $background = get_field('background_color') ?: '#FFFFFF';
    $content = get_field('content');

    $epHeadline = get_field('explore_pricing_headline');
    $epSubheader = get_field('explore_pricing_subheader');

    // Create class attribute allowing for custom "className" and "align" values.
    $class_name = 'block--custom-layout__explore-pricing';
    if ( ! empty( $block['className'] ) ) {
        $class_name .= ' ' . $block['className'];
    }
    if ( ! empty( $block['align'] ) ) {
        $class_name .= ' align' . $block['align'];
    }

    $class_name .= ' block-theme-'.$theme;

    // Show preview image in preview mode
    if(get_field('preview_image')) :

        echo '<img src="'.\SDEV\Utils::getThemeResourcePath('src/views/blocks/').get_field('preview_image').'" style="width: 100%;" />';

    else :
?>

    <div class="block--custom-layout <?= $class_name ?>" <?= $anchor ?> >
        <div class="container">
            
            <div class="inner-container">

                <!-- Desktop-->
                <div class="col desktop">
                    <div class="headlines ">
                        <h2 class="heading"><?php echo $epHeadline; ?></h2>
                        <p class="descriptor"><?= $epSubheader ?></p>

                        <div class="count-wrapper fadeIn">
                            <div class="count-item" data-target="content1" >
                                <div class="number">
                                    <p>1</p>
                                </div>
                                <div class="text-container">
                                    <p>Choose your service</p>
                                </div>
                            </div>
                            <div class="count-item"  data-target="content2">
                                <div class="number">
                                    <p>2</p>
                                </div>
                                <div class="text-container">
                                    <p>We estimate the complexity</p>
                                </div>
                            </div>
                            <div class="count-item"  data-target="content3">
                                <div class="number">
                                    <p>3</p>
                                </div>
                                <div class="text-container">
                                    <p>You define the speed</p>
                                </div>
                            </div>
                            <div class="count-item"  data-target="content4">
                                <div class="number">
                                    <p>4</p>
                                </div>
                                <div class="text-container">
                                    <p>Payment Options</p>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
                
                <!-- Content Desktop-->
                <div class="col desktop fadeIn">

                    <!-- First Content -->
                    <div class="price-content" id="content1">
                        <div class="white-container-row">
                            <p>
                                <a href="#">
                                    See comprehensive pricing list
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="15" viewBox="0 0 18 15" fill="none">
                                        <path d="M10.8374 0.950195L9.6124 2.1752L14.5124 7.0752H0.337402V8.8252H14.5124L9.6124 13.7252L10.8374 14.9502L17.8374 7.9502L10.8374 0.950195Z" fill="black"/>
                                    </svg>
                                </a>
                            </p>
                        </div>

                        <div class="row-container-row">
                            <div class="content-header-row ">
                                <p><strong>Wellevate </strong> Advise</p>
                            </div>
                            <div class="content-wrapper-row">
                                <div class="content-item">
                                    <p>SWOT Analysis</p>
                                </div>
                                <div class="content-item">
                                    <p>Commercial Strategy</p>
                                </div>
                                <div class="content-item">
                                    <p>Brand Identity</p>
                                </div>
                            </div>
                        </div>

                        <div class="row-container-row">
                            <div class="content-header-row">
                                <p><strong>Wellevate </strong> Engage</p>
                            </div>
                            <div class="content-wrapper-row">
                                <div class="content-item">
                                    <p>Content Calendar Development</p>
                                </div>
                                <div class="content-item">
                                    <p>Content Creation</p>
                                </div>
                                <div class="content-item">
                                    <p>Content Publishing</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Second Content -->
                    <div class="price-content" id="content2">
                        <div class ="text-container" >
                            <p class="header">Pricing by Complexity</p>
                            <p class="descriptor">Price depends on complexity of the request</p>
                        </div>
                      

                       <table>
                            <tr>
                                <th>Complexity</th>
                                <th>Credit Multiplier​</th>
                            </tr>
                            <tr>
                                <td>Complex</td>
                                <td>2x credits per service</td>
                            </tr>
                            <tr>
                                <td>Standard​</td>
                                <td>1.0x credits (normal pricing)</td>
                            </tr>
                            <tr>
                                <td>Simple</td>
                                <td>0.5x credits per service​</td>
                            </tr>
                        </table>
                    </div>

                    <!-- Third Content -->
                    <div class="price-content" id="content3">
                        <div class ="text-container" >
                            <p class="header">Pricing by Speed</p>
                            <p class="descriptor">Clients choose between speed and cost​</p>
                        </div>
                      

                       <table>
                            <tr>
                                <th>Turnaround Time​</th>
                                <th>Delivery</th>
                                <th>Credit Multiplier​</th>
                            </tr>
                            <tr>
                                <td>Express (24h)</td>
                                <td>Fastest</td>
                                <td>1.2x credits </br> per service​</td>
                            </tr>
                            <tr>
                                <td>Standard​ (48h)</td>
                                <td>Balanced</td>
                                <td>1.0x credits </br> (normal pricing)​​</td>
                            </tr>
                            <tr>
                                <td>Economy​ (72h)</td>
                                <td>Most Affordable</td>
                                <td>0.8x credits </br> per service​</td>
                            </tr>
                        </table>
                    </div>

                     <!-- Fourth Content -->
                    <div class="price-content" id="content4">
                        <div class="card">
                            <svg xmlns="http://www.w3.org/2000/svg" width="70" height="51" viewBox="0 0 70 51" fill="none">
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M39.9519 29.5461C37.5812 29.5461 35.5704 28.7223 33.9242 27.0752C32.283 25.4277 31.46 23.4153 31.46 21.0381C31.46 18.6594 32.283 16.647 33.9242 15.0005C35.5704 13.3535 37.5812 12.5302 39.9519 12.5302C42.3274 12.5302 44.3383 13.3535 45.9795 15.0005C47.6257 16.647 48.4487 18.6594 48.4487 21.0381C48.4487 23.4153 47.6257 25.4277 45.9795 27.0752C44.3383 28.7223 42.3274 29.5461 39.9519 29.5461ZM15.0577 41.3257C13.7269 41.3257 12.5786 40.8411 11.6126 39.8708C10.6417 38.901 10.1587 37.7495 10.1587 36.4168V5.65792C10.1587 4.32525 10.6417 3.17377 11.6126 2.20397C12.5786 1.23466 13.7269 0.75 15.0577 0.75H64.851C66.1817 0.75 67.3301 1.23466 68.2961 2.20397C69.267 3.17377 69.75 4.32525 69.75 5.65792V36.4168C69.75 37.7495 69.267 38.901 68.2961 39.8708C67.3301 40.8411 66.1817 41.3257 64.851 41.3257H15.0577ZM21.3957 37.4639H58.5128C58.5128 35.4089 59.2325 33.6629 60.6667 32.2257C62.1058 30.7881 63.8505 30.0693 65.8958 30.0693V12.0059C63.8455 12.0059 62.1009 11.2856 60.6667 9.84554C59.2275 8.40494 58.5128 6.6604 58.5128 4.6109H21.3957C21.3957 6.66585 20.6762 8.41189 19.242 9.85001C17.8029 11.2871 16.0581 12.0059 14.0127 12.0059V30.0693C16.068 30.0693 17.8078 30.7896 19.2469 32.2302C20.6812 33.6703 21.3957 35.4148 21.3957 37.4639ZM59.6218 50.75H5.64897C4.31826 50.75 3.1699 50.2653 2.2039 49.295C1.23298 48.3252 0.75 47.1738 0.75 45.8411V10.8941H4.60418V45.8411C4.60418 46.103 4.71256 46.3431 4.92942 46.5614C5.1512 46.7792 5.38776 46.8881 5.64897 46.8881H59.6218V50.75ZM15.0577 37.4639H14.0127V4.6109C14.0127 4.6109 14.0127 4.63978 14.0127 4.73928C14.0127 4.83878 14.0127 4.95792 14.0127 4.95792C14.0127 5.20545 14.0127 5.37475 14.0127 5.65792V36.4168C14.0127 36.701 14.0127 37.4639 14.0127 37.4639C14.0127 37.4639 14.7767 37.4639 15.0577 37.4639Z" fill="#868686"/>
                            </svg>
                            <p class="header">Option 1</p>
                            <p class="descriptor">Pay for the required service only</p> 
                        </div>
                        <div class="line"></div>
                        <div class="card">
                            <svg xmlns="http://www.w3.org/2000/svg" width="60" height="51" viewBox="0 0 60 51" fill="none">
                                <path d="M4.2745 43.4216V18.993V20.6386V3.78405V43.4216ZM47.9967 50.25L37.9665 40.1896C37.3455 39.5544 36.8953 38.8834 36.6468 38.1735C36.3829 37.4667 36.2587 36.7521 36.2587 36.0328C36.2587 34.4931 36.8022 33.123 37.889 31.9258C38.9914 30.7286 40.3887 30.1307 42.1121 30.1307C43.4629 30.1307 44.5186 30.4421 45.2949 31.0664C46.0557 31.6907 46.9719 32.5252 47.9967 33.5667C48.9748 32.589 49.8597 31.7717 50.6361 31.1147C51.4279 30.4577 52.5147 30.1307 53.8965 30.1307C55.6665 30.1307 57.095 30.7364 58.1507 31.9507C59.2221 33.1635 59.75 34.5413 59.75 36.0826C59.75 36.8003 59.6102 37.518 59.3308 38.2373C59.0513 38.9566 58.6166 39.6073 58.0421 40.1896L47.9967 50.25ZM4.2745 12.9259H56.2255V4.73998C56.2255 4.50178 56.1324 4.28226 55.9306 4.08142C55.7287 3.88214 55.5113 3.78405 55.2784 3.78405H5.22159C4.98869 3.78405 4.77135 3.88214 4.56951 4.08142C4.36767 4.28226 4.2745 4.50178 4.2745 4.73998V12.9259ZM27.9366 46.9557H5.22159C4.01053 46.9557 2.9547 46.512 2.0697 45.6261C1.1847 44.7403 0.75 43.6863 0.75 42.4657V4.73998C0.75 3.5194 1.1847 2.46541 2.0697 1.57956C2.9547 0.69371 4.01053 0.25 5.22159 0.25H55.2784C56.4895 0.25 57.5453 0.69371 58.4303 1.57956C59.3153 2.46541 59.75 3.5194 59.75 4.73998V22.5785C58.0576 21.4419 56.2255 20.5592 54.2381 19.9318C52.2662 19.3059 50.1859 18.993 47.9967 18.993C46.3509 18.993 44.7361 19.172 43.1525 19.5301C41.5688 19.8897 40.0627 20.4066 38.6343 21.0807H4.2745V42.4657C4.2745 42.7039 4.36767 42.9234 4.56951 43.1243C4.77135 43.3236 4.98869 43.4216 5.22159 43.4216H27.1292C27.2068 44.0444 27.3155 44.6531 27.4552 45.2447C27.5949 45.8394 27.7503 46.4092 27.9366 46.9557Z" fill="#868686"/>
                            </svg>
                            <p class="header">Option 2</p>
                            <p class="descriptor">Buy more credits and profit from volume discounts</p> 
                        </div>
                    </div>

                </div>    

                <!-- Mobile-->
                <div class="col mobile">
                    <div class="headlines">
                        <h2 class="heading fadeIn"><?php echo $epHeadline; ?></h2>
                        <p class="descriptor fadeIn"><?= $epSubheader ?></p>

                        <div class="count-wrapper mobile fadeIn ">
                            <!-- First Item -->
                            <div class="item-mobile">
                                <div class="count-item-mobile"> 
                                    <div class="number">
                                        <p>1</p>
                                    </div>
                                    <div class="text-container">
                                        <p>Choose your service</p>
                                    </div>
                                </div>
            
                                <div class="price-content-mobile fadeIn">
                                    <div class="white-container-row">
                                        <p>
                                            <a href="#">
                                                See comprehensive pricing list
                                            </a>

                                        <svg xmlns="http://www.w3.org/2000/svg" width="6" height="10" viewBox="0 0 6 10" fill="none">
                                            <path d="M5.92518 4.82844L0.917496 0.0710594C0.817765 -0.0236865 0.656064 -0.0236865 0.556368 0.0710594L0.0748068 0.52855C0.0268992 0.574031 0 0.63575 0 0.700089C0 0.764428 0.0268992 0.826147 0.0748068 0.871628L4.4204 4.99998L0.0748068 9.12836C0.0268992 9.17384 0 9.23556 0 9.2999C0 9.36424 0.0268992 9.42596 0.0748068 9.47144L0.556368 9.92893C0.606216 9.97629 0.671591 10 0.736932 10C0.802272 10 0.867647 9.97632 0.917496 9.92893L5.92518 5.17155C6.02494 5.07681 6.02494 4.92319 5.92518 4.82844Z" fill="#231F20"/>
                                        </svg>
                                        </p>
                                    </div>

                                    <div class="row-container-row">
                                        <div class="content-header-row">
                                            <p><strong>Wellevate </strong> Advise</p>
                                        </div>
                                        <div class="content-wrapper-row">
                                            <div class="content-item">
                                                <p>SWOT Analysis</p>
                                            </div>
                                            <div class="content-item">
                                                <p>Commercial Strategy</p>
                                            </div>
                                            <div class="content-item">
                                                <p>Brand Identity</p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row-container-row">
                                        <div class="content-header-row">
                                            <p><strong>Wellevate </strong> Engage</p>
                                        </div>
                                        <div class="content-wrapper-row">
                                            <div class="content-item">
                                                <p>Content Calendar Development</p>
                                            </div>
                                            <div class="content-item">
                                                <p>Content Creation</p>
                                            </div>
                                            <div class="content-item">
                                                <p>Content Publishing</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Second Item -->
                            <div class="item-mobile">
                                <div class="count-item-mobile"> 
                                    <div class="number">
                                        <p>2</p>
                                    </div>
                                    <div class="text-container">
                                        <p>We estimate the complexity</p>
                                    </div>
                                </div>
        
                                <div class="price-content-mobile">

                                    <div class ="text-container" >
                                        <p class="header">Pricing by Complexity</p>
                                        <p class="descriptor">Price depends on complexity of the request</p>
                                    </div>
                            
                                    <table>
                                        <tr>
                                            <th>Complexity</th>
                                            <th>Credit Multiplier​</th>
                                        </tr>
                                        <tr>
                                            <td>Complex</td>
                                            <td>2x credits per service</td>
                                        </tr>
                                        <tr>
                                            <td>Standard​</td>
                                            <td>1.0x credits (normal pricing)</td>
                                        </tr>
                                        <tr>
                                            <td>Simple</td>
                                            <td>0.5x credits per service​</td>
                                        </tr>
                                    </table>

                                </div>
                            </div>

                            <!-- Third Item -->
                            <div class="item-mobile">
                                <div class="count-item-mobile"> 
                                    <div class="number">
                                        <p>3</p>
                                    </div>
                                    <div class="text-container">
                                        <p>You define the speed</p>
                                    </div>
                                </div>
        
                                <div class="price-content-mobile">
                                    <div class ="text-container" >
                                        <p class="header">Pricing by Speed</p>
                                        <p class="descriptor">Clients choose between speed and cost​</p>
                                    </div>
                            
                                    <table>
                                        <tr>
                                            <th>Turnaround Time​</th>
                                            <th>Delivery</th>
                                            <th>Credit Multiplier​</th>
                                        </tr>
                                        <tr>
                                            <td>Express (24h)</td>
                                            <td>Fastest</td>
                                            <td>1.2x credits </br> per service​</td>
                                        </tr>
                                        <tr>
                                            <td>Standard​ (48h)</td>
                                            <td>Balanced</td>
                                            <td>1.0x credits </br> (normal pricing)​​</td>
                                        </tr>
                                        <tr>
                                            <td>Economy​ (72h)</td>
                                            <td>Most Affordable</td>
                                            <td>0.8x credits </br> per service​</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>

                            <!-- Fourth Item -->
                            <div class="item-mobile">
                                <div class="count-item-mobile"> 
                                    <div class="number">
                                        <p>4</p>
                                    </div>
                                    <div class="text-container">
                                        <p>Payment Options</p>
                                    </div>
                                </div>
        
                                <div class="price-content-mobile" style="flex-direction: row;">
                                    <div class="card">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="28" height="20" viewBox="0 0 28 20" fill="none">
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M15.908 11.5184C14.946 11.5184 14.13 11.1889 13.462 10.5301C12.796 9.87109 12.462 9.06614 12.462 8.11525C12.462 7.16376 12.796 6.35881 13.462 5.7002C14.13 5.04139 14.946 4.71208 15.908 4.71208C16.872 4.71208 17.688 5.04139 18.354 5.7002C19.022 6.35881 19.356 7.16376 19.356 8.11525C19.356 9.06614 19.022 9.87109 18.354 10.5301C17.688 11.1889 16.872 11.5184 15.908 11.5184ZM5.80601 16.2303C5.26601 16.2303 4.80001 16.0364 4.40801 15.6483C4.01401 15.2604 3.81802 14.7998 3.81802 14.2667V1.96317C3.81802 1.4301 4.01401 0.969507 4.40801 0.581586C4.80001 0.193864 5.26601 0 5.80601 0H26.012C26.552 0 27.018 0.193864 27.41 0.581586C27.804 0.969507 28 1.4301 28 1.96317V14.2667C28 14.7998 27.804 15.2604 27.41 15.6483C27.018 16.0364 26.552 16.2303 26.012 16.2303H5.80601ZM8.37798 14.6855H23.44C23.44 13.8636 23.732 13.1651 24.314 12.5903C24.898 12.0152 25.606 11.7277 26.436 11.7277V4.50238C25.604 4.50238 24.896 4.21425 24.314 3.63822C23.73 3.06198 23.44 2.36416 23.44 1.54436H8.37798C8.37798 2.36634 8.086 3.06476 7.504 3.64C6.92 4.21486 6.21198 4.50238 5.38198 4.50238V11.7277C6.21598 11.7277 6.92201 12.0158 7.50601 12.5921C8.08801 13.1681 8.37798 13.8659 8.37798 14.6855ZM23.89 20H1.98799C1.44799 20 0.98199 19.8061 0.58999 19.418C0.19599 19.0301 0 18.5695 0 18.0364V4.05763H1.56401V18.0364C1.56401 18.1412 1.608 18.2372 1.696 18.3246C1.786 18.4117 1.88199 18.4552 1.98799 18.4552H23.89V20ZM5.80601 14.6855H5.38198V1.54436C5.38198 1.54436 5.38198 1.55591 5.38198 1.59571C5.38198 1.63551 5.38198 1.68317 5.38198 1.68317C5.38198 1.78218 5.38198 1.8499 5.38198 1.96317V14.2667C5.38198 14.3804 5.38198 14.6855 5.38198 14.6855C5.38198 14.6855 5.69201 14.6855 5.80601 14.6855Z" fill="#868686"/>
                                        </svg>
                                        <p class="header">Option 1</p>
                                        <p class="descriptor">Pay for the required service only</p> 
                                    </div>
                                    <div class="line"></div>
                                    <div class="card">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="20" viewBox="0 0 24 20" fill="none">
                                            <path d="M1.4337 17.2687V7.4972V8.15544V1.41362V17.2687ZM19.219 20L15.1389 15.9758C14.8863 15.7218 14.7032 15.4534 14.6021 15.1694C14.4947 14.8867 14.4442 14.6008 14.4442 14.3131C14.4442 13.6972 14.6653 13.1492 15.1074 12.6703C15.5558 12.1914 16.1242 11.9523 16.8253 11.9523C17.3747 11.9523 17.8042 12.0769 18.12 12.3266C18.4294 12.5763 18.8021 12.9101 19.219 13.3267C19.6169 12.9356 19.9768 12.6087 20.2926 12.3459C20.6147 12.0831 21.0568 11.9523 21.6189 11.9523C22.3389 11.9523 22.92 12.1945 23.3495 12.6803C23.7852 13.1654 24 13.7165 24 14.333C24 14.6201 23.9431 14.9072 23.8295 15.1949C23.7158 15.4826 23.539 15.7429 23.3053 15.9758L19.219 20ZM1.4337 5.07037H22.5663V1.79599C22.5663 1.70071 22.5284 1.6129 22.4463 1.53257C22.3642 1.45286 22.2758 1.41362 22.181 1.41362H1.81895C1.72421 1.41362 1.6358 1.45286 1.5537 1.53257C1.47159 1.6129 1.4337 1.70071 1.4337 1.79599V5.07037ZM11.059 18.6823H1.81895C1.32632 18.6823 0.896827 18.5048 0.536827 18.1505C0.176827 17.7961 0 17.3745 0 16.8863V1.79599C0 1.30776 0.176827 0.886165 0.536827 0.531825C0.896827 0.177484 1.32632 0 1.81895 0H22.181C22.6737 0 23.1032 0.177484 23.4632 0.531825C23.8232 0.886165 24 1.30776 24 1.79599V8.93138C23.3116 8.47678 22.5663 8.12368 21.7579 7.87271C20.9558 7.62237 20.1095 7.4972 19.219 7.4972C18.5495 7.4972 17.8927 7.56882 17.2485 7.71205C16.6042 7.8559 15.9916 8.06265 15.4105 8.3323H1.4337V16.8863C1.4337 16.9816 1.47159 17.0694 1.5537 17.1497C1.6358 17.2294 1.72421 17.2687 1.81895 17.2687H10.7305C10.7621 17.5178 10.8063 17.7612 10.8631 17.9979C10.92 18.2358 10.9832 18.4637 11.059 18.6823Z" fill="#868686"/>
                                        </svg>
                                        <p class="header">Option 2</p>
                                        <p class="descriptor">Buy more credits and profit from volume discounts</p> 
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

              
                </div>

                          <div class="cta-container">
                            <?php 
                                $epServicesLink = get_field('explore_pricing_cta_link');
                                $link_url =  $epServicesLink['url'];
                                $link_title =  $epServicesLink['title'];
                                $link_target =  $epServicesLink['target'] ?  $epServicesLink['target'] : '_self';

                                if( $epServicesLink ): ?>

                                    <div class="cta-wrapper">
                                        <a href="<?php echo esc_url( $link_url ); ?>" target="<?php echo esc_attr( $link_target ); ?>" class="cta-link-content btn-arrow">
                                            <?= $link_title; ?>

                                            <div class="svg-container">
                                                <div class="svg-rotate">
                                                    <div class="icon">
                                                        <svg width="28" height="27" viewBox="0 0 28 27" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <path id="arrow_outward" d="M0.738714 15.023L0.738713 11.977L21.6256 11.977L12.27 2.62145L14.4457 0.445736L27.5 13.5L14.4457 26.5543L12.27 24.3786L21.6256 15.023H0.738714Z" fill="#0037FF"/>
                                                        </svg>
                                                    </div>
                                                    <!-- <div class="icon">
                                                        <svg width="28" height="27" viewBox="0 0 28 27" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <path id="arrow_outward" d="M0.738714 15.023L0.738713 11.977L21.6256 11.977L12.27 2.62145L14.4457 0.445736L27.5 13.5L14.4457 26.5543L12.27 24.3786L21.6256 15.023H0.738714Z" fill="#1C1B1F"/>
                                                        </svg>
                                                    </div> -->
                                                
                                                </div>

                                            </div>
                                        </a>
                                    </div>
                            <?php endif; ?>
                        </div>
            </div>

        </div>            
    </div>
<?php endif; ?>