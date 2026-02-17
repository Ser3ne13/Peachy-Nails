<?php
// admin/pos.php
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once '../config/database.php';
require_once '../includes/functions.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../admin.php');
    exit();
}

$db = getDB();
$message = '';
$messageType = '';

// Get all services for POS
$services_query = "SELECT * FROM services WHERE stock > 0 ORDER BY category, service_name";
$services_stmt = $db->prepare($services_query);
$services_stmt->execute();
$services = $services_stmt->fetchAll(PDO::FETCH_ASSOC);

// Get all clients for quick selection
$clients_query = "SELECT client_id, full_name, phone FROM clients ORDER BY full_name LIMIT 20";
$clients_stmt = $db->prepare($clients_query);
$clients_stmt->execute();
$clients = $clients_stmt->fetchAll(PDO::FETCH_ASSOC);

// Get user info
$user_name = $_SESSION['user_name'] ?? 'User';
$user_initial = substr($user_name, 0, 1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Point of Sale - Peachy Nails Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/admin.css">
    <style>
        .pos-container {
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            gap: 1.5rem;
        }
        .service-card {
            background: #f9f9f9;
            border-radius: 10px;
            padding: 1rem;
            cursor: pointer;
            transition: all 0.3s;
            border: 2px solid transparent;
        }
        .service-card:hover {
            background: var(--lavender);
            transform: translateY(-2px);
        }
        .service-card.selected {
            border-color: var(--pink);
            background: rgba(255,154,162,0.1);
        }
        .cart-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.8rem 0;
            border-bottom: 1px solid #f0f0f0;
        }
        .cart-item:last-child {
            border-bottom: none;
        }
        .quantity-btn {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: var(--lavender);
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }
        .quantity-btn:hover {
            background: var(--pink);
            color: white;
        }
        .payment-option {
            padding: 0.8rem;
            border: 2px solid #ddd;
            border-radius: 8px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
        }
        .payment-option.selected {
            border-color: var(--pink);
            background: rgba(255,154,162,0.1);
        }
        .payment-option:hover {
            background: var(--lavender);
        }
        .receipt {
            font-family: monospace;
            background: #f9f9f9;
            padding: 1rem;
            border-radius: 8px;
            margin-top: 1rem;
            display: none;
        }
        .receipt pre {
            white-space: pre-wrap;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <nav class="sidebar" id="sidebar">
            <div class="logo-area">
                <div class="logo-icon">
                    <i class="fas fa-spa"></i>
                </div>
                <div class="logo-text">Peachy <span>POS</span></div>
            </div>
            
            <div class="nav-menu">
                <a href="dashboard.php" class="nav-item">
                    <div class="nav-icon"><i class="fas fa-chart-bar"></i></div>
                    <div class="nav-text">Dashboard</div>
                </a>
                <a href="pos.php" class="nav-item active">
                    <div class="nav-icon"><i class="fas fa-cash-register"></i></div>
                    <div class="nav-text">Point of Sale</div>
                </a>
                <a href="appointments.php" class="nav-item">
                    <div class="nav-icon"><i class="fas fa-calendar-check"></i></div>
                    <div class="nav-text">Appointments</div>
                </a>
                <a href="sales.php" class="nav-item">
                    <div class="nav-icon"><i class="fas fa-chart-line"></i></div>
                    <div class="nav-text">Sales History</div>
                </a>
                <a href="inventory.php" class="nav-item">
                    <div class="nav-icon"><i class="fas fa-boxes"></i></div>
                    <div class="nav-text">Inventory & Pricing</div>
                </a>
                <a href="employees.php" class="nav-item">
                    <div class="nav-icon"><i class="fas fa-user-tie"></i></div>
                    <div class="nav-text">Employees</div>
                </a>
                <a href="clients.php" class="nav-item">
                    <div class="nav-icon"><i class="fas fa-users"></i></div>
                    <div class="nav-text">Clients</div>
                </a>
                <a href="settings.php" class="nav-item">
                    <div class="nav-icon"><i class="fas fa-cog"></i></div>
                    <div class="nav-text">Settings</div>
                </a>
                <a href="../admin.php" class="nav-item">
                    <div class="nav-icon"><i class="fas fa-sign-out-alt"></i></div>
                    <div class="nav-text">Logout</div>
                </a>
            </div>
        </nav>
        
        <!-- Main Content -->
        <main class="main-content">
            <!-- Top Bar -->
            <div class="top-bar">
                <div class="page-title">
                    <h1>Point of Sale</h1>
                    <p>Process transactions quickly and easily</p>
                </div>
                
                <div class="admin-info">
                    <div class="menu-toggle" id="menu-toggle">
                        <i class="fas fa-bars"></i>
                    </div>
                    <div class="current-date">
                        <?php echo date('l, F j, Y'); ?>
                    </div>
                    <div class="admin-profile">
                        <div class="admin-avatar"><?php echo htmlspecialchars($user_initial); ?></div>
                        <div class="admin-name"><?php echo htmlspecialchars($user_name); ?></div>
                    </div>
                </div>
            </div>

            <?php if ($message): ?>
            <div class="alert alert-<?php echo $messageType; ?>"><?php echo $message; ?></div>
            <?php endif; ?>

            <!-- POS Container -->
            <div class="pos-container">
                <!-- Left Side - Services -->
                <div class="pos-services">
                    <h3 class="section-title">Select Services</h3>
                    
                    <!-- Customer Selection -->
                    <div style="margin-bottom: 1.5rem;">
                        <label for="clientSelect">Customer (Optional)</label>
                        <select id="clientSelect" class="form-control">
                            <option value="">Walk-in Customer</option>
                            <?php foreach ($clients as $client): ?>
                            <option value="<?php echo $client['client_id']; ?>">
                                <?php echo htmlspecialchars($client['full_name'] . ' - ' . $client['phone']); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <!-- Service Grid -->
                    <div class="services-grid" id="servicesGrid">
                        <?php foreach ($services as $service): ?>
                        <div class="service-card pos-service-card" 
                             data-id="<?php echo $service['service_id']; ?>"
                             data-name="<?php echo htmlspecialchars($service['service_name']); ?>"
                             data-price="<?php echo $service['price']; ?>"
                             data-cost="<?php echo $service['cost']; ?>"
                             data-stock="<?php echo $service['stock']; ?>">
                            <h4><?php echo htmlspecialchars($service['service_name']); ?></h4>
                            <p style="color: var(--light-text); font-size: 0.9rem; margin: 0.5rem 0;">
                                <?php echo htmlspecialchars(substr($service['description'] ?? '', 0, 50)); ?>
                            </p>
                            <div style="display: flex; justify-content: space-between; align-items: center;">
                                <span style="font-weight: 600; color: var(--pink);">₱<?php echo number_format($service['price']); ?></span>
                                <span class="stock-count <?php echo $service['stock'] <= 5 ? 'stock-low' : 'stock-high'; ?>">
                                    Stock: <?php echo $service['stock']; ?>
                                </span>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <!-- Right Side - Cart -->
                <div class="pos-cart">
                    <h3 class="section-title">Shopping Cart</h3>
                    
                    <!-- Cart Items -->
                    <div class="cart-items" id="cartItems">
                        <p style="text-align: center; color: var(--light-text);">Cart is empty. Select services to add.</p>
                    </div>
                    
                    <!-- Cart Totals -->
                    <div class="cart-total">
                        <div class="total-row">
                            <span>Subtotal:</span>
                            <span id="subtotal">₱0.00</span>
                        </div>
                        <div class="total-row">
                            <span>Discount:</span>
                            <span id="discount">₱0.00</span>
                        </div>
                        <div class="total-row grand-total">
                            <span>Total:</span>
                            <span id="total">₱0.00</span>
                        </div>
                    </div>
                    
                    <!-- Discount Input -->
                    <div style="margin: 1rem 0;">
                        <label for="discountInput">Discount Amount (₱)</label>
                        <input type="number" id="discountInput" class="form-control" min="0" step="1" value="0">
                    </div>
                    
                    <!-- Payment Method -->
                    <div class="payment-methods">
                        <h4>Payment Method</h4>
                        <div class="payment-options">
                            <div class="payment-option selected" data-method="cash">Cash</div>
                            <div class="payment-option" data-method="gcash">GCash</div>
                            <div class="payment-option" data-method="maya">Maya</div>
                            <div class="payment-option" data-method="bank">Bank Transfer</div>
                        </div>
                    </div>
                    
                    <!-- Reference Number (for digital payments) -->
                    <div id="referenceGroup" style="display: none; margin: 1rem 0;">
                        <label for="referenceNo">Reference Number</label>
                        <input type="text" id="referenceNo" class="form-control" placeholder="Enter reference number">
                    </div>
                    
                    <!-- Amount Paid & Change -->
                    <div style="margin: 1rem 0;">
                        <label for="amountPaid">Amount Paid (₱)</label>
                        <input type="number" id="amountPaid" class="form-control" min="0" step="1" value="0">
                    </div>
                    
                    <div class="change-row" style="margin: 1rem 0;">
                        <span>Change:</span>
                        <span id="changeAmount">₱0.00</span>
                    </div>
                    
                    <!-- Action Buttons -->
                    <div style="display: flex; gap: 1rem;">
                        <button class="btn btn-primary" id="processPayment" style="flex: 2;">
                            <i class="fas fa-check"></i> Process Payment
                        </button>
                        <button class="btn btn-danger" id="clearCart" style="flex: 1;">
                            <i class="fas fa-times"></i> Clear
                        </button>
                    </div>
                    
                    <!-- Receipt Display -->
                    <div class="receipt" id="receipt">
                        <h4 style="text-align: center;">🧾 Receipt</h4>
                        <pre id="receiptContent"></pre>
                        <button class="btn btn-primary" onclick="printReceipt()" style="width: 100%;">
                            <i class="fas fa-print"></i> Print Receipt
                        </button>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        // Cart state
        let cart = [];
        let selectedPayment = 'cash';
        let currentEmployee = <?php echo $_SESSION['user_id']; ?>;
        
        // DOM Elements
        const cartItems = document.getElementById('cartItems');
        const subtotalEl = document.getElementById('subtotal');
        const discountInput = document.getElementById('discountInput');
        const totalEl = document.getElementById('total');
        const amountPaid = document.getElementById('amountPaid');
        const changeAmount = document.getElementById('changeAmount');
        const referenceGroup = document.getElementById('referenceGroup');
        const referenceNo = document.getElementById('referenceNo');
        const receipt = document.getElementById('receipt');
        const receiptContent = document.getElementById('receiptContent');
        
        // Add to cart when service card is clicked
        document.querySelectorAll('.pos-service-card').forEach(card => {
            card.addEventListener('click', function() {
                const id = this.dataset.id;
                const name = this.dataset.name;
                const price = parseFloat(this.dataset.price);
                const cost = parseFloat(this.dataset.cost);
                const stock = parseInt(this.dataset.stock);
                
                // Check if already in cart
                const existing = cart.find(item => item.id === id);
                
                if (existing) {
                    if (existing.quantity < stock) {
                        existing.quantity++;
                    } else {
                        alert('Not enough stock!');
                        return;
                    }
                } else {
                    if (stock > 0) {
                        cart.push({
                            id: id,
                            name: name,
                            price: price,
                            cost: cost,
                            quantity: 1,
                            stock: stock
                        });
                    } else {
                        alert('Out of stock!');
                        return;
                    }
                }
                
                this.classList.add('selected');
                updateCart();
            });
        });
        
        // Update cart display
        function updateCart() {
            if (cart.length === 0) {
                cartItems.innerHTML = '<p style="text-align: center; color: var(--light-text);">Cart is empty. Select services to add.</p>';
                document.querySelectorAll('.pos-service-card').forEach(card => {
                    card.classList.remove('selected');
                });
            } else {
                let html = '';
                let subtotal = 0;
                
                cart.forEach(item => {
                    subtotal += item.price * item.quantity;
                    html += `
                        <div class="cart-item" data-id="${item.id}">
                            <div>
                                <div style="font-weight: 500;">${item.name}</div>
                                <div style="font-size: 0.9rem; color: var(--light-text);">₱${item.price.toLocaleString()} each</div>
                            </div>
                            <div class="cart-item-controls">
                                <button class="quantity-btn" onclick="updateQuantity('${item.id}', -1)">-</button>
                                <span style="min-width: 30px; text-align: center;">${item.quantity}</span>
                                <button class="quantity-btn" onclick="updateQuantity('${item.id}', 1)">+</button>
                                <span style="margin-left: 1rem; font-weight: 600;">₱${(item.price * item.quantity).toLocaleString()}</span>
                            </div>
                        </div>
                    `;
                });
                
                cartItems.innerHTML = html;
                
                // Update totals
                const discount = parseFloat(discountInput.value) || 0;
                const total = Math.max(0, subtotal - discount);
                
                subtotalEl.textContent = '₱' + subtotal.toLocaleString();
                totalEl.textContent = '₱' + total.toLocaleString();
                
                // Update change
                const paid = parseFloat(amountPaid.value) || 0;
                const change = Math.max(0, paid - total);
                changeAmount.textContent = '₱' + change.toLocaleString();
            }
        }
        
        // Update quantity
        function updateQuantity(id, delta) {
            const item = cart.find(i => i.id === id);
            if (item) {
                const newQty = item.quantity + delta;
                if (newQty <= 0) {
                    cart = cart.filter(i => i.id !== id);
                } else if (newQty <= item.stock) {
                    item.quantity = newQty;
                } else {
                    alert('Not enough stock!');
                }
            }
            updateCart();
        }
        
        // Discount input
        discountInput.addEventListener('input', updateCart);
        
        // Amount paid input
        amountPaid.addEventListener('input', updateCart);
        
        // Payment method selection
        document.querySelectorAll('.payment-option').forEach(opt => {
            opt.addEventListener('click', function() {
                document.querySelectorAll('.payment-option').forEach(o => o.classList.remove('selected'));
                this.classList.add('selected');
                selectedPayment = this.dataset.method;
                
                // Show reference for digital payments
                if (selectedPayment === 'gcash' || selectedPayment === 'maya' || selectedPayment === 'bank') {
                    referenceGroup.style.display = 'block';
                } else {
                    referenceGroup.style.display = 'none';
                    referenceNo.value = '';
                }
            });
        });
        
        // Clear cart
        document.getElementById('clearCart').addEventListener('click', function() {
            if (confirm('Clear cart?')) {
                cart = [];
                updateCart();
                discountInput.value = 0;
                amountPaid.value = 0;
                referenceNo.value = '';
                receipt.style.display = 'none';
            }
        });
        
        // Process payment
        document.getElementById('processPayment').addEventListener('click', function() {
            if (cart.length === 0) {
                alert('Cart is empty!');
                return;
            }
            
            const subtotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
            const discount = parseFloat(discountInput.value) || 0;
            const total = subtotal - discount;
            const paid = parseFloat(amountPaid.value) || 0;
            
            if (paid < total) {
                alert('Insufficient payment!');
                return;
            }
            
            // Validate reference for digital payments
            if ((selectedPayment === 'gcash' || selectedPayment === 'maya' || selectedPayment === 'bank') && !referenceNo.value) {
                alert('Please enter reference number');
                return;
            }
            
            // Generate transaction
            const transaction = {
                date: new Date().toLocaleString(),
                items: cart,
                subtotal: subtotal,
                discount: discount,
                total: total,
                paid: paid,
                change: paid - total,
                payment: selectedPayment,
                reference: referenceNo.value || 'N/A',
                cashier: '<?php echo $user_name; ?>'
            };
            
            // Display receipt
            let receiptHTML = '';
            receiptHTML += 'PEACHY NAILS STUDIO\n';
            receiptHTML += 'Quezon City, Philippines\n';
            receiptHTML += 'Date: ' + transaction.date + '\n';
            receiptHTML += 'Cashier: ' + transaction.cashier + '\n';
            receiptHTML += '--------------------------------\n';
            
            cart.forEach(item => {
                receiptHTML += `${item.name}\n`;
                receiptHTML += `  ${item.quantity} x ₱${item.price.toLocaleString()} = ₱${(item.price * item.quantity).toLocaleString()}\n`;
            });
            
            receiptHTML += '--------------------------------\n';
            receiptHTML += `Subtotal: ₱${subtotal.toLocaleString()}\n`;
            receiptHTML += `Discount: ₱${discount.toLocaleString()}\n`;
            receiptHTML += `Total: ₱${total.toLocaleString()}\n`;
            receiptHTML += `Paid: ₱${paid.toLocaleString()}\n`;
            receiptHTML += `Change: ₱${(paid - total).toLocaleString()}\n`;
            receiptHTML += `Payment: ${selectedPayment.toUpperCase()}\n`;
            if (referenceNo.value) {
                receiptHTML += `Ref No: ${referenceNo.value}\n`;
            }
            receiptHTML += '================================\n';
            receiptHTML += 'Thank you for your business!\n';
            receiptHTML += 'Follow us on IG: @peachynails\n';
            
            receiptContent.textContent = receiptHTML;
            receipt.style.display = 'block';
            
            // Here you would save to database
            // For now, we'll just show the receipt
        });
        
        // Print receipt
        function printReceipt() {
            const printWindow = window.open('', '_blank');
            printWindow.document.write('<html><head><title>Receipt</title>');
            printWindow.document.write('<style>body{font-family:monospace;padding:20px;}pre{white-space:pre-wrap;}</style>');
            printWindow.document.write('</head><body>');
            printWindow.document.write('<pre>' + receiptContent.textContent + '</pre>');
            printWindow.document.write('</body></html>');
            printWindow.document.close();
            printWindow.print();
        }
        
        // Mobile menu toggle
        document.getElementById('menu-toggle').addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('open');
        });
    </script>
</body>
</html>