<?php
namespace W_RafflePlayWoo_Releases;

if( ! defined('ABSPATH') )
    die('No Access to this page');
   
class W_RafflePlayWoo_Releases{

    public static function drp_ReleasesPage( $settings = null ){             
        ?>     
        <div class='wrap'>
            <div class="container-fluid">           
                    <h3 class='h3'> <?php esc_html_e('Release Notes', 'raffle-play-woo'); ?></h3>
                <div class="row bmp-set-row">
                    <div class="col-3">
                        <div class="nav flex-column nav-pills" id="v-pills-tab" role="tablist" aria-orientation="vertical">

                            <a class="nav-link active"  id="v-pills-release22-tab" 
                                data-toggle="pill" href="#v-pills-release22" role="tab" 
                                aria-controls="v-pills-release22" aria-selected="false">
                                <?php esc_html_e('Release 2.2',  'raffle-play-woo' ); ?>
                            </a>

                        </div>
                    </div>

                    <div class="col-9">

                        <div class="tab-content div-container-right" id="v-pills-release22">                                       

                            <!-- Installation tab -->
                            <div class="tab-pane active fade show " id="v-pills-release22" role="tabpanel"
                             aria-labelledby="v-pills-release22-tab">     
                                <?php
                                    include_once( RAFFLE_PLAY_WOO_DIR_PATH . '/includes/releases/RafflePlayWoo_Release_22.php');
                                ?>
                            </div>


                        </div>


                    </div>


                </div>

            </div> <!-- /container-fluid -->
        </div> <!-- /wrap -->
        
      <?php  
    }
}