document.addEventListener("DOMContentLoaded", function () {
    const backToTopBtn = document.getElementById("backToTop");
    if (backToTopBtn) {
        window.addEventListener("scroll", function () {
            backToTopBtn.style.display = window.pageYOffset > 300 ? "flex" : "none";
        });

        backToTopBtn.addEventListener("click", function () {
            window.scrollTo({ top: 0, behavior: "smooth" });
        });
    }

    const cartIconBtn = document.getElementById("cart-icon-btn");
    const closeCartBtn = document.getElementById("close-cart-btn");
    const mobileMenuToggle = document.getElementById("mobile-menu-toggle");
    const mainNavMenu = document.getElementById("main-nav-menu");
    const continueShoppingBtn = document.getElementById("continue-shopping");
    const cartDrawer = document.getElementById("cart-drawer");
    const cartOverlay = document.getElementById("cart-drawer-overlay");

    function openCart() {
        if (cartDrawer) cartDrawer.classList.add("open");
        if (cartOverlay) cartOverlay.classList.add("open");
    }

    function closeCart() {
        if (cartDrawer) cartDrawer.classList.remove("open");
        if (cartOverlay) cartOverlay.classList.remove("open");
    }

    if (cartIconBtn) cartIconBtn.addEventListener("click", function (e) {
        e.preventDefault();
        openCart();
    });
    if (closeCartBtn) closeCartBtn.addEventListener("click", closeCart);

    if (mobileMenuToggle && mainNavMenu) {
        mobileMenuToggle.addEventListener("click", function () {
            const isOpen = mainNavMenu.classList.toggle("mobile-open");
            mobileMenuToggle.classList.toggle("active", isOpen);
            mobileMenuToggle.setAttribute("aria-expanded", isOpen ? "true" : "false");
        });

        document.addEventListener("click", function (event) {
            if (window.innerWidth <= 992 && !mainNavMenu.contains(event.target) && !mobileMenuToggle.contains(event.target)) {
                mainNavMenu.classList.remove("mobile-open");
                mobileMenuToggle.classList.remove("active");
                mobileMenuToggle.setAttribute("aria-expanded", "false");
            }
        });

        window.addEventListener("resize", function () {
            if (window.innerWidth > 992) {
                mainNavMenu.classList.remove("mobile-open");
                mobileMenuToggle.classList.remove("active");
                mobileMenuToggle.setAttribute("aria-expanded", "false");
            }
        });
    }
    if (continueShoppingBtn) continueShoppingBtn.addEventListener("click", closeCart);
    if (cartOverlay) cartOverlay.addEventListener("click", closeCart);

    let cart = JSON.parse(localStorage.getItem("velora_cart")) || [];

    const dbProducts = (window.quizProductData && typeof window.quizProductData === "object")
        ? window.quizProductData
        : {
            1: { name: "Effie Retinol Serum", price: 450.00, image: "assets/images/default-product.svg" },
            2: { name: "Anua Niacinamide 10% + TXA 4 Serum", price: 520.00, image: "assets/images/default-product.svg" },
            3: { name: "Velora Hydrating Gentle Cleanser", price: 290.00, image: "assets/images/default-product.svg" }
        };

    function updateCartUI() {
        const cartItemsContainer = document.getElementById("cart-drawer-items");
        const cartCountBadge = document.getElementById("cart-count");
        const drawerCount = document.getElementById("cart-drawer-count");
        const subtotalVal = document.getElementById("cart-subtotal-val");

        if (!cartItemsContainer || !cartCountBadge || !drawerCount || !subtotalVal) {
            return;
        }

        cartItemsContainer.innerHTML = "";
        let totalItems = 0;
        let totalPrice = 0.00;

        if (cart.length === 0) {
            cartItemsContainer.innerHTML = `
                <div class="empty-cart-message">
                    <i class="fas fa-shopping-basket"></i>
                    <p>حقيبة التسوق فارغة حالياً</p>
                </div>
            `;
        } else {
            cart.forEach(function (item) {
                const product = dbProducts[item.id];
                if (!product) return;

                totalItems += item.qty;
                totalPrice += product.price * item.qty;

                cartItemsContainer.innerHTML += `
                    <div class="cart-item">
                        <img src="${product.image || 'assets/images/default-product.svg'}" alt="${product.name}" class="cart-item-img" onerror="this.onerror=null; this.src='assets/images/default-product.svg';">
                        <div class="cart-item-details">
                            <h4 class="cart-item-title">${product.name}</h4>
                            <div class="cart-item-price">${product.price.toFixed(2)} ج.م</div>
                            <div class="cart-item-control">
                                <div style="display:flex; align-items:center;">
                                    <button class="cart-qty-btn" onclick="changeQty(${item.id}, -1)">-</button>
                                    <span class="cart-qty-val">${item.qty}</span>
                                    <button class="cart-qty-btn" onclick="changeQty(${item.id}, 1)">+</button>
                                </div>
                                <button class="remove-item-btn" onclick="removeFromCart(${item.id})">
                                    <i class="far fa-trash-alt"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                `;
            });
        }

        cartCountBadge.textContent = totalItems;
        drawerCount.textContent = totalItems;
        subtotalVal.textContent = totalPrice.toFixed(2) + " ج.م";
        localStorage.setItem("velora_cart", JSON.stringify(cart));
    }

    window.addToCart = function (productId, qty = 1) {
        const existingItem = cart.find(function (item) {
            return item.id === productId;
        });

        if (existingItem) {
            existingItem.qty += qty;
        } else {
            cart.push({ id: productId, qty: qty });
        }

        updateCartUI();
        openCart();
    };

    window.changeQty = function (productId, amount) {
        const item = cart.find(function (entry) {
            return entry.id === productId;
        });

        if (!item) return;

        item.qty += amount;
        if (item.qty <= 0) {
            window.removeFromCart(productId);
        } else if (item.qty > 10) {
            item.qty = 10;
            alert("الحد الأقصى المسموح به هو 10 قطع");
        } else {
            updateCartUI();
        }
    };

    window.removeFromCart = function (productId) {
        cart = cart.filter(function (entry) {
            return entry.id !== productId;
        });
        updateCartUI();
    };

    document.querySelectorAll(".btn-add-to-cart").forEach(function (button) {
        button.addEventListener("click", function () {
            const productId = parseInt(this.getAttribute("data-id"), 10);
            window.addToCart(productId, 1);
        });
    });

    updateCartUI();

    const optionButtons = document.querySelectorAll(".quiz-option-btn");
    const resultContainer = document.getElementById("quiz-result-container");

    optionButtons.forEach(function (button) {
        button.addEventListener("click", function () {
            optionButtons.forEach(function (btn) {
                btn.style.borderColor = "var(--border-color)";
            });
            this.style.borderColor = "var(--primary-color)";

            const recommendedId = parseInt(this.getAttribute("data-recommended-id"), 10);
            const product = dbProducts[recommendedId];

            if (!product || !resultContainer) return;

            resultContainer.innerHTML = `
                <div style="text-align: center; max-width: 500px; margin: 0 auto; animation: fadeInRight 0.5s ease-out;">
                    <span style="color: var(--primary-color); font-weight: bold; font-size: 1.1rem; display: block; margin-bottom: 15px;">🌟 المنتج المرشح لكِ بعناية:</span>
                    <img src="${product.image || 'assets/images/default-product.svg'}" alt="${product.name}" style="max-height: 180px; margin: 0 auto 15px; object-fit: contain; border-radius: 12px; display: block;" onerror="this.onerror=null; this.src='assets/images/default-product.svg';">
                    <h4 style="font-family: var(--font-en); font-size: 1.3rem; margin-bottom: 8px;">${product.name}</h4>
                    <p style="font-size: 0.9rem; color: var(--text-muted); margin-bottom: 20px;">الخيار الأمثل والأنسب لعلاج مشكلتكِ الحالية واستعادة نضارة وجهكِ.</p>
                    <div style="display:flex; justify-content:center; gap:10px;">
                        <a href="product-details.php?id=${recommendedId}" class="btn btn-outline" style="padding: 8px 15px; font-size: 0.85rem;">التفاصيل <i class="fas fa-eye"></i></a>
                        <button onclick="addToCart(${recommendedId}, 1)" class="btn btn-primary" style="padding: 8px 15px; font-size: 0.85rem;">أضيفي للسلة <i class="fas fa-shopping-bag"></i></button>
                    </div>
                </div>
            `;
            resultContainer.classList.remove("hidden");
            resultContainer.scrollIntoView({ behavior: "smooth", block: "nearest" });
        });
    });
});