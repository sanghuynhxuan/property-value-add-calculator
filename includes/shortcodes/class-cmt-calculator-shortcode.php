<?php
/**
 * Xử lý việc đăng ký shortcode và quản lý tài nguyên (assets) liên quan.
 */

// Chặn truy cập trực tiếp
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class CMT_Calculator_Shortcode {

    /**
     * Biến cờ để kiểm tra xem shortcode có được sử dụng trên trang hay không.
     * @var bool
     */
    private $shortcode_used = false;

    /**
     * Đăng ký shortcode và các hook liên quan.
     */
    public function register() {
        // Xóa các shortcode cũ để tránh trùng lặp nếu có
        remove_shortcode( 'value_add_calculator' );
        // Đăng ký shortcode mới
        add_shortcode( 'value_add_calculator', [ $this, 'render_calculator' ] );
        // Thêm hook để nạp assets vào footer, nơi có thể kiểm tra cờ $shortcode_used
        add_action( 'wp_footer', [ $this, 'enqueue_assets' ] );
    }

    /**
     * Render HTML của calculator và đặt cờ $shortcode_used thành true.
     *
     * @return string HTML của calculator.
     */
    public function render_calculator() {
        // Đặt cờ thành true vì hàm này chỉ chạy khi shortcode tồn tại trên trang
        $this->shortcode_used = true;

        // Bắt đầu bộ đệm đầu ra để thu thập HTML
        ob_start();

        // Nạp file template HTML, nơi chứa cấu trúc giao diện
        include CMT_CALCULATOR_PLUGIN_DIR . 'templates/calculator-display.php';

        // Trả về HTML đã thu thập
        return ob_get_clean();
    }

    /**
     * Nạp các file CSS và JS cần thiết.
     *
     * Hàm này được gọi ở wp_footer để đảm bảo rằng nó chỉ chạy
     * sau khi nội dung trang đã được xử lý và cờ $shortcode_used đã được đặt.
     */
    public function enqueue_assets() {
        // Chỉ nạp assets nếu shortcode thực sự được sử dụng trên trang này
        if ( ! $this->shortcode_used ) {
            return;
        }

        // --- Nạp file CSS ---
        wp_enqueue_style(
            'cmt-calculator-style',
            CMT_CALCULATOR_PLUGIN_URL . 'assets/css/cmt-calculator-style.css',
            [], // Không có dependency
            CMT_CALCULATOR_VERSION
        );

        // --- Nạp thư viện Chart.js ---
        wp_enqueue_script(
            'chart-js',
            CMT_CALCULATOR_PLUGIN_URL . 'assets/js/chart.min.js',
            [], // Không có dependency
            '4.4.1', // Nên cập nhật phiên bản Chart.js bạn đã tải
            true // Tải ở footer
        );

        // --- Nạp file script chính của calculator ---
        wp_enqueue_script(
            'cmt-calculator-script',
            CMT_CALCULATOR_PLUGIN_URL . 'assets/js/cmt-calculator-script.js',
            [ 'chart-js' ], // Phụ thuộc vào chart-js, đảm bảo chart.js được tải trước
            CMT_CALCULATOR_VERSION,
            true // Tải ở footer
        );
    }
}