<?php
// Customers Directory Page
require_once 'config/db.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';

require_login();

$user_id = $_SESSION['user_id'];
$search = trim($_GET['search'] ?? '');

// Fetch customers
$customers = get_customers_with_balances($pdo, $user_id, $search);

// Calculate aggregate customer metrics
$total_customers = count($customers);
$total_receivables = 0;
$total_payables = 0;

foreach ($customers as $c) {
    if ($c['balance'] > 0) {
        $total_receivables += $c['balance'];
    } elseif ($c['balance'] < 0) {
        $total_payables += abs($c['balance']);
    }
}

// Load Header
require_once 'includes/header.php';
?>

<!-- Page Header -->
<div class="page-header animate-fade-in">
    <div class="page-title-area">
        <h2>Customers</h2>
        <p>Manage contacts and review credit balances</p>
    </div>
    <div class="header-actions">
        <button onclick="openAddCustomerModal()" class="btn btn-primary">
            <i data-lucide="user-plus"></i> Add Customer
        </button>
    </div>
</div>

<!-- Customer List Subheader / Overview Grid -->
<div class="stats-grid animate-fade-in" style="animation-delay: 0.1s; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); margin-bottom: 1.5rem;">
    <div class="glass-card" style="padding: 1rem 1.25rem; display: flex; align-items: center; justify-content: space-between;">
        <div>
            <div style="font-size: 12px; color: var(--text-muted); text-transform: uppercase;">Total Customers</div>
            <div style="font-family: var(--font-heading); font-size: 20px; font-weight: 700; margin-top: 2px;" id="metric-total-customers"><?php echo $total_customers; ?></div>
        </div>
        <i data-lucide="users" style="color: var(--accent-primary); opacity: 0.8;"></i>
    </div>
    <div class="glass-card" style="padding: 1rem 1.25rem; display: flex; align-items: center; justify-content: space-between;">
        <div>
            <div style="font-size: 12px; color: var(--text-muted); text-transform: uppercase;">Total Receivable</div>
            <div class="value-gave" style="font-family: var(--font-heading); font-size: 20px; font-weight: 700; margin-top: 2px;">₹<?php echo number_format($total_receivables, 2); ?></div>
        </div>
        <i data-lucide="arrow-down-left" style="color: var(--color-gave); opacity: 0.8;"></i>
    </div>
    <div class="glass-card" style="padding: 1rem 1.25rem; display: flex; align-items: center; justify-content: space-between;">
        <div>
            <div style="font-size: 12px; color: var(--text-muted); text-transform: uppercase;">Total Payable</div>
            <div class="value-got" style="font-family: var(--font-heading); font-size: 20px; font-weight: 700; margin-top: 2px;">₹<?php echo number_format($total_payables, 2); ?></div>
        </div>
        <i data-lucide="arrow-up-right" style="color: var(--color-got); opacity: 0.8;"></i>
    </div>
</div>

<!-- Search and Filtering -->
<div class="customer-search-bar animate-fade-in" style="animation-delay: 0.15s; display: flex; gap: 1rem; flex-wrap: wrap; align-items: center; justify-content: space-between;">
    <div class="search-input-wrapper" style="flex: 1; min-width: 250px; margin-bottom: 0;">
        <i data-lucide="search" class="search-icon"></i>
        <input type="text" id="customer-search-input" class="form-input" placeholder="Search customer by name, phone or email..." oninput="filterCustomerCards()">
    </div>
    <div class="filter-chip-group">
        <button type="button" class="filter-chip active" id="btn-filter-all" onclick="setBalanceFilter('all')">All</button>
        <button type="button" class="filter-chip" id="btn-filter-receive" onclick="setBalanceFilter('receive')">To Receive</button>
        <button type="button" class="filter-chip" id="btn-filter-pay" onclick="setBalanceFilter('pay')">To Pay</button>
    </div>
</div>

