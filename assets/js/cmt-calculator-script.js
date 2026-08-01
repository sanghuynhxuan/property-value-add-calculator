"use strict";

document.addEventListener('DOMContentLoaded', function() {
    
    const app = document.getElementById('cmt-calculator-app');
    if (!app) return;

    let currentMode = 'premium';

    const modeButtons = app.querySelectorAll('.mode-btn');
    const inputs = {
        daily_orders: document.getElementById('daily_orders'),
        damage_spend: document.getElementById('damage_spend'),
        labour_minutes: document.getElementById('labour_minutes'),
        pdr_enabled: document.getElementById('pdr_enabled'),
        wheel_repair_enabled: document.getElementById('wheel_repair_enabled'),
        tire_alignment_enabled: document.getElementById('tire_alignment_enabled'),
        new_tire_enabled: document.getElementById('new_tire_enabled')
    };
    const outputs = {
        pdr_full: document.getElementById('result-pdr-full'),
        pdr_margin: document.getElementById('result-pdr-margin'),
        wheel_repair_full: document.getElementById('result-wheel-repair-full'),
        wheel_repair_margin: document.getElementById('result-wheel-repair-margin'),
        tyres_full: document.getElementById('result-tyres-full'),
        tyres_margin: document.getElementById('result-tyres-margin'),
        total_revenue_full: document.getElementById('total-revenue-full'),
        total_revenue_margin: document.getElementById('total-revenue-margin'),
        damage_claims: document.getElementById('result-damage-claims'),
        labour: document.getElementById('result-labour'),
        total_cost_saving: document.getElementById('total-cost-saving'),
        subscription_fee: document.getElementById('result-subscription-fee'),
        additional_scans: document.getElementById('result-additional-scans'),
        total_monthly_subscription: document.getElementById('total-monthly-subscription'),
        roi_value: document.getElementById('result-roi-value'),
        roi_percentage: document.getElementById('result-roi-percentage')
    };
    const calculatorContainer = app.querySelector('.calculator-container');
    let roiChart;

    const apiUrl = '/wp-json/cmt-calculator/v1/calculate';

    const formatCurrency = (value) => {
        return new Intl.NumberFormat('en-US', {
            style: 'currency', currency: 'USD', minimumFractionDigits: 0, maximumFractionDigits: 0
        }).format(value);
    };
    
    const initializeChart = () => {
        const ctx = document.getElementById('roiChart').getContext('2d');
        roiChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Revenue', 'Subscription'],
                datasets: [
                    { label: 'PDR', data: [0, 0], backgroundColor: 'rgba(54, 162, 235, 0.8)', stack: 'RevenueStack' },
                    { label: 'Wheels', data: [0, 0], backgroundColor: 'rgba(255, 159, 64, 0.8)', stack: 'RevenueStack' },
                    { label: 'Tyres', data: [0, 0], backgroundColor: 'rgba(153, 102, 255, 0.8)', stack: 'RevenueStack' },
                    { label: 'Subscription', data: [0, 0], backgroundColor: 'rgba(75, 192, 192, 0.8)'}
                ]
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                plugins: {
                    title: { display: true, text: 'New Revenue vs Subscription (Monthly)', font: { size: 16 } },
                    tooltip: { callbacks: { label: context => `${context.dataset.label}: ${formatCurrency(context.parsed.y)}` } }
                },
                scales: {
                    x: { stacked: true },
                    y: { beginAtZero: true, ticks: { callback: value => formatCurrency(value) } }
                }
            }
        });
    };

    const updateUI = (data) => {
        outputs.pdr_full.textContent = formatCurrency(data.pdr_revenue_full);
        outputs.pdr_margin.textContent = formatCurrency(data.pdr_revenue_margin);
        outputs.wheel_repair_full.textContent = formatCurrency(data.wheel_repair_revenue_full);
        outputs.wheel_repair_margin.textContent = formatCurrency(data.wheel_repair_revenue_margin);
        outputs.tyres_full.textContent = data.tyres_revenue_full > 0 ? formatCurrency(data.tyres_revenue_full) : '$ -';
        outputs.tyres_margin.textContent = data.tyres_revenue_margin > 0 ? formatCurrency(data.tyres_revenue_margin) : '$ -';
        outputs.total_revenue_full.textContent = formatCurrency(data.total_revenue_full);
        outputs.total_revenue_margin.textContent = formatCurrency(data.total_revenue_margin);

        outputs.damage_claims.textContent = formatCurrency(data.damage_claims_saving);
        outputs.labour.textContent = formatCurrency(data.labour_saving);
        outputs.total_cost_saving.textContent = formatCurrency(data.total_cost_saving);

        outputs.subscription_fee.textContent = formatCurrency(data.subscription_fee);
        outputs.additional_scans.textContent = formatCurrency(data.additional_scans_cost);
        outputs.total_monthly_subscription.textContent = formatCurrency(data.total_monthly_subscription);

        outputs.roi_value.textContent = formatCurrency(data.roi_value);
        outputs.roi_percentage.textContent = `${data.roi_percentage}%`;

        const chartData = data.chart_data;
        roiChart.data.datasets[0].data = [chartData.revenue.pdr, 0];
        roiChart.data.datasets[1].data = [chartData.revenue.wheels, 0];
        roiChart.data.datasets[2].data = [chartData.revenue.tires, 0];
        roiChart.data.datasets[3].data = [0, data.total_monthly_subscription];
        roiChart.update();
    };

    const performCalculation = async () => {
        calculatorContainer.classList.add('loading');
        const requestData = { type: currentMode };
        for (const key in inputs) {
            requestData[key] = inputs[key].value;
        }

        try {
            const response = await fetch(apiUrl, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(requestData)
            });
            if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
            const results = await response.json();
            updateUI(results);
        } catch (error) {
            console.error("Calculation Error:", error);
        } finally {
            calculatorContainer.classList.remove('loading');
        }
    };

    initializeChart();

    modeButtons.forEach(button => {
        button.addEventListener('click', () => {
            currentMode = button.dataset.mode;
            modeButtons.forEach(btn => btn.classList.remove('active'));
            button.classList.add('active');
            performCalculation();
        });
    });

    for (const key in inputs) {
        inputs[key].addEventListener('change', performCalculation);
        if (inputs[key].type === 'number') {
            inputs[key].addEventListener('input', performCalculation);
        }
    }

    performCalculation();
});