<?php

namespace RafflePlayWoo_Includes;

if( ! defined('ABSPATH') )
    die('No Access to this page');

class RafflePlayWoo_Includes {
    
    static function rpwoo_loading_screen(){
        ?>
        <div class="drp-loader-img" id="drpLoaderImg"></div>
        <?php
    }

    static function rpwoo_create_dropdown( $arr, $id ){
        $result =  "<select name='{$id}' id='{$id}'>";
        
        foreach( $arr as $key=>$value ){
                    
            $result .= "<option value='{$key}'> {$value} </option>";
        }

        $result .= "</select>";

        return $result;
    }

    static function rpwoo_premium_image(){
        echo  "<img class='rpwoo-premium-image' src='".RAFFLE_PLAY_WOO_URL."/images/icons/premium-image-16.png' 
                data-toggle='tooltip' data-placement='right'  title='". esc_html__('Premium Feature', 'raffle-play-woo')."' />";
    }

    static function rpwoo_premium_link(){
        echo " <span style='font-size: 14px; float: right; white-space:nowrap;'><img class='rpwoo-premium-image' src='".RAFFLE_PLAY_WOO_URL."/images/icons/premium-image-16.png' /> 
               <a href='http://tuskcode.com' target='_blank'>"  . esc_html__('Get Premium License', 'raffle-play-woo')." </a> 
               <img class='rpwoo-premium-image' src='".RAFFLE_PLAY_WOO_URL."/images/icons/premium-image-16.png' /> </span> ";
    }
}