<!-- Customer Cards Grid -->
<div class="animate-fade-in" style="animation-delay: 0.2s;">
    <?php if (empty($customers)): ?>
        <div id="empty-state-container" class="glass-card" style="text-align: center; color: var(--text-muted); padding: 4rem 1rem; margin-bottom: 2rem;">
            <i data-lucide="user-x" style="width: 48px; height: 48px; margin-bottom: 1rem; opacity: 0.5;"></i>
            <p style="font-weight: 500;">No customers found</p>
            <p style="font-size: 13px; margin-top: 4px;">Click "Add Customer" to begin building your digital ledger book.</p>
        </div>
        <div id="customer-cards-grid" class="grid-container" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 1.25rem;"></div>
    <?php else: ?>
        <div id="empty-state-container" class="glass-card" style="text-align: center; color: var(--text-muted); padding: 4rem 1rem; margin-bottom: 2rem; display: none;">
            <i data-lucide="user-x" style="width: 48px; height: 48px; margin-bottom: 1rem; opacity: 0.5;"></i>
            <p style="font-weight: 500;">No customers match your search</p>
        </div>
        <div id="customer-cards-grid" class="grid-container" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 1.25rem; margin-bottom: 2rem;">
            <?php foreach ($customers as $c): ?>
                <div class="glass-card customer-card animate-fade-in <?php echo $c['balance'] > 0 ? 'card-gave' : ($c['balance'] < 0 ? 'card-got' : ''); ?>" data-balance="<?php echo $c['balance']; ?>" data-name="<?php echo strtolower(htmlspecialchars($c['name'])); ?>" data-phone="<?php echo htmlspecialchars($c['phone']); ?>" data-email="<?php echo strtolower(htmlspecialchars($c['email'] ?: '')); ?>" style="padding: 1.25rem;">
                    
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1rem;">
                        <div style="min-width: 0;">
                            <h3 style="font-size: 16px; font-weight: 700; margin-bottom: 0.25rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                <?php echo htmlspecialchars($c['name']); ?>
                            </h3>
                            <div style="display: flex; align-items: center; gap: 4px; font-size: 12px; color: var(--text-muted);">
                                <i data-lucide="phone" style="width: 12px; height: 12px;"></i>
                                <span><?php echo htmlspecialchars($c['phone']); ?></span>
                            </div>
                            <?php if (!empty($c['email'])): ?>
                                <div style="display: flex; align-items: center; gap: 4px; font-size: 12px; color: var(--text-muted); margin-top: 2px;">
                                    <i data-lucide="mail" style="width: 12px; height: 12px;"></i>
                                    <span style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 160px;"><?php echo htmlspecialchars($c['email']); ?></span>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Initials Badge -->
                        <div style="width: 36px; height: 36px; border-radius: 50%; background: var(--accent-light); color: var(--accent-primary); display: flex; align-items: center; justify-content: center; font-weight: 700; font-family: var(--font-heading); font-size: 13px; flex-shrink: 0;">
                            <?php echo strtoupper(substr($c['name'], 0, 2)); ?>
                        </div>
                    </div>

                    <!-- Balance details -->
                    <div style="border-top: 1px solid var(--border-color); border-bottom: 1px solid var(--border-color); padding: 0.75rem 0; margin-bottom: 1rem; display: flex; justify-content: space-between; align-items: center;">
                        <span style="font-size: 13px; color: var(--text-secondary);">Balance:</span>
                        <div>
                            <?php if ($c['balance'] > 0): ?>
                                <span class="badge badge-gave" style="font-size: 13px;">Receive ₹<?php echo number_format($c['balance'], 2); ?></span>
                            <?php elseif ($c['balance'] < 0): ?>
                                <span class="badge badge-got" style="font-size: 13px;">Pay ₹<?php echo number_format(abs($c['balance']), 2); ?></span>
                            <?php else: ?>
                                <span class="badge" style="background: var(--bg-secondary); color: var(--text-muted); font-size: 13px;">Settled (₹0.00)</span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div style="display: flex; gap: 0.5rem; justify-content: space-between; align-items: center;">
                        <a href="ledger.php?id=<?php echo $c['id']; ?>" class="btn btn-secondary btn-sm" style="flex: 1; text-align: center;">
                            <i data-lucide="book-open" style="width: 14px;"></i> View Ledger
                        </a>
                        <button 
                            onclick="openEditCustomerModal(this)" 
                            data-id="<?php echo $c['id']; ?>"
                            data-name="<?php echo htmlspecialchars($c['name'], ENT_QUOTES); ?>"
                            data-phone="<?php echo htmlspecialchars($c['phone'], ENT_QUOTES); ?>"
                            data-email="<?php echo htmlspecialchars($c['email'] ?: '', ENT_QUOTES); ?>"
                            class="btn btn-secondary btn-sm btn-icon" 
                            title="Edit Customer">
                            <i data-lucide="edit-3" style="width: 14px; height: 14px;"></i>
                        </button>
                        <button 
                            onclick="deleteCustomer(this)" 
                            data-id="<?php echo $c['id']; ?>"
                            data-name="<?php echo htmlspecialchars($c['name'], ENT_QUOTES); ?>"
                            class="btn btn-secondary btn-sm btn-icon" 
                            style="color: var(--color-gave);" 
                            title="Delete Customer">
                            <i data-lucide="trash-2" style="width: 14px; height: 14px;"></i>
                        </button>
                    </div>

                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<!-- ==========================================
      MODALS: ADD & EDIT CUSTOMER
     ========================================== -->

