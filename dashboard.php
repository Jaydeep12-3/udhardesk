<?php
// Dashboard Page
require_once 'config/db.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';

require_login();

$user_id = $_SESSION['user_id'];

// Get dashboard metrics
$stats = get_dashboard_stats($pdo, $user_id);
$recent_txs = get_recent_transactions($pdo, $user_id, 5);
$top_customers = get_top_customers($pdo, $user_id, 5);
$monthly_analytics = get_monthly_analytics($pdo, $user_id);

// Format analytics data for Chart.js
$chart_months = [];
$chart_gave = [];
$chart_got = [];

foreach ($monthly_analytics as $analytics) {
    $chart_months[] = $analytics['month_name'];
    $chart_gave[] = (float)$analytics['total_gave'];
    $chart_got[] = (float)$analytics['total_got'];
}

// Load Header
require_once 'includes/header.php';
?>

<?php
// Determine dynamic greeting based on server time
$hour = (int)date('H');
if ($hour < 12) {
    $greeting = "Good Morning, " . htmlspecialchars($_SESSION['username']) . " ☀️";
} elseif ($hour < 17) {
    $greeting = "Good Afternoon, " . htmlspecialchars($_SESSION['username']) . " ☕";
} else {
    $greeting = "Good Evening, " . htmlspecialchars($_SESSION['username']) . " 🌙";
}
?>

<!-- Page Header -->
<div class="page-header animate-fade-in">
    <div class="page-title-area">
        <h2><?php echo $greeting; ?></h2>
        <p>Welcome to your digital ledger summary for <strong><?php echo htmlspecialchars($_SESSION['business_name']); ?></strong>.</p>
    </div>
    <div class="header-actions">
        <a href="customers.php" class="btn btn-primary">
            <i data-lucide="user-plus"></i> Manage Customers
        </a>
    </div>
</div>

<!-- Stats Counters Grid -->
<div class="stats-grid animate-fade-in" style="animation-delay: 0.1s;">
    <!-- Receivable -->
    <div class="glass-card stat-card card-gave">
        <div class="stat-details">
            <h3>You Will Receive</h3>
            <div class="stat-value value-gave" id="stat-receivable">
                ₹<?php echo number_format($stats['receivable'], 2); ?>
            </div>
        </div>
        <div class="stat-icon receivable">
            <i data-lucide="arrow-down-left" style="width: 24px; height: 24px;"></i>
        </div>
    </div>

    <!-- Payable -->
    <div class="glass-card stat-card card-got">
        <div class="stat-details">
            <h3>You Will Pay</h3>
            <div class="stat-value value-got" id="stat-payable">
                ₹<?php echo number_format($stats['payable'], 2); ?>
            </div>
        </div>
        <div class="stat-icon payable">
            <i data-lucide="arrow-up-right" style="width: 24px; height: 24px;"></i>
        </div>
    </div>

    <!-- Net Balance -->
    <div class="glass-card stat-card <?php echo $stats['net'] >= 0 ? 'card-gave' : 'card-got'; ?>">
        <div class="stat-details">
            <h3>Net Balance</h3>
            <div class="stat-value <?php echo $stats['net'] >= 0 ? 'value-gave' : 'value-got'; ?>" id="stat-net">
                <?php 
                $sign = $stats['net'] > 0 ? '+' : '';
                echo $sign . '₹' . number_format($stats['net'], 2); 
                ?>
            </div>
        </div>
        <div class="stat-icon net" style="background: <?php echo $stats['net'] >= 0 ? 'var(--color-gave-light)' : 'var(--color-got-light)'; ?>; color: <?php echo $stats['net'] >= 0 ? 'var(--color-gave)' : 'var(--color-got)'; ?>;">
            <i data-lucide="wallet" style="width: 24px; height: 24px;"></i>
        </div>
    </div>
</div>

