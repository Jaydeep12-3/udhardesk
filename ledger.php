<?php
// Customer Transaction Ledger Page
require_once 'config/db.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';

require_login();

$user_id = $_SESSION['user_id'];
$customer_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Verify customer existence and owner check
$customer = get_customer_details($pdo, $customer_id, $user_id);
if (!$customer) {
    header('Location: customers.php');
    exit;
}

// Retrieve filters
$start_date = $_GET['start_date'] ?? '';
$end_date = $_GET['end_date'] ?? '';
$filters = [
    'start_date' => $start_date,
    'end_date' => $end_date
];

// Fetch transaction history
$ledger_data = get_ledger_history($pdo, $customer_id, $user_id, $filters);
$transactions = $ledger_data['transactions'];
$starting_balance = $ledger_data['starting_balance'];
$final_balance = $ledger_data['final_balance'];

// Load Header
require_once 'includes/header.php';
?>

<!-- Back & Navigation -->
<div style="margin-bottom: 1.5rem; display: flex; align-items: center; justify-content: space-between;" class="animate-fade-in">
    <a href="customers.php" style="display: flex; align-items: center; gap: 6px; font-weight: 600; font-size: 14px;">
        <i data-lucide="arrow-left" style="width: 16px; height: 16px;"></i> Back to Customers
    </a>
    <div style="display: flex; gap: 0.5rem;">
        <a href="reports.php?id=<?php echo $customer_id; ?>&action=print<?php echo !empty($start_date) ? '&start_date='.$start_date : ''; ?><?php echo !empty($end_date) ? '&end_date='.$end_date : ''; ?>" target="_blank" class="btn btn-secondary btn-sm">
            <i data-lucide="printer" style="width: 14px;"></i> Print Ledger
        </a>
        <a href="reports.php?id=<?php echo $customer_id; ?>&action=csv<?php echo !empty($start_date) ? '&start_date='.$start_date : ''; ?><?php echo !empty($end_date) ? '&end_date='.$end_date : ''; ?>" class="btn btn-secondary btn-sm">
            <i data-lucide="download" style="width: 14px;"></i> Export CSV
        </a>
    </div>
</div>

<!-- Customer Profile and Balance Card -->
<div class="ledger-header animate-fade-in" style="animation-delay: 0.05s;">
    <!-- Profile info -->
    <div class="glass-card" style="display: flex; flex-direction: column; justify-content: space-between;">
        <div style="display: flex; justify-content: space-between; align-items: flex-start;">
            <div>
                <h2 style="font-size: 24px; font-weight: 800; margin-bottom: 0.5rem;">
                    <?php echo htmlspecialchars($customer['name']); ?>
                </h2>
                <div style="display: flex; flex-wrap: wrap; gap: 1rem; font-size: 13px; color: var(--text-secondary);">
                    <span style="display: flex; align-items: center; gap: 4px;">
                        <i data-lucide="phone" style="width: 14px;"></i> <?php echo htmlspecialchars($customer['phone']); ?>
                    </span>
                    <?php if (!empty($customer['email'])): ?>
                        <span style="display: flex; align-items: center; gap: 4px;">
                            <i data-lucide="mail" style="width: 14px;"></i> <?php echo htmlspecialchars($customer['email']); ?>
                        </span>
                    <?php endif; ?>
                    <span style="display: flex; align-items: center; gap: 4px;">
                        <i data-lucide="calendar" style="width: 14px;"></i> Since <?php echo date('d M Y', strtotime($customer['created_at'])); ?>
                    </span>
                </div>
            </div>
            
            <button onclick="openReminderModal()" class="btn btn-secondary btn-sm" style="color: var(--color-warning); border-color: rgba(245, 158, 11, 0.3); background: rgba(245, 158, 11, 0.05);">
                <i data-lucide="bell" style="width: 14px;"></i> Send Reminder
            </button>
        </div>
        
        <!-- Transaction buttons -->
        <div class="ledger-actions">
            <button onclick="openTransactionModal('gave')" class="btn btn-gave" style="flex: 1;">
                <i data-lucide="minus-circle"></i> You Gave (Credit)
            </button>
            <button onclick="openTransactionModal('got')" class="btn btn-got" style="flex: 1;">
                <i data-lucide="plus-circle"></i> You Got (Payment)
            </button>
        </div>
    </div>

    <!-- Outstanding Net Balance Card -->
    <div class="glass-card" style="display: flex; flex-direction: column; justify-content: center; text-align: center; border-left: 5px solid <?php echo $final_balance >= 0 ? 'var(--color-gave)' : 'var(--color-got)'; ?>;">
        <div style="font-size: 13px; text-transform: uppercase; color: var(--text-muted); font-weight: 600; letter-spacing: 0.05em; margin-bottom: 0.25rem;">
            Net Balance
        </div>
        <div class="stat-value <?php echo $final_balance >= 0 ? 'value-gave' : 'value-got'; ?>" style="font-size: 32px; font-weight: 800;">
            ₹<?php echo number_format(abs($final_balance), 2); ?>
        </div>
        <div style="font-size: 13px; color: var(--text-secondary); margin-top: 0.25rem;">
            <?php 
            if ($final_balance > 0) {
                echo "Outstanding balance to receive";
            } elseif ($final_balance < 0) {
                echo "Advance payment received (to pay)";
            } else {
                echo "All dues settled";
            }
            ?>
        </div>
    </div>
