<?php
include_once( RAFFLE_PLAY_WOO_DIR_PATH . '/includes/RafflePlayWoo_Includes.php');
    function drp_AuditPage( $settings ){
        rpwt_loading_screen();
      ?>
        
        <div class='wrap'>
            <div class="container-fluid">
                <div class="panel panel-default bmp-pins-new-panel">
                    <div class="panel-heading">                  
                        <h3> <?php esc_html_e('Audit Info', 'raffle-play-woo');?></h3>                  
                    </div>

                    <div class="panel-body">
                        <div class='row bmp-set-row' >
 
                         </div>

                         <div class='row bmp-set-row' >

                         </div>
                    
                    </div> 

                </div> 

            </div> <!-- /container-fluid -->
        </div> <!-- /wrap -->

      <?php  
    }