<!-- Main Sections Grid -->
<div class="dashboard-sections animate-fade-in" style="animation-delay: 0.2s;">
    <!-- Chart / Analytics Section -->
    <div class="glass-card" style="display: flex; flex-direction: column; min-height: 400px;">
        <h3 style="margin-bottom: 1.5rem; display: flex; align-items: center; gap: 8px;">
            <i data-lucide="bar-chart-3" style="color: var(--accent-primary);"></i>
            Cash Flow Analytics (Gave vs Got)
        </h3>
        <div style="flex: 1; position: relative;">
            <?php if (empty($chart_months)): ?>
                <!-- Fallback empty state -->
                <div style="position: absolute; inset: 0; display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; color: var(--text-muted); padding: 20px;">
                    <i data-lucide="trending-up" style="width: 48px; height: 48px; margin-bottom: 1rem; opacity: 0.5;"></i>
                    <p style="font-weight: 500; color: var(--text-primary);">No transactions recorded recently.</p>
                    <p style="font-size: 13px; max-width: 280px; margin-top: 4px; line-height: 1.4;">Once you record transactions, monthly Credit vs Debit trends will appear here.</p>
                    <a href="customers.php" class="btn btn-secondary btn-sm" style="margin-top: 1.25rem; display: inline-flex; align-items: center; gap: 8px;">
                        <i data-lucide="user-plus" style="width: 14px; height: 14px; color: var(--accent-primary);"></i> Add / Record First Credit
                    </a>
                </div>
                <canvas id="analyticsChart" style="display: none;"></canvas>
            <?php else: ?>
                <canvas id="analyticsChart"></canvas>
            <?php endif; ?>
        </div>
    </div>

    <!-- Side Panel: Top Customers -->
    <div class="glass-card">
        <h3 style="margin-bottom: 1.5rem; display: flex; align-items: center; gap: 8px;">
            <i data-lucide="users-2" style="color: var(--color-gave);"></i>
            Top Receivables
        </h3>
        
        <?php if (empty($top_customers)): ?>
            <div style="text-align: center; color: var(--text-muted); padding: 2.5rem 1rem;">
                <i data-lucide="smile" style="width: 40px; height: 40px; margin-bottom: 1rem; opacity: 0.5; color: var(--color-got);"></i>
                <p style="font-weight: 500;">All clear!</p>
                <p style="font-size: 13px; margin-top: 4px;">No outstanding customer balances to receive.</p>
            </div>
        <?php else: ?>
            <div style="display: flex; flex-direction: column; gap: 1rem;">
                <?php foreach ($top_customers as $customer): ?>
                    <a href="ledger.php?id=<?php echo $customer['id']; ?>" style="display: flex; align-items: center; justify-content: space-between; padding: 0.75rem 1rem; border-radius: var(--border-radius-sm); border: 1px solid var(--border-color); background: rgba(0,0,0,0.01); transition: var(--transition-fast);" onmouseover="this.style.borderColor='var(--border-focus)'" onmouseout="this.style.borderColor='var(--border-color)'">
                        <div style="min-width: 0; flex: 1;">
                            <div style="font-weight: 600; color: var(--text-primary); font-size: 14px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                <?php echo htmlspecialchars($customer['name']); ?>
                            </div>
                            <div style="font-size: 12px; color: var(--text-muted); margin-top: 2px;">
                                <?php echo htmlspecialchars($customer['phone']); ?>
                            </div>
                        </div>
                        <div style="text-align: right;">
                            <div class="value-gave" style="font-size: 15px; font-weight: 700;">
                                ₹<?php echo number_format($customer['balance'], 2); ?>
                            </div>
                            <div style="font-size: 10px; color: var(--text-muted); margin-top: 2px;">
                                Last: <?php echo date('d M Y', strtotime($customer['last_transaction'])); ?>
                            </div>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Recent Transactions List -->