</div>

<!-- Search & Date Range Filters -->
<div class="glass-card animate-fade-in" style="animation-delay: 0.1s; padding: 1rem 1.25rem; margin-bottom: 1.5rem;">
    <form method="GET" action="ledger.php" style="display: flex; flex-wrap: wrap; gap: 1rem; align-items: flex-end;">
        <input type="hidden" name="id" value="<?php echo $customer_id; ?>">
        
        <div style="flex: 1; min-width: 150px;">
            <label class="form-label" style="margin-bottom: 4px; font-size: 12px;">Start Date</label>
            <input type="date" name="start_date" class="form-input" value="<?php echo htmlspecialchars($start_date); ?>">
        </div>
        
        <div style="flex: 1; min-width: 150px;">
            <label class="form-label" style="margin-bottom: 4px; font-size: 12px;">End Date</label>
            <input type="date" name="end_date" class="form-input" value="<?php echo htmlspecialchars($end_date); ?>">
        </div>
        
        <div style="display: flex; gap: 0.5rem; justify-content: flex-end; width: 100%; max-width: fit-content;">
            <?php if (!empty($start_date) || !empty($end_date)): ?>
                <a href="ledger.php?id=<?php echo $customer_id; ?>" class="btn btn-secondary">Clear</a>
            <?php endif; ?>
            <button type="submit" class="btn btn-primary">
                <i data-lucide="filter" style="width: 14px;"></i> Filter
            </button>
        </div>
    </form>
</div>

<!-- Ledger Timeline -->
<div class="animate-fade-in" style="animation-delay: 0.15s; margin-bottom: 3rem;">
    <h3 style="margin-bottom: 1.25rem; display: flex; align-items: center; gap: 8px;">
        <i data-lucide="receipt" style="color: var(--accent-primary);"></i>
        Transaction Ledger History
    </h3>
    
    <?php if (empty($transactions)): ?>
        <div class="glass-card" style="text-align: center; color: var(--text-muted); padding: 4rem 1rem;">
            <i data-lucide="receipt" style="width: 44px; height: 44px; margin-bottom: 1rem; opacity: 0.5;"></i>
            <p style="font-weight: 500;">No transactions recorded</p>
            <p style="font-size: 13px; margin-top: 4px;">Use the buttons above to log credit (Gave) or debit (Got) entries.</p>
        </div>
    <?php else: ?>
        <div class="ledger-timeline ledger-timeline-container">
            <?php foreach ($transactions as $tx): ?>
                <div class="ledger-item animate-fade-in <?php echo $tx['type']; ?>">
                    <!-- Icon Gave/Got -->
                    <div class="ledger-item-icon <?php echo $tx['type']; ?>">
                        <?php if ($tx['type'] === 'gave'): ?>
                            <i data-lucide="arrow-down-left" style="width: 18px;"></i>
                        <?php else: ?>
                            <i data-lucide="arrow-up-right" style="width: 18px;"></i>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Details description/date -->
                    <div class="ledger-item-details">
                        <span class="ledger-item-desc">
                            <?php echo htmlspecialchars($tx['description'] ?: ($tx['type'] === 'gave' ? 'Credit Given' : 'Payment Received')); ?>
                        </span>
                        <span class="ledger-item-date">
                            <?php echo date('d M Y', strtotime($tx['transaction_date'])); ?>
                        </span>
                    </div>

                    <!-- Amount -->
                    <div class="ledger-item-value <?php echo $tx['type'] === 'gave' ? 'value-gave' : 'value-got'; ?>">
                        ₹<?php echo number_format($tx['amount'], 2); ?>
                    </div>

                    <!-- Running Balance -->
                    <div class="ledger-item-balance">
                        <span style="font-size: 11px; color: var(--text-muted); display: block;">Running Bal.</span>
                        <span style="font-weight: 600;">₹<?php echo number_format(abs($tx['running_balance']), 2); ?></span>
                        <span style="font-size: 10px; color: var(--text-muted); font-weight: 500;">
                            <?php echo $tx['running_balance'] > 0 ? '(Rec.)' : ($tx['running_balance'] < 0 ? '(Pay.)' : ''); ?>
                        </span>
                    </div>

                    <!-- Action buttons -->
                    <div class="ledger-item-actions">
                        <button onclick="deleteTransaction(<?php echo $tx['id']; ?>)" class="btn btn-secondary btn-sm btn-icon" style="color: var(--color-gave);" title="Delete Transaction">
                            <i data-lucide="trash-2" style="width: 14px; height: 14px;"></i>
                        </button>
                    </div>
                </div>
            <?php endforeach; ?>
            
            <!-- Timeline footer (Starting Balance statement if filtered) -->
            <?php if (!empty($start_date) && $starting_balance != 0): ?>
                <div style="text-align: center; font-size: 13px; color: var(--text-muted); padding: 0.5rem; border: 1px dashed var(--border-color); border-radius: 8px; margin-top: 1rem;">
                    Previous ledger balance before <?php echo date('d M Y', strtotime($start_date)); ?> was <strong>₹<?php echo number_format(abs($starting_balance), 2); ?></strong> <?php echo $starting_balance > 0 ? '(Receivable)' : '(Payable)'; ?>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

