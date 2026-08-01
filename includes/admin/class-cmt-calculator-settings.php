<?php
/**
 * Tạo và lưu trang cài đặt cho admin
 */
if ( ! defined( 'ABSPATH' ) ) { exit; } // ĐÃ SỬA LỖI Ở ĐÂY

class CMT_Calculator_Settings {

    private $option_group = 'cmt_calculator_settings_group';
    private $option_name = 'cmt_calculator_settings';

    public function register() {
        add_action( 'admin_menu', [ $this, 'add_admin_menu' ] );
        add_action( 'admin_init', [ $this, 'register_settings' ] );
    }

    public function add_admin_menu() {
        add_options_page('CMT Calculator Settings', 'CMT Calculator', 'manage_options', 'cmt_calculator', [ $this, 'render_settings_page' ]);
    }

    public function render_settings_page() {
        ?>
        <div class="wrap">
            <h1>CMT Value Add Calculator Settings</h1>
            <p>Configure the business logic variables for both Premium and Standard brand calculations.</p>
            <form action="options.php" method="post">
                <?php
                settings_fields( $this->option_group );
                do_settings_sections( 'cmt_calculator' );
                submit_button( 'Save Settings' );
                ?>
            </form>
        </div>
        <?php
    }

    public function register_settings() {
        register_setting( $this->option_group, $this->option_name, [ $this, 'sanitize_settings' ] );

        // --- General Section ---
        add_settings_section( 'general_section', 'General Settings', null, 'cmt_calculator' );
        add_settings_field('monthly_operating_days', 'Monthly Operating Days', [$this, 'render_field'], 'cmt_calculator', 'general_section', ['id' => 'monthly_operating_days', 'type' => 'number', 'desc' => 'The number of days per month to base calculations on.']);
        add_settings_field('labour_rate', 'Labour Rate Per Hour ($)', [$this, 'render_field'], 'cmt_calculator', 'general_section', ['id' => 'labour_rate', 'type' => 'number', 'desc' => 'General labour rate used for calculations.']);
        add_settings_field('dealer_margin', 'Dealer Margin (%)', [$this, 'render_field'], 'cmt_calculator', 'general_section', ['id' => 'dealer_margin', 'type' => 'number', 'desc' => 'The percentage of revenue retained by the dealer. (e.g., 30)']);

        // --- Premium Section ---
        add_settings_section( 'premium_section', 'Premium Brand Settings', null, 'cmt_calculator' );
        $this->add_brand_fields('prem', 'premium_section');

        // --- Standard Section ---
        add_settings_section( 'standard_section', 'Standard Brand Settings', null, 'cmt_calculator' );
        $this->add_brand_fields('std', 'standard_section');
    }

    private function add_brand_fields($prefix, $section) {
        $fields = [
            'pdr_quote' => ['label' => 'PDR - # Vehicles Quoted', 'desc' => '%'],
            'pdr_convert' => ['label' => 'PDR - Quotes Converted', 'desc' => '%'],
            'pdr_price' => ['label' => 'PDR - YTD Average RRP', 'desc' => '$'],
            'wheel_quote' => ['label' => 'Wheel - # Vehicles Quoted', 'desc' => '%'],
            'wheel_convert' => ['label' => 'Wheel - Quotes Converted', 'desc' => '%'],
            'wheel_price' => ['label' => 'Wheel - YTD Average RRP', 'desc' => '$'],
            'alignment_quote' => ['label' => 'Alignment - # Vehicles Quoted', 'desc' => '%'],
            'alignment_convert' => ['label' => 'Alignment - Quotes Converted', 'desc' => '%'],
            'alignment_price' => ['label' => 'Alignment - YTD Average RRP', 'desc' => '$'],
            'new_tyre_quote' => ['label' => 'New Tyre - # Vehicles Quoted', 'desc' => '%'],
            'new_tyre_convert' => ['label' => 'New Tyre - Quotes Converted', 'desc' => '%'],
            'new_tyre_price' => ['label' => 'New Tyre - YTD Average RRP', 'desc' => '$'],
            'sub_tier_1_threshold' => ['label' => 'Subscription - Tier 1 Threshold', 'desc' => 'Upper limit for fixed fee (e.g., 600)'],
            'sub_tier_2_threshold' => ['label' => 'Subscription - Tier 2 Threshold', 'desc' => 'Upper limit for tier 1 (e.g., 1000)'],
            'sub_tier_3_threshold' => ['label' => 'Subscription - Tier 3 Threshold', 'desc' => 'Upper limit for tier 2 (e.g., 2000)'],
            'sub_fee_fixed' => ['label' => 'Subscription - Fixed Fee', 'desc' => 'Price in $ (below Tier 1)'],
            'sub_tier_1_rate' => ['label' => 'Subscription - Tier 1 Rate', 'desc' => '$ per scan/order'],
            'sub_tier_2_rate' => ['label' => 'Subscription - Tier 2 Rate', 'desc' => '$ per scan/order'],
            'sub_tier_3_rate' => ['label' => 'Subscription - Tier 3 Rate', 'desc' => '$ per scan/order'],
        ];

        foreach($fields as $key => $data) {
            $field_id = "{$prefix}_{$key}";
            add_settings_field(
                $field_id,
                $data['label'],
                [$this, 'render_field'],
                'cmt_calculator',
                $section,
                ['id' => $field_id, 'type' => 'number', 'desc' => $data['desc']]
            );
        }
    }
    
    public function render_field($args) {
        $options = get_option($this->option_name);
        $value = isset($options[$args['id']]) ? esc_attr($options[$args['id']]) : '';
        echo "<input type='{$args['type']}' step='any' id='{$args['id']}' name='{$this->option_name}[{$args['id']}]' value='{$value}' class='small-text' />";
        if (!empty($args['desc'])) {
             echo "<p class='description'>{$args['desc']}</p>";
        }
    }

    public function sanitize_settings($input) {
        $sanitized_input = [];
        if (is_array($input)) {
            foreach ($input as $key => $value) {
                $sanitized_input[$key] = is_numeric($value) ? $value : sanitize_text_field($value);
            }
        }
        return $sanitized_input;
    }
}