<div class="glass-card animate-fade-in" style="animation-delay: 0.3s; margin-bottom: 2rem;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
        <h3 style="display: flex; align-items: center; gap: 8px;">
            <i data-lucide="history" style="color: var(--accent-primary);"></i>
            Recent Transactions
        </h3>
        <a href="customers.php" style="font-size: 13px; font-weight: 600; display: flex; align-items: center; gap: 4px;">
            View All Ledgers <i data-lucide="chevron-right" style="width: 14px;"></i>
        </a>
    </div>

    <?php if (empty($recent_txs)): ?>
        <div style="text-align: center; color: var(--text-muted); padding: 3rem 1rem;">
            <i data-lucide="plus-circle" style="width: 44px; height: 44px; margin-bottom: 1rem; opacity: 0.5;"></i>
            <p style="font-weight: 500;">No transactions yet</p>
            <p style="font-size: 13px; margin-top: 4px; max-width: 250px; margin-left: auto; margin-right: auto;">
                Select a customer and record credit/debit to populate this list.
            </p>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Customer</th>
                        <th>Description</th>
                        <th>Type</th>
                        <th style="text-align: right;">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recent_txs as $tx): ?>
                        <tr>
                            <td><?php echo date('d M Y', strtotime($tx['transaction_date'])); ?></td>
                            <td>
                                <a href="ledger.php?id=<?php echo $tx['customer_id']; ?>" style="font-weight: 600; color: var(--text-primary);">
                                    <?php echo htmlspecialchars($tx['customer_name']); ?>
                                </a>
                                <div style="font-size: 11px; color: var(--text-muted);"><?php echo htmlspecialchars($tx['customer_phone']); ?></div>
                            </td>
                            <td><?php echo htmlspecialchars($tx['description'] ?: '--'); ?></td>
                            <td>
                                <?php if ($tx['type'] === 'gave'): ?>
                                    <span class="badge badge-gave">You Gave</span>
                                <?php else: ?>
                                    <span class="badge badge-got">You Got</span>
                                <?php endif; ?>
                            </td>
                            <td style="text-align: right;" class="<?php echo $tx['type'] === 'gave' ? 'value-gave' : 'value-got'; ?>">
                                ₹<?php echo number_format($tx['amount'], 2); ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<!-- Chart Script -->
<?php if (!empty($chart_months)): ?>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        // Theme Colors configuration
        const getCSSColor = (variableName) => getComputedStyle(document.documentElement).getPropertyValue(variableName).trim();
        
        const gaveColor = getCSSColor('--color-gave');
        const gotColor = getCSSColor('--color-got');
        const textColor = getCSSColor('--text-secondary');
        const borderColor = getCSSColor('--border-color');

        if (typeof Chart === 'undefined') {
            console.warn('Chart.js library is not available.');
            return;
        }

        const ctx = document.getElementById('analyticsChart').getContext('2d');
        const myChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode($chart_months); ?>,
                datasets: [
                    {
                        label: 'You Gave (Credit)',
                        data: <?php echo json_encode($chart_gave); ?>,
                        backgroundColor: 'rgba(16, 185, 129, 0.7)',
                        borderColor: gaveColor,
                        borderWidth: 1.5,
                        borderRadius: 6,
                        barPercentage: 0.6,
                        categoryPercentage: 0.6
                    },
                    {
                        label: 'You Got (Debit)',
                        data: <?php echo json_encode($chart_got); ?>,
                        backgroundColor: 'rgba(244, 63, 94, 0.7)',
                        borderColor: gotColor,
                        borderWidth: 1.5,
                        borderRadius: 6,
                        barPercentage: 0.6,
                        categoryPercentage: 0.6
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                        labels: {
                            color: textColor,
                            font: {
                                family: "'Inter', sans-serif",
                                size: 12,
                                weight: '500'
                            }
                        }
                    },
                    tooltip: {
                        padding: 12,
                        cornerRadius: 8,
                        titleFont: { family: "'Outfit', sans-serif", size: 13, weight: '700' },
                        bodyFont: { family: "'Inter', sans-serif", size: 12 },
                        callbacks: {
                            label: function(context) {
                                return ' ' + context.dataset.label + ': ₹' + context.raw.toLocaleString('en-IN', { minimumFractionDigits: 2 });
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            color: textColor,
                            font: { family: "'Inter', sans-serif", size: 11 }
                        }
                    },
                    y: {
                        grid: {
                            color: borderColor
                        },
                        ticks: {
                            color: textColor,
                            font: { family: "'Inter', sans-serif", size: 11 },
                            callback: function(value) {
                                return '₹' + value.toLocaleString('en-IN');
                            }
                        }
                    }
                }
            }
        });

        // Watch for theme switch and redraw chart text color
        const observer = new MutationObserver(() => {
            const newTextColor = getCSSColor('--text-secondary');
            const newBorderColor = getCSSColor('--border-color');
            
            myChart.options.plugins.legend.labels.color = newTextColor;
            myChart.options.scales.x.ticks.color = newTextColor;
            myChart.options.scales.y.ticks.color = newTextColor;
            myChart.options.scales.y.grid.color = newBorderColor;
            myChart.update();
        });

        observer.observe(document.documentElement, { attributes: true, attributeFilter: ['data-theme'] });
    });
</script>
<?php endif; ?>

<?php
// Load Footer
require_once 'includes/footer.php';
?>
