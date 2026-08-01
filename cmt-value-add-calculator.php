<?php
/**
 * Plugin Name:       CMT Value Add Calculator
 * Plugin URI:        https://example.test/
 * Description:       An interactive business model to help understand individual ROI with shortcode [value_add_calculator]
 * Version:           3.0.4
 * Author:            Sang Huynh Xuan
 * Author URI:        https://example.test
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       cmt-calculator
 * Domain Path:       /languages
 */

// Chặn truy cập trực tiếp vào file
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Định nghĩa các hằng số chính của plugin để dễ dàng sử dụng lại
define( 'CMT_CALCULATOR_VERSION', '3.0.4' );
define( 'CMT_CALCULATOR_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'CMT_CALCULATOR_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

/**
 * Nạp các file cần thiết và đăng ký các hook kích hoạt/vô hiệu hóa.
 */
require_once CMT_CALCULATOR_PLUGIN_DIR . 'includes/core/class-cmt-calculator-activator.php';
require_once CMT_CALCULATOR_PLUGIN_DIR . 'includes/core/class-cmt-calculator-deactivator.php';
register_activation_hook( __FILE__, [ 'CMT_Calculator_Activator', 'activate' ] );
register_deactivation_hook( __FILE__, [ 'CMT_Calculator_Deactivator', 'deactivate' ] );

/**
 * Lớp chính của plugin, đóng vai trò là bộ điều khiển trung tâm.
 */
final class CMT_Value_Add_Calculator {

    /**
     * @var CMT_Value_Add_Calculator Thể hiện duy nhất của lớp này (Singleton Pattern)
     */
    private static $instance = null;

    /**
     * Đảm bảo chỉ có một thể hiện của lớp được tạo ra.
     *
     * @return CMT_Value_Add_Calculator - Thể hiện của lớp.
     */
    public static function instance() {
        if ( is_null( self::$instance ) ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Constructor của plugin.
     * Private để ngăn chặn việc tạo thể hiện mới từ bên ngoài.
     */
    private function __construct() {
        $this->load_dependencies();
        $this->initialize_handlers();
    }

    /**
     * Nạp tất cả các file lớp cần thiết cho plugin hoạt động.
     */
    private function load_dependencies() {
        // Core Logic
        require_once CMT_CALCULATOR_PLUGIN_DIR . 'includes/core/class-cmt-calculator-logic.php';
        // Admin functionality
        require_once CMT_CALCULATOR_PLUGIN_DIR . 'includes/admin/class-cmt-calculator-settings.php';
        // API functionality
        require_once CMT_CALCULATOR_PLUGIN_DIR . 'includes/api/class-cmt-calculator-api.php';
        // Shortcode functionality
        require_once CMT_CALCULATOR_PLUGIN_DIR . 'includes/shortcodes/class-cmt-calculator-shortcode.php';
    }

    /**
     * Khởi tạo các lớp xử lý và đăng ký các hook cần thiết.
     */
    private function initialize_handlers() {
        // Khởi tạo trang cài đặt (chỉ khi ở trong khu vực admin)
        if ( is_admin() ) {
            $settings_handler = new CMT_Calculator_Settings();
            $settings_handler->register();
        }

        // Khởi tạo API endpoint
        $api_handler = new CMT_Calculator_API();
        add_action( 'rest_api_init', [ $api_handler, 'register_routes' ] );

        // Khởi tạo Shortcode và các hook liên quan (bao gồm cả enqueue)
        $shortcode_handler = new CMT_Calculator_Shortcode();
        $shortcode_handler->register();
    }
}

/**
 * Hàm khởi chạy toàn bộ plugin.
 */
function cmt_calculator() {
    return CMT_Value_Add_Calculator::instance();
}

// Bắt đầu chạy plugin!
cmt_calculator();