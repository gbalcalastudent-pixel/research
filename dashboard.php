<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$services = [
    "Print", "ID/ Picture Printing", "Photocopy", "Book Binding", 
    "T-Shirt Printing", "Sublimation", "Laminate", "Layout", "Others"
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BrunStar POS - Enhanced ID Printing</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-blue: #1182d5;
            --hover-blue: #007bff;
            --bg-gradient: linear-gradient(135deg, #f0f7ff 0%, #ffffff 100%);
            --sidebar-bg: #dbeafe;
            --card-border: #e2e8f0;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', sans-serif; }
        body { background: var(--bg-gradient); height: 100vh; display: flex; flex-direction: column; overflow: hidden; }

        header { background: white; padding: 10px 40px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.05); z-index: 10; }
        .logo { font-size: 1.4rem; font-weight: bold; }
        .logo span { color: var(--primary-blue); }
        nav { display: flex; gap: 30px; }
        .nav-link { text-decoration: none; color: #666; font-size: 0.85rem; text-align: center; }
        .nav-link i { display: block; font-size: 1.2rem; margin-bottom: 3px; }

        .wrapper { display: flex; flex: 1; padding: 20px; gap: 25px; overflow: hidden; }
        .sidebar { width: 260px; background: var(--sidebar-bg); border: 2px solid #60a5fa; border-radius: 12px; padding: 15px; overflow-y: auto; }
        .service-item { width: 100%; background: #e5e7eb; border: none; padding: 12px; margin-bottom: 8px; border-radius: 8px; text-align: left; font-weight: 600; cursor: pointer; transition: 0.2s; }
        .service-item:hover { background: #d1d5db; transform: translateX(5px); }
        .service-item.active { background: var(--primary-blue); color: white; }

        .content { flex: 1; overflow-y: auto; display: grid; grid-template-columns: 1fr 350px; gap: 20px; }
        .card { background: white; border-radius: 15px; border: 1px solid var(--card-border); padding: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); height: fit-content; }
        .card-title { font-weight: bold; margin-bottom: 15px; border-bottom: 1px solid #f1f5f9; padding-bottom: 10px; display: flex; align-items: center; gap: 10px; }

        label { font-size: 0.85rem; color: #666; font-weight: bold; display: block; margin-bottom: 5px; }
        .toggle-container { display: flex; background: #f1f5f9; padding: 4px; border-radius: 10px; margin-bottom: 15px; }
        .toggle-btn { flex: 1; border: none; padding: 10px; border-radius: 8px; cursor: pointer; background: transparent; font-size: 0.75rem; }
        .toggle-btn.active { background: white; box-shadow: 0 2px 5px rgba(0,0,0,0.1); font-weight: bold; color: var(--primary-blue); }

        select, input { width: 100%; padding: 10px; border-radius: 10px; border: 1px solid #cbd5e1; margin-bottom: 15px; outline: none; }
        .price-summary { background: #f0f9ff; border-radius: 10px; padding: 15px; display: flex; justify-content: space-between; margin-bottom: 15px; }
        .total-price { color: var(--primary-blue); font-weight: bold; }

        .btn-add { width: 100%; padding: 14px; background: var(--primary-blue); color: white; border: none; border-radius: 10px; font-weight: bold; cursor: pointer; }
        .btn-complete { width: 100%; padding: 14px; background: #22c55e; color: white; border: none; border-radius: 10px; font-weight: bold; cursor: pointer; margin-top: 10px; }

        .cart-list { max-height: 400px; overflow-y: auto; margin-bottom: 15px; }
        .cart-item { display: flex; justify-content: space-between; align-items: center; padding: 10px 0; border-bottom: 1px dotted #ccc; font-size: 0.85rem; }
        .remove-item { color: #ff4d4d; cursor: pointer; }

        optgroup { font-style: normal; font-weight: bold; color: var(--primary-blue); }
    </style>
</head>
<body>

    <header>
        <div class="logo">Brun<span>Star Printing Shop</span></div>
        <nav>
            <a href="#" class="nav-link"><i class="fa-solid fa-house"></i>Home</a>
            <a href="#" class="nav-link"><i class="fa-solid fa-file-invoice-dollar"></i>Sales</a>
            <a href="logout.php" class="nav-link"><i class="fa-solid fa-right-from-bracket"></i>Logout</a>
        </nav>
    </header>

    <div class="wrapper">
        <aside class="sidebar">
            <h2 style="font-size: 0.8rem; margin-bottom: 10px; color: #555;">SERVICES</h2>
            <?php foreach($services as $index => $s): ?>
                <button class="service-item <?php echo $index === 0 ? 'active' : ''; ?>" onclick="selectService('<?php echo $s; ?>', this)">
                    <?php echo $s; ?>
                </button>
            <?php endforeach; ?>
        </aside>

        <main class="content">
            <div class="card">
                <div class="card-title" id="selected-service-title"><i class="fa-solid fa-print"></i> Print</div>
                <div id="dynamic-fields"></div>
                <div class="price-summary">
                    <span>Price per unit: <b id="unit-price">P0.00</b></span>
                    <span class="total-price">Item Total: <span id="item-total">P0.00</span></span>
                </div>
                <button class="btn-add" onclick="addToCart()"><i class="fa-solid fa-plus-circle"></i> Add to Transaction</button>
            </div>

            <div class="card">
                <div class="card-title">Current Transaction</div>
                <div id="cart-container">
                    <div class="cart-empty" id="empty-msg" style="text-align: center; padding: 20px; color: #999;">
                        <i class="fa-solid fa-shopping-cart" style="font-size: 2rem;"></i>
                        <p>Cart is empty</p>
                    </div>
                    <div class="cart-list" id="cart-list"></div>
                </div>
                <div style="display: flex; justify-content: space-between; font-weight: bold; border-top: 2px solid #eee; padding-top: 10px;">
                    <span>Grand Total:</span>
                    <span class="total-price" id="grand-total">P0.00</span>
                </div>
                <button class="btn-complete" onclick="checkout()">Complete Transaction</button>
            </div>
        </main>
    </div>

    <script>
        let currentService = "Print";
        let basePrice = 0;
        let dslrAddon = 0;
        let sideMultiplier = 1; // Default to single side
        let cart = [];

        const serviceConfigs = {
            "Print": {
                icon: "fa-print",
                defaultPrice: 2,
                fields: `
                    <label>Print Type</label>
                    <div class="toggle-container">
                        <button class="toggle-btn active" onclick="updateBasePrice(2, this)">B&W (P2)</button>
                        <button class="toggle-btn" onclick="updateBasePrice(5, this)">Colored (P5)</button>
                    </div>
                    <label>Paper Size</label>
                    <select id="paper-size"><option>Short/A4</option><option>Long</option><option>Photopaper</option></select>`
            },
            "ID/ Picture Printing": {
                icon: "fa-image",
                defaultPrice: 35,
                fields: `
                    <label>Service Type</label>
                    <div class="toggle-container">
                        <button class="toggle-btn active" onclick="setDslr(0, this)">Print/Develop Only</button>
                        <button class="toggle-btn" onclick="setDslr(25, this)">With DSLR Picture (+P25)</button>
                    </div>
                    <label>Package Selection</label>
                    <select id="id-package" onchange="updateBasePrice(parseFloat(this.options[this.selectedIndex].dataset.price), null)">
                        <optgroup label="REGULAR">
                            <option data-price="35">R1 2x2 (4 pcs) - P35</option>
                            <option data-price="50">R2 2x2 (6 pcs) - P50</option>
                            <option data-price="35">R3 Passport Size (4 pcs) - P35</option>
                            <option data-price="50">R4 Passport Size (6 pcs) - P50</option>
                            <option data-price="40">R5 1x1 (16 pcs) - P40</option>
                        </optgroup>
                        <optgroup label="COMBO">
                            <option data-price="40">C1 1x1 (8pcs) & 2x2 (2pcs) - P40</option>
                            <option data-price="55">C2 1x1 (8pcs) & 2x2 (4pcs) - P55</option>
                            <option data-price="40">C3 1x1 (8pcs) & Passport (2pcs) - P40</option>
                            <option data-price="55">C4 1x1 (8pcs) & Passport (4pcs) - P55</option>
                            <option data-price="40">C5 2x2 (2pcs) & Passport (2pcs) - P40</option>
                            <option data-price="55">C6 2x2 (4pcs) & Passport (2pcs) - P55</option>
                            <option data-price="55">C7 Passport (4pcs) & 2x2 (2pcs) - P55</option>
                        </optgroup>
                    </select>`
            },
            "Photocopy": {
                icon: "fa-copy",
                defaultPrice: 1,
                fields: `
                    <label>Color Mode</label>
                    <div class="toggle-container">
                        <button class="toggle-btn active" onclick="updateBasePrice(1, this)">B&W (P1)</button>
                        <button class="toggle-btn" onclick="updateBasePrice(2, this)">Colored (P2)</button>
                    </div>
                    <label>Side Mode</label>
                    <div class="toggle-container">
                        <button class="toggle-btn active" onclick="updateSideMultiplier(1, this)">Single Side</button>
                        <button class="toggle-btn" onclick="updateSideMultiplier(2, this)">Back-to-Back</button>
                    </div>`
            },
            "Laminate": {
                icon: "fa-layer-group",
                defaultPrice: 20,
                fields: `
                    <label>Size</label>
                    <select id="lam-size" onchange="updateBasePrice(this.value == 'ID' ? 20 : 45, null)">
                        <option value="ID">ID Size (P20)</option>
                        <option value="A4">A4 Size (P45)</option>
                    </select>`
            }
        };

        function selectService(name, btn) {
            currentService = name;
            dslrAddon = 0; 
            sideMultiplier = 1; // Reset multiplier when switching services
            document.querySelectorAll('.service-item').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            const config = serviceConfigs[name] || { icon: "fa-tag", defaultPrice: 0, fields: "<label>Notes</label><input type='text' id='notes'>" };
            document.getElementById('selected-service-title').innerHTML = `<i class="fa-solid ${config.icon}"></i> ${name}`;
            document.getElementById('dynamic-fields').innerHTML = config.fields + `
                <label>Quantity</label>
                <input type="number" id="qty" value="1" min="1" oninput="calculateItemTotal()">`;

            basePrice = config.defaultPrice;
            updatePriceDisplay();
        }

        function setDslr(amount, btn) {
            dslrAddon = amount;
            btn.parentElement.querySelectorAll('.toggle-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            updatePriceDisplay();
        }

        function updateSideMultiplier(m, btn) {
            sideMultiplier = m;
            btn.parentElement.querySelectorAll('.toggle-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            updatePriceDisplay();
        }

        function updateBasePrice(price, btn) {
            basePrice = price;
            if(btn) {
                btn.parentElement.querySelectorAll('.toggle-btn').forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
            }
            updatePriceDisplay();
        }

        function updatePriceDisplay() {
            let unit;
            if (currentService === "Photocopy") {
                unit = basePrice * sideMultiplier;
            } else {
                unit = basePrice + dslrAddon;
            }
            document.getElementById('unit-price').innerText = "P" + unit.toFixed(2);
            calculateItemTotal();
        }

        function calculateItemTotal() {
            let qty = document.getElementById('qty').value || 1;
            let unit = (currentService === "Photocopy") ? (basePrice * sideMultiplier) : (basePrice + dslrAddon);
            let total = unit * qty;
            document.getElementById('item-total').innerText = "P" + total.toFixed(2);
        }

        function addToCart() {
            let qty = parseInt(document.getElementById('qty').value);
            let unit = (currentService === "Photocopy") ? (basePrice * sideMultiplier) : (basePrice + dslrAddon);
            let total = unit * qty;
            let details = "";
            const selects = document.querySelectorAll('#dynamic-fields select');
            selects.forEach(s => details += s.options[s.selectedIndex].text + " ");
            
            if(currentService === "Photocopy" && sideMultiplier === 2) details += "(Back-to-Back) ";
            if(dslrAddon > 0) details += "(With DSLR) ";

            cart.push({ name: currentService, details: details.trim(), qty: qty, total: total });
            updateCartUI();
        }

        function updateCartUI() {
            const list = document.getElementById('cart-list');
            const emptyMsg = document.getElementById('empty-msg');
            list.innerHTML = "";
            let grandTotal = 0;
            if (cart.length > 0) {
                emptyMsg.style.display = "none";
                cart.forEach((item, index) => {
                    grandTotal += item.total;
                    list.innerHTML += `
                        <div class="cart-item">
                            <div><b>${item.qty}x ${item.name}</b><br><small>${item.details}</small></div>
                            <span>P${item.total.toFixed(2)} <i class="fa-solid fa-trash remove-item" onclick="removeItem(${index})"></i></span>
                        </div>`;
                });
            } else { emptyMsg.style.display = "block"; }
            document.getElementById('grand-total').innerText = "P" + grandTotal.toFixed(2);
        }

        function removeItem(index) { cart.splice(index, 1); updateCartUI(); }
        function checkout() { 
            if (cart.length === 0) return alert("Cart is empty!");
            alert("Completed! Total: " + document.getElementById('grand-total').innerText);
            cart = []; updateCartUI(); 
        }

        window.onload = () => selectService("Print", document.querySelector('.service-item'));
    </script>
</body>
</html>