<!-- Add Customer Modal -->
<div class="modal-overlay" id="add-customer-modal">
    <div class="glass-card modal-container">
        <div class="modal-header">
            <h3 class="modal-title">Add New Customer</h3>
            <button class="modal-close" onclick="closeModal('add-customer-modal')">&times;</button>
        </div>
        <form id="add-customer-form" onsubmit="handleAddCustomer(event)">
            <div class="form-group">
                <label class="form-label" for="add-cust-name">Name <span style="color: var(--color-gave);">*</span></label>
                <input type="text" id="add-cust-name" class="form-input" required placeholder="Customer full name">
            </div>
            <div class="form-group">
                <label class="form-label" for="add-cust-phone">Phone Number <span style="color: var(--color-gave);">*</span></label>
                <input type="tel" id="add-cust-phone" class="form-input" required placeholder="e.g. 9876543210" pattern="[0-9+\s\-]{6,20}">
            </div>
            <div class="form-group">
                <label class="form-label" for="add-cust-email">Email Address</label>
                <input type="email" id="add-cust-email" class="form-input" placeholder="e.g. name@domain.com (Optional)">
            </div>
            <div style="display: flex; gap: 1rem; justify-content: flex-end; margin-top: 1.5rem;">
                <button type="button" class="btn btn-secondary" onclick="closeModal('add-customer-modal')">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Customer</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Customer Modal -->
<div class="modal-overlay" id="edit-customer-modal">
    <div class="glass-card modal-container">
        <div class="modal-header">
            <h3 class="modal-title">Edit Customer Details</h3>
            <button class="modal-close" onclick="closeModal('edit-customer-modal')">&times;</button>
        </div>
        <form id="edit-customer-form" onsubmit="handleEditCustomer(event)">
            <input type="hidden" id="edit-cust-id">
            <div class="form-group">
                <label class="form-label" for="edit-cust-name">Name <span style="color: var(--color-gave);">*</span></label>
                <input type="text" id="edit-cust-name" class="form-input" required placeholder="Customer full name">
            </div>
            <div class="form-group">
                <label class="form-label" for="edit-cust-phone">Phone Number <span style="color: var(--color-gave);">*</span></label>
                <input type="tel" id="edit-cust-phone" class="form-input" required placeholder="e.g. 9876543210" pattern="[0-9+\s\-]{6,20}">
            </div>
            <div class="form-group">
                <label class="form-label" for="edit-cust-email">Email Address</label>
                <input type="email" id="edit-cust-email" class="form-input" placeholder="e.g. name@domain.com (Optional)">
            </div>
            <div style="display: flex; gap: 1rem; justify-content: flex-end; margin-top: 1.5rem;">
                <button type="button" class="btn btn-secondary" onclick="closeModal('edit-customer-modal')">Cancel</button>
                <button type="submit" class="btn btn-primary">Update Details</button>
            </div>
        </form>
    </div>
</div>

<!-- Floating Action Button (FAB) for adding new customer -->
<button onclick="openAddCustomerModal()" class="fab-btn" title="Add Customer">
    <i data-lucide="plus" style="width: 24px; height: 24px;"></i>
</button>

