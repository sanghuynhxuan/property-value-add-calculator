<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>

<div id="cmt-calculator-app">
    
    <div class="calculator-mode-selector">
        <button class="mode-btn active" data-mode="premium">Premium Brand</button>
        <button class="mode-btn" data-mode="standard">Standard Brand</button>
    </div>

    <div class="calculator-container">
        
        <div class="calculator-column">
            
            <div class="input-group">
                <label for="daily_orders">Daily Repair Orders</label>
                <input type="number" id="daily_orders" class="yellow-input" value="150">
            </div>

            <div class="input-group">
                <label for="damage_spend">Current Spend on False Damage Claim Rectification <span class="label-desc">(per month)</span></label>
                <input type="number" id="damage_spend" class="yellow-input" value="10000">
            </div>

            <div class="input-group">
                <label for="labour_minutes">Labour minutes to capture condition of each service arrival</label>
                <input type="number" id="labour_minutes" class="yellow-input" value="5">
            </div>

            <h3 class="section-title">Value Add Options Available</h3>
            <div class="options-group">
                <div class="option-item">
                    <label for="pdr_enabled">Same Day Paintless Dent Removal</label>
                    <select id="pdr_enabled" class="yellow-input">
                        <option value="YES" selected>YES</option> <option value="NO">NO</option>
                    </select>
                </div>
                <div class="option-item">
                    <label for="wheel_repair_enabled">Same Day Wheel Repair</label>
                    <select id="wheel_repair_enabled" class="yellow-input">
                        <option value="YES" selected>YES</option> <option value="NO">NO</option>
                    </select>
                </div>
                 <div class="option-item">
                    <label for="tire_alignment_enabled">Same Day Tyre Allignment</label>
                    <select id="tire_alignment_enabled" class="yellow-input">
                        <option value="YES">YES</option> <option value="NO" selected>NO</option>
                    </select>
                </div>
                 <div class="option-item">
                    <label for="new_tire_enabled">Same Day New Tyre</label>
                    <select id="new_tire_enabled" class="yellow-input">
                        <option value="YES">YES</option> <option value="NO" selected>NO</option>
                    </select>
                </div>
            </div>

        </div>

        <div class="calculator-column">
            
            <!-- HỘP DOANH THU -->
            <div class="result-section-box">
                <h3 class="section-title">Incremental Monthly Revenue</h3>
                <div class="result-group revenue-group">
                    <div class="revenue-header">
                        <span>Service</span>
                        <span class="col-title">Monthly Revenue</span>
                        <span class="col-title">Dealer Margin</span>
                    </div>
                    <div class="revenue-line">
                        <span class="revenue-label">PDR</span>
                        <span class="revenue-full" id="result-pdr-full">$ 0</span>
                        <span class="revenue-margin" id="result-pdr-margin">$ 0</span>
                    </div>
                    <div class="revenue-line">
                        <span class="revenue-label">Wheel Repair</span>
                        <span class="revenue-full" id="result-wheel-repair-full">$ 0</span>
                        <span class="revenue-margin" id="result-wheel-repair-margin">$ 0</span>
                    </div>
                    <div class="revenue-line">
                        <span class="revenue-label">Tyres</span>
                        <span class="revenue-full" id="result-tyres-full">$ -</span>
                        <span class="revenue-margin" id="result-tyres-margin">$ -</span>
                    </div>
                    <div class="revenue-line total-line">
                        <span class="total-label">TOTAL MONTHLY</span>
                        <span class="total-value" id="total-revenue-full">$ 0</span>
                        <span class="total-value" id="total-revenue-margin">$ 0</span>
                    </div>
                </div>
            </div>

            <!-- HỘP TIẾT KIỆM CHI PHÍ -->
            <div class="result-section-box">
                <h3 class="section-title">Cost Saving</h3>
                <div class="result-group">
                    <div class="result-item">
                        <span>Damage Claims</span>
                        <span id="result-damage-claims">$ 0</span>
                    </div>
                    <div class="result-item">
                        <span>Labour</span>
                        <span id="result-labour">$ 0</span>
                    </div>
                    <div class="result-item total-line">
                        <span class="total-label">TOTAL MONTHLY COST SAVINGS</span>
                        <span class="total-value" id="total-cost-saving">$ 0</span>
                    </div>
                </div>
            </div>
            
            <!-- HỘP PHÍ ĐĂNG KÝ -->
            <div class="result-section-box">
                <h3 class="section-title">Monthly Subscription</h3>
                <div class="result-group">
                    <div class="result-item">
                        <span class="sub-label">Monthly Subscription Fee.</span>
                        <span id="result-subscription-fee">$ 0</span>
                    </div>
                    <div class="result-item">
                        <span class="sub-label">Additional Scans per month</span>
                        <span id="result-additional-scans">$ 0</span>
                    </div>
                    <div class="result-item total-line">
                        <span class="total-label">TOTAL MONTHLY SUBSCRIPTION</span>
                        <span class="total-value" id="total-monthly-subscription">$ 0</span>
                    </div>
                </div>
            </div>

            <!-- HỘP ROI -->
            <div class="result-section-box roi-section">
                <h3 class="section-title">Return on Investment</h3>
                <div class="result-group roi-group">
                     <div class="result-item">
                        <span class="total-label">Monthly ROI</span>
                        <span class="roi-value" id="result-roi-value">$ 0</span>
                    </div>
                     <div class="result-item">
                        <span class="total-label">Monthly ROI percentage</span>
                        <span class="roi-percentage" id="result-roi-percentage">0%</span>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <div class="chart-container">
        <canvas id="roiChart"></canvas>
    </div>

    <div class="calculator-disclaimer">
        <p><strong>Disclaimer:</strong> The projected monthly return on investment presented above is an estimate based on data from other sites and projections from similar operations. These figures are intended to provide a general idea of potential returns and should not be interpreted as a guarantee of actual results. The actual return on investment may vary and could be higher or lower depending on several factors, including but not to the extent of your usage, the adoption rate by your team, and various external factors beyond our control. We strongly recommend conducting your own analysis and considering all relevant factors when assessing potential returns.</p>
    </div>
</div>