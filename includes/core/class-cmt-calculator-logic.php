<?php
/**
 * Lớp chứa logic tính toán cốt lõi cho calculator
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

class CMT_Calculator_Logic {

    private $all_settings;

    public function __construct() {
        $this->all_settings = get_option('cmt_calculator_settings');
    }

    public function calculate( $inputs, $type = 'premium' ) {
        $prefix = ($type === 'standard') ? 'std_' : 'prem_';
        $settings = [];
        if (!empty($this->all_settings)) {
            foreach ($this->all_settings as $key => $value) {
                if (strpos($key, $prefix) === 0) {
                    $settings[str_replace($prefix, '', $key)] = $value;
                }
            }
        }
        
        // --- LẤY CÁC HẰNG SỐ CHUNG ---
        $monthly_operating_days = (isset($this->all_settings['monthly_operating_days']) && is_numeric($this->all_settings['monthly_operating_days'])) ? (int)$this->all_settings['monthly_operating_days'] : 21;
        $labour_rate = (isset($this->all_settings['labour_rate']) && is_numeric($this->all_settings['labour_rate'])) ? (float)$this->all_settings['labour_rate'] : 50;
        $dealer_margin = (isset($this->all_settings['dealer_margin']) && is_numeric($this->all_settings['dealer_margin'])) ? (float)$this->all_settings['dealer_margin'] / 100 : 0.3;

        // --- GÁN INPUTS VÀO CÁC BIẾN ---
        $daily_orders = (int) $inputs['daily_orders'];
        $damage_spend = (float) $inputs['damage_spend'];
        $labour_minutes = (int) $inputs['labour_minutes'];
        $pdr_enabled = $inputs['pdr_enabled'] === 'YES';
        $wheel_repair_enabled = $inputs['wheel_repair_enabled'] === 'YES';
        $tyre_alignment_enabled = $inputs['tire_alignment_enabled'] === 'YES';
        $new_tyre_enabled = $inputs['new_tire_enabled'] === 'YES';

        // --- 1. TÍNH PHÍ ĐĂNG KÝ (LOGIC LŨY TIẾN MỚI) ---
        $avg_monthly_orders = $daily_orders * $monthly_operating_days;
        
        $tier1_limit = (int)$settings['sub_tier_1_threshold'];   // e.g., 600
        $tier2_limit = (int)$settings['sub_tier_2_threshold'];   // e.g., 1000
        $tier3_limit = (int)$settings['sub_tier_3_threshold'];   // e.g., 2000

        $fixed_fee   = (float)$settings['sub_fee_fixed'];
        $tier1_rate  = (float)$settings['sub_tier_1_rate'];
        $tier2_rate  = (float)$settings['sub_tier_2_rate'];
        $tier3_rate  = (float)$settings['sub_tier_3_rate'];

        $additional_scans_cost = 0;

        if ($avg_monthly_orders > $tier1_limit) {
            $overs_tier1 = min($avg_monthly_orders, $tier2_limit) - $tier1_limit;
            if ($overs_tier1 > 0) {
                 $additional_scans_cost += $overs_tier1 * $tier1_rate;
            }
        }
        if ($avg_monthly_orders > $tier2_limit) {
            $overs_tier2 = min($avg_monthly_orders, $tier3_limit) - $tier2_limit;
            if ($overs_tier2 > 0) {
                $additional_scans_cost += $overs_tier2 * $tier2_rate;
            }
        }
        if ($avg_monthly_orders > $tier3_limit) {
            $overs_tier3 = $avg_monthly_orders - $tier3_limit;
             if ($overs_tier3 > 0) {
                $additional_scans_cost += $overs_tier3 * $tier3_rate;
            }
        }
        
        $monthly_subscription = $fixed_fee + $additional_scans_cost;

        // --- 2. TÍNH DOANH THU ---
        $pdr_revenue_full = $pdr_enabled ? ((($daily_orders * ((float)$settings['pdr_quote']/100) * ((float)$settings['pdr_convert']/100) * (float)$settings['pdr_price']) * $monthly_operating_days)) : 0;
        $wheel_repair_revenue_full = $wheel_repair_enabled ? ((($daily_orders * ((float)$settings['wheel_quote']/100) * ((float)$settings['wheel_convert']/100) * (float)$settings['wheel_price']) * $monthly_operating_days)) : 0;
        $alignment_revenue_full = $tyre_alignment_enabled ? ((($daily_orders * ((float)$settings['alignment_quote']/100) * ((float)$settings['alignment_convert']/100) * (float)$settings['alignment_price']) * $monthly_operating_days)) : 0;
        $new_tyre_revenue_full = $new_tyre_enabled ? ((($daily_orders * ((float)$settings['new_tyre_quote']/100) * ((float)$settings['new_tyre_convert']/100) * (float)$settings['new_tyre_price']) * $monthly_operating_days)) : 0;
        $tyres_revenue_full = $alignment_revenue_full + $new_tyre_revenue_full;
        
        $pdr_revenue_margin = $pdr_revenue_full * $dealer_margin;
        $wheel_repair_revenue_margin = $wheel_repair_revenue_full * $dealer_margin;
        $tyres_revenue_margin = $tyres_revenue_full * $dealer_margin;

        $total_revenue_full = $pdr_revenue_full + $wheel_repair_revenue_full + $tyres_revenue_full;
        $total_revenue_margin = $pdr_revenue_margin + $wheel_repair_revenue_margin + $tyres_revenue_margin;

        // --- 3. TÍNH TIẾT KIỆM CHI PHÍ ---
        $damage_claims_saving = $damage_spend;
        $labour_saving = ((($labour_minutes / 60) * $daily_orders) * $monthly_operating_days) * $labour_rate;
        $total_cost_saving = $damage_claims_saving + $labour_saving;

        // --- 4. TÍNH ROI ---
        $total_gain     = $total_revenue_margin + $total_cost_saving;
        $roi_value      = $total_gain - $monthly_subscription;
        $roi_percentage = ( $monthly_subscription > 0 ) ? ( $roi_value / $monthly_subscription ) * 100 : 0;

        // --- 5. TRẢ VỀ KẾT QUẢ ---
        return [
            'pdr_revenue_full' => round($pdr_revenue_full),
            'pdr_revenue_margin' => round($pdr_revenue_margin),
            'wheel_repair_revenue_full' => round($wheel_repair_revenue_full),
            'wheel_repair_revenue_margin' => round($wheel_repair_revenue_margin),
            'tyres_revenue_full' => round($tyres_revenue_full),
            'tyres_revenue_margin' => round($tyres_revenue_margin),
            'total_revenue_full' => round($total_revenue_full),
            'total_revenue_margin' => round($total_revenue_margin),

            'damage_claims_saving' => round($damage_claims_saving),
            'labour_saving' => round($labour_saving),
            'total_cost_saving' => round($total_cost_saving),
            
            'subscription_fee' => round($fixed_fee),
            'additional_scans_cost' => round($additional_scans_cost),
            'total_monthly_subscription' => round($monthly_subscription),
            
            'roi_value' => round($roi_value),
            'roi_percentage' => round($roi_percentage),
            
            'chart_data' => [
                'revenue' => [
                    'pdr'    => round($pdr_revenue_margin),
                    'wheels' => round($wheel_repair_revenue_margin),
                    'tires'  => round($tyres_revenue_margin),
                ],
                'subscription' => round($monthly_subscription),
            ],
        ];
    }
}