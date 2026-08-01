<?php
/**
 * Chạy khi plugin được kích hoạt. Đặt các giá trị mặc định.
 */
class CMT_Calculator_Activator {
    public static function activate() {
        if ( false === get_option('cmt_calculator_settings') ) {
            $defaults = [
                // --- General Settings ---
                'monthly_operating_days' => '21',
                'labour_rate' => '50',
                'dealer_margin' => '30',

                // --- Premium Defaults ---
                'prem_pdr_quote' => '80',
                'prem_pdr_convert' => '20',
                'prem_pdr_price' => '400',
                'prem_wheel_quote' => '60',
                'prem_wheel_convert' => '15',
                'prem_wheel_price' => '660',
                'prem_alignment_quote' => '60',
                'prem_alignment_convert' => '50',
                'prem_alignment_price' => '80',
                'prem_new_tyre_quote' => '30',
                'prem_new_tyre_convert' => '20',
                'prem_new_tyre_price' => '180',
                'prem_sub_tier_1_threshold' => '600',
                'prem_sub_tier_2_threshold' => '1000',
                'prem_sub_tier_3_threshold' => '2000',
                'prem_sub_fee_fixed' => '3000',
                'prem_sub_tier_1_rate' => '5',
                'prem_sub_tier_2_rate' => '4',
                'prem_sub_tier_3_rate' => '3',

                // --- Standard Defaults ---
                'std_pdr_quote' => '80',
                'std_pdr_convert' => '15',
                'std_pdr_price' => '300',
                'std_wheel_quote' => '40',
                'std_wheel_convert' => '10',
                'std_wheel_price' => '600',
                'std_alignment_quote' => '60',
                'std_alignment_convert' => '50',
                'std_alignment_price' => '80',
                'std_new_tyre_quote' => '30',
                'std_new_tyre_convert' => '20',
                'std_new_tyre_price' => '180',
                'std_sub_tier_1_threshold' => '600',
                'std_sub_tier_2_threshold' => '1000',
                'std_sub_tier_3_threshold' => '2000',
                'std_sub_fee_fixed' => '3000',
                'std_sub_tier_1_rate' => '5',
                'std_sub_tier_2_rate' => '4',
                'std_sub_tier_3_rate' => '3',
            ];
            update_option('cmt_calculator_settings', $defaults);
        }
    }
}