<!-- ==========================================
      MODALS: ADD TRANSACTION & REMINDERS
     ========================================== -->

<!-- Transaction Entry Modal -->
<div class="modal-overlay" id="transaction-modal">
    <div class="glass-card modal-container">
        <div class="modal-header">
            <h3 class="modal-title" id="transaction-modal-title">Record Transaction</h3>
            <button class="modal-close" onclick="closeModal('transaction-modal')">&times;</button>
        </div>
        <form id="transaction-form" onsubmit="handleSaveTransaction(event)">
            <input type="hidden" id="tx-type">
            <div class="form-group">
                <label class="form-label" for="tx-amount">Amount (₹) <span style="color: var(--color-gave);">*</span></label>
                <input type="number" step="0.01" min="0.01" id="tx-amount" class="form-input" required placeholder="0.00" style="font-size: 20px; font-weight: 700; height: 50px;">
            </div>
            
            <div class="form-group">
                <label class="form-label" for="tx-date">Date <span style="color: var(--color-gave);">*</span></label>
                <input type="date" id="tx-date" class="form-input" required value="<?php echo date('Y-m-d'); ?>">
            </div>

            <div class="form-group">
                <label class="form-label" for="tx-desc">Description / Note</label>
                <input type="text" id="tx-desc" class="form-input" placeholder="e.g. Rice & Flour purchase, invoice #102">
            </div>

            <div style="display: flex; gap: 1rem; justify-content: flex-end; margin-top: 1.5rem;">
                <button type="button" class="btn btn-secondary" onclick="closeModal('transaction-modal')">Cancel</button>
                <button type="submit" id="tx-submit-btn" class="btn btn-primary">Save Entry</button>
            </div>
        </form>
    </div>
</div>

<!-- Reminder Modal -->
<div class="modal-overlay" id="reminder-modal">
    <div class="glass-card modal-container" style="max-width: 500px;">
        <div class="modal-header">
            <h3 class="modal-title">Send Payment Reminder</h3>
            <button class="modal-close" onclick="closeModal('reminder-modal')">&times;</button>
        </div>
        
        <div style="margin-bottom: 1.5rem;">
            <label class="form-label">Message Preview:</label>
            <div style="background: var(--bg-secondary); border: 1px solid var(--border-color); border-radius: 8px; padding: 1rem; font-size: 14px; line-height: 1.6; color: var(--text-primary);">
                <span id="reminder-msg-preview"></span>
            </div>
        </div>

        <div style="display: flex; flex-direction: column; gap: 0.75rem;">
            <button onclick="sendWhatsAppReminder()" class="btn" style="background: #25d366; color: white; justify-content: flex-start; padding: 0.85rem 1.25rem;">
                <i data-lucide="message-square" style="width: 20px; height: 20px;"></i> Send via WhatsApp Web
            </button>
            
            <?php if (!empty($customer['email'])): ?>
                <button onclick="sendEmailReminder()" class="btn" style="background: var(--color-info); color: white; justify-content: flex-start; padding: 0.85rem 1.25rem;">
                    <i data-lucide="mail" style="width: 20px; height: 20px;"></i> Send via Email
                </button>
            <?php endif; ?>
            
            <button onclick="simulateSendReminder()" class="btn btn-secondary" style="justify-content: flex-start; padding: 0.85rem 1.25rem;">
                <i data-lucide="send" style="width: 20px; height: 20px; color: var(--accent-primary);"></i> Simulate Push Alert
            </button>
        </div>

        <div style="display: flex; justify-content: flex-end; margin-top: 1.5rem; border-top: 1px solid var(--border-color); padding-top: 1rem;">
            <button type="button" class="btn btn-secondary btn-sm" onclick="closeModal('reminder-modal')">Close</button>
        </div>
    </div>
</div>

<!-- AJAX API Handlers -->
<script>
    const customerId = <?php echo $customer_id; ?>;
    const customerName = <?php echo json_encode($customer['name']); ?>;
    const customerPhone = <?php echo json_encode($customer['phone']); ?>;
    const customerEmail = <?php echo json_encode($customer['email'] ?: ''); ?>;
    const netBalance = <?php echo $final_balance; ?>;
    const businessName = <?php echo json_encode($_SESSION['business_name']); ?>;

    // Open transaction modal (Gave vs Got)
    function openTransactionModal(type) {
        document.getElementById('transaction-form').reset();
        document.getElementById('tx-date').value = new Date().toISOString().substring(0, 10);
        document.getElementById('tx-type').value = type;

        const title = document.getElementById('transaction-modal-title');
        const submitBtn = document.getElementById('tx-submit-btn');

        if (type === 'gave') {
            title.innerText = "You Gave (Record Credit)";
            submitBtn.className = "btn btn-gave";
            submitBtn.innerHTML = "<i data-lucide='minus-circle'></i> Save Credit";
        } else {
            title.innerText = "You Got (Record Payment)";
            submitBtn.className = "btn btn-got";
            submitBtn.innerHTML = "<i data-lucide='plus-circle'></i> Save Payment";
        }

        if (typeof lucide !== 'undefined') lucide.createIcons();
        openModal('transaction-modal');
    }

    // Save transaction handler
    async function handleSaveTransaction(e) {
        e.preventDefault();

        const amount = parseFloat(document.getElementById('tx-amount').value);
        const transaction_date = document.getElementById('tx-date').value;
        const description = document.getElementById('tx-desc').value.trim();
        const type = document.getElementById('tx-type').value;

        const data = {
            customer_id: customerId,
            type: type,
            amount: amount,
            transaction_date: transaction_date,
            description: description
        };

        const response = await sendAPIRequest('api/add_transaction.php', data);
        if (response.success) {
            closeModal('transaction-modal');
            showToast('Transaction logged successfully!', 'success');
            setTimeout(() => window.location.reload(), 1000);
        } else {
            showToast(response.message || 'Failed to log transaction.', 'error');
        }
    }

    // Delete transaction handler
    function deleteTransaction(id) {
        if (confirm("Are you sure you want to delete this transaction entry? This cannot be undone.")) {
            (async () => {
                const response = await sendAPIRequest('api/delete_transaction.php', { id });
                if (response.success) {
                    showToast('Transaction deleted.', 'success');
                    setTimeout(() => window.location.reload(), 1000);
                } else {
                    showToast(response.message || 'Failed to delete entry.', 'error');
                }
            })();
        }
    }

    // Open reminder modal
    function openReminderModal() {
        const text = generateReminderMessage();
        document.getElementById('reminder-msg-preview').innerText = text;
        openModal('reminder-modal');
    }

    // Generate reminder text template
    function generateReminderMessage() {
        const amtStr = Math.abs(netBalance).toLocaleString('en-IN', { minimumFractionDigits: 2 });
        if (netBalance > 0) {
            return `Dear ${customerName}, a friendly reminder that you have an outstanding balance of ₹${amtStr} with ${businessName}. Please settle it at your earliest convenience. Thank you!`;
        } else if (netBalance < 0) {
            return `Dear ${customerName}, this is a statement note that your account with ${businessName} has a credit advance of ₹${amtStr}. Thank you!`;
        } else {
            return `Dear ${customerName}, your account ledger with ${businessName} is fully settled at ₹0.00. Thank you for your continued business!`;
        }
    }

    // Redirect to WhatsApp
    function sendWhatsAppReminder() {
        const text = encodeURIComponent(generateReminderMessage());
        // Standard WhatsApp web url (works on both mobile and desktop browser redirects)
        const url = `https://api.whatsapp.com/send?phone=${customerPhone.replace(/[^0-9]/g, '')}&text=${text}`;
        window.open(url, '_blank');
    }

    // Redirect to Mailto
    function sendEmailReminder() {
        if (!customerEmail) return;
        const subject = encodeURIComponent(`Statement Reminder - ${businessName}`);
        const body = encodeURIComponent(generateReminderMessage());
        const url = `mailto:${customerEmail}?subject=${subject}&body=${body}`;
        window.location.href = url;
    }

    // Simulate sending reminder via server alert
    async function simulateSendReminder() {
        const response = await sendAPIRequest('api/send_reminder.php', {
            customer_id: customerId,
            message: generateReminderMessage()
        });
        
        if (response.success) {
            closeModal('reminder-modal');
            showToast('Reminder alert simulated successfully!', 'success');
        } else {
            showToast(response.message || 'Failed to simulate reminder.', 'error');
        }
    }
</script>

<?php
// Load Footer
require_once 'includes/footer.php';
?>
