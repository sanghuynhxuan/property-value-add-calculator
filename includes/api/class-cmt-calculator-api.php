<?php
/**
 * Đăng ký và xử lý REST API Endpoint
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

class CMT_Calculator_API {

    protected $namespace = 'cmt-calculator/v1';

    public function register_routes() {
        register_rest_route( $this->namespace, '/calculate', [
            'methods'             => 'POST',
            'callback'            => [ $this, 'handle_calculation' ],
            'permission_callback' => '__return_true',
        ] );
    }

    public function handle_calculation( $request ) {
        $params = $request->get_json_params();

        // Cập nhật validation, xóa 'operating_days'
        $required_keys = [ 'daily_orders', 'damage_spend', 'labour_minutes' ];
        foreach ( $required_keys as $key ) {
            if ( ! isset( $params[ $key ] ) || ! is_numeric( $params[ $key ] ) ) {
                return new WP_REST_Response( [ 'message' => 'Invalid or missing input data.' ], 400 );
            }
        }
        
        $calc_type = isset($params['type']) && $params['type'] === 'standard' ? 'standard' : 'premium';
        
        $calculator_logic = new CMT_Calculator_Logic();
        $results = $calculator_logic->calculate( $params, $calc_type );

        return new WP_REST_Response( $results, 200 );
    }
}