<!-- AJAX API Handlers -->
<script>
    let activeBalanceFilter = 'all';

    function setBalanceFilter(filterType) {
        activeBalanceFilter = filterType;
        
        // Remove active states from all filter chips
        document.querySelectorAll('.filter-chip').forEach(btn => btn.classList.remove('active', 'active-receive', 'active-pay'));
        
        const btnAll = document.getElementById('btn-filter-all');
        const btnReceive = document.getElementById('btn-filter-receive');
        const btnPay = document.getElementById('btn-filter-pay');
        
        if (filterType === 'all') {
            btnAll.classList.add('active');
        } else if (filterType === 'receive') {
            btnReceive.classList.add('active-receive');
        } else if (filterType === 'pay') {
            btnPay.classList.add('active-pay');
        }
        
        filterCustomerCards();
    }

    // Live Search & Filter for Customer Cards
    function filterCustomerCards() {
        const query = document.getElementById('customer-search-input').value.toLowerCase().trim();
        const cards = document.querySelectorAll('.customer-card');
        const grid = document.getElementById('customer-cards-grid');
        const emptyState = document.getElementById('empty-state-container');
        
        let visibleCount = 0;
        
        cards.forEach(card => {
            const name = card.dataset.name;
            const phone = card.dataset.phone;
            const email = card.dataset.email;
            const balance = parseFloat(card.dataset.balance);
            
            // Match search text query
            const matchesSearch = name.includes(query) || phone.includes(query) || email.includes(query);
            
            // Match balance condition
            let matchesFilter = true;
            if (activeBalanceFilter === 'receive') {
                matchesFilter = balance > 0;
            } else if (activeBalanceFilter === 'pay') {
                matchesFilter = balance < 0;
            }
            
            if (matchesSearch && matchesFilter) {
                if (card.style.display === 'none' || !card.style.display) {
                    card.style.display = 'block';
                    if (typeof gsap !== 'undefined') {
                        gsap.fromTo(card, 
                            { scale: 0.9, opacity: 0 },
                            { scale: 1, opacity: 1, duration: 0.35, ease: "power2.out" }
                        );
                    }
                }
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });

        if (visibleCount === 0) {
            emptyState.style.display = 'block';
            if (grid) grid.style.display = 'none';
        } else {
            emptyState.style.display = 'none';
            if (grid) grid.style.display = 'grid';
        }
    }

    // Modal Trigger: Add
    function openAddCustomerModal() {
        document.getElementById('add-customer-form').reset();
        openModal('add-customer-modal');
    }

    // Modal Trigger: Edit
    function openEditCustomerModal(btn) {
        const id = btn.getAttribute('data-id');
        const name = btn.getAttribute('data-name');
        const phone = btn.getAttribute('data-phone');
        const email = btn.getAttribute('data-email');
        
        document.getElementById('edit-cust-id').value = id;
        document.getElementById('edit-cust-name').value = name;
        document.getElementById('edit-cust-phone').value = phone;
        document.getElementById('edit-cust-email').value = email;
        openModal('edit-customer-modal');
    }

    // AJAX Form Submit: Add Customer
    async function handleAddCustomer(e) {
        e.preventDefault();
        
        const name = document.getElementById('add-cust-name').value.trim();
        const phone = document.getElementById('add-cust-phone').value.trim();
        const email = document.getElementById('add-cust-email').value.trim();

        const data = { name, phone, email };
        
        const response = await sendAPIRequest('api/add_customer.php', data);
        if (response.success) {
            closeModal('add-customer-modal');
            showToast('Customer added successfully!', 'success');
            // Reload page to reflect totals and updated list
            setTimeout(() => window.location.reload(), 1000);
        } else {
            showToast(response.message || 'Failed to add customer.', 'error');
        }
    }

    // AJAX Form Submit: Edit Customer
    async function handleEditCustomer(e) {
        e.preventDefault();
        
        const id = document.getElementById('edit-cust-id').value;
        const name = document.getElementById('edit-cust-name').value.trim();
        const phone = document.getElementById('edit-cust-phone').value.trim();
        const email = document.getElementById('edit-cust-email').value.trim();

        const data = { id, name, phone, email };
        
        const response = await sendAPIRequest('api/edit_customer.php', data);
        if (response.success) {
            closeModal('edit-customer-modal');
            showToast('Customer details updated!', 'success');
            setTimeout(() => window.location.reload(), 1000);
        } else {
            showToast(response.message || 'Failed to update customer.', 'error');
        }
    }

    // AJAX Action: Delete Customer
    function deleteCustomer(btn) {
        const id = btn.getAttribute('data-id');
        const name = btn.getAttribute('data-name');
        if (confirm(`Are you absolutely sure you want to delete "${name}"?\nAll recorded transactions for this customer will be permanently removed.`)) {
            (async () => {
                const response = await sendAPIRequest('api/delete_customer.php', { id });
                if (response.success) {
                    showToast('Customer deleted successfully.', 'success');
                    setTimeout(() => window.location.reload(), 1000);
                } else {
                    showToast(response.message || 'Failed to delete customer.', 'error');
                }
            })();
        }
    }
</script>

<?php
// Load Footer
require_once 'includes/footer.php';
?>
