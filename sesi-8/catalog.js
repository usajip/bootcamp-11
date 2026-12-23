        const products = JSON.parse(document.getElementById("catalogData").textContent);

        function escapeHtml(value) {
            return String(value).replace(/[&<>"']/g, character => ({
                "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;"
            })[character]);
        }

        // --- STATE APLIKASI ---
        let state = {
            searchQuery: "",
            selectedCategory: "all",
            sortBy: "default",
            currentPage: 1,
            itemsPerPage: 12,
            cart: []
        };

        // --- ELEMEN DOM ---
        const productGrid = document.getElementById("productGrid");
        const emptyState = document.getElementById("emptyState");
        const searchInput = document.getElementById("searchInput");
        const clearSearchBtn = document.getElementById("clearSearchBtn");
        const categorySelect = document.getElementById("categorySelect");
        const categoryPillsContainer = document.getElementById("categoryPillsContainer");
        const sortSelect = document.getElementById("sortSelect");
        const itemsPerPageSelect = document.getElementById("itemsPerPageSelect");
        const showingCount = document.getElementById("showingCount");
        const totalFilteredCount = document.getElementById("totalFilteredCount");
        const paginationWrapper = document.getElementById("paginationWrapper");
        const paginationInfo = document.getElementById("paginationInfo");
        const paginationList = document.getElementById("paginationList");
        const resetAllBtn = document.getElementById("resetAllBtn");

        // Elemen Modal & Keranjang
        const productDetailModal = new bootstrap.Modal(document.getElementById("productDetailModal"));
        const toastEl = document.getElementById("liveToast");
        const toastBootstrap = new bootstrap.Toast(toastEl, { delay: 2500 });
        const toastMessage = document.getElementById("toastMessage");
        const cartBadge = document.getElementById("cartBadge");
        const cartItemsList = document.getElementById("cartItemsList");
        const cartTotalPrice = document.getElementById("cartTotalPrice");
        const checkoutBtn = document.getElementById("checkoutBtn");

        // --- HELPER: FORMAT RUPIAH ---
        function formatRupiah(number) {
            return new Intl.NumberFormat("id-ID", {
                style: "currency",
                currency: "IDR",
                minimumFractionDigits: 0,
                maximumFractionDigits: 2
            }).format(number);
        }

        // --- HELPER: TAMPILKAN TOAST ---
        function showToast(message) {
            toastMessage.textContent = message;
            toastBootstrap.show();
        }

        // --- INISIALISASI KATEGORI DINAMIS ---
        function initCategories() {
            // Ambil daftar kategori unik dari data produk
            const categories = [{ key: "all", name: "Semua Kategori" }];
            const seen = new Set();
            products.forEach(product => {
                if (!seen.has(product.categoryKey)) {
                    seen.add(product.categoryKey);
                    categories.push({ key: product.categoryKey, name: product.category });
                }
            });

            // Isi Dropdown Select
            categorySelect.innerHTML = "";
            categories.forEach(cat => {
                const option = document.createElement("option");
                option.value = cat.key;
                option.textContent = cat.name;
                categorySelect.appendChild(option);
            });

            // Isi Pill Buttons
            renderCategoryPills(categories);
        }

        function renderCategoryPills(categories) {
            categoryPillsContainer.innerHTML = "";
            categories.forEach(cat => {
                const btn = document.createElement("button");
                btn.type = "button";
                btn.className = `btn btn-category ${state.selectedCategory === cat.key ? "active" : ""}`;
                btn.textContent = cat.key === "all" ? "Semua Produk" : cat.name;
                btn.dataset.category = cat.key;
                
                btn.addEventListener("click", () => {
                    state.selectedCategory = cat.key;
                    state.currentPage = 1; // Reset ke halaman 1 saat ganti kategori
                    categorySelect.value = cat.key;
                    updateActivePill();
                    renderProducts();
                });

                categoryPillsContainer.appendChild(btn);
            });
        }

        function updateActivePill() {
            const pills = categoryPillsContainer.querySelectorAll(".btn-category");
            pills.forEach(pill => {
                if (pill.dataset.category === state.selectedCategory) {
                    pill.classList.add("active");
                } else {
                    pill.classList.remove("active");
                }
            });
        }

        // --- FILTER & SORTING PRODUK ---
        function getFilteredAndSortedProducts() {
            const query = state.searchQuery.toLowerCase().trim();

            // 1. Filter berdasarkan kategori dan kata kunci pencarian
            let filtered = products.filter(product => {
                const matchCategory = state.selectedCategory === "all" || product.categoryKey === state.selectedCategory;
                const matchSearch = product.name.toLowerCase().includes(query) ||
                                    product.description.toLowerCase().includes(query) ||
                                    product.category.toLowerCase().includes(query);
                return matchCategory && matchSearch;
            });

            // 2. Urutkan berdasarkan pilihan sort
            if (state.sortBy === "price-asc") {
                filtered.sort((a, b) => a.price - b.price);
            } else if (state.sortBy === "price-desc") {
                filtered.sort((a, b) => b.price - a.price);
            } else if (state.sortBy === "name-asc") {
                filtered.sort((a, b) => a.name.localeCompare(b.name));
            }

            return filtered;
        }

        // --- RENDER KARTU PRODUK & PAGINATION ---
        function renderProducts() {
            const filteredProducts = getFilteredAndSortedProducts();
            const totalItems = filteredProducts.length;
            const totalPages = Math.ceil(totalItems / state.itemsPerPage) || 1;

            // Pastikan currentPage valid
            if (state.currentPage > totalPages) {
                state.currentPage = totalPages;
            }
            if (state.currentPage < 1) {
                state.currentPage = 1;
            }

            // Potong array sesuai halaman saat ini
            const startIndex = (state.currentPage - 1) * state.itemsPerPage;
            const endIndex = startIndex + state.itemsPerPage;
            const paginatedProducts = filteredProducts.slice(startIndex, endIndex);

            // Update info jumlah produk
            showingCount.textContent = paginatedProducts.length;
            totalFilteredCount.textContent = totalItems;

            productGrid.innerHTML = "";

            if (totalItems === 0) {
                productGrid.classList.add("d-none");
                paginationWrapper.classList.add("d-none");
                emptyState.classList.remove("d-none");
                return;
            }

            productGrid.classList.remove("d-none");
            paginationWrapper.classList.remove("d-none");
            emptyState.classList.add("d-none");

            paginatedProducts.forEach(product => {
                const col = document.createElement("div");
                col.className = "col";

                col.innerHTML = `
                    <div class="product-card">
                        <div class="product-img-wrapper">
                            <span class="badge-category">${escapeHtml(product.category)}</span>
                            <img src="${escapeHtml(product.image)}" alt="${escapeHtml(product.name)}" loading="lazy">
                        </div>
                        <div class="product-body">
                            <h5 class="product-title" title="${escapeHtml(product.name)}">${escapeHtml(product.name)}</h5>
                            <p class="product-desc" title="${escapeHtml(product.description)}">${escapeHtml(product.description)}</p>
                            <div class="product-price">${formatRupiah(product.price)}</div>
                            <div class="d-flex gap-2 mt-auto">
                                <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-3 btn-detail" data-id="${product.id}">
                                    Detail
                                </button>
                                <button type="button" class="btn btn-primary btn-sm rounded-pill flex-grow-1 fw-medium btn-add-cart" data-id="${product.id}">
                                    <i class="bi bi-cart-plus me-1"></i> Beli
                                </button>
                            </div>
                        </div>
                    </div>
                `;

                col.querySelector("img").addEventListener("error", event => {
                    event.currentTarget.src = "product-placeholder.svg";
                }, { once: true });
                productGrid.appendChild(col);
            });

            // Pasang event listener untuk tombol Detail dan Beli pada kartu
            attachCardEvents();

            // Render navigasi pagination
            renderPagination(totalItems, totalPages);
        }

        function renderPagination(totalItems, totalPages) {
            paginationInfo.textContent = `Halaman ${state.currentPage} dari ${totalPages} (Total ${totalItems} produk)`;
            paginationList.innerHTML = "";

            if (totalPages <= 1) {
                return;
            }

            // Tombol Previous
            const prevLi = document.createElement("li");
            prevLi.className = `page-item ${state.currentPage === 1 ? "disabled" : ""}`;
            prevLi.innerHTML = `<button class="page-link" aria-label="Sebelumnya"><i class="bi bi-chevron-left"></i></button>`;
            if (state.currentPage > 1) {
                prevLi.querySelector("button").addEventListener("click", () => goToPage(state.currentPage - 1));
            }
            paginationList.appendChild(prevLi);

            // Nomor Halaman (dengan ellipsis jika halaman banyak)
            const maxVisiblePages = 5;
            let startPage = Math.max(1, state.currentPage - Math.floor(maxVisiblePages / 2));
            let endPage = Math.min(totalPages, startPage + maxVisiblePages - 1);

            if (endPage - startPage + 1 < maxVisiblePages) {
                startPage = Math.max(1, endPage - maxVisiblePages + 1);
            }

            if (startPage > 1) {
                addPageButton(1);
                if (startPage > 2) {
                    const dots = document.createElement("li");
                    dots.className = "page-item disabled";
                    dots.innerHTML = `<span class="page-link border-0 bg-transparent">...</span>`;
                    paginationList.appendChild(dots);
                }
            }

            for (let i = startPage; i <= endPage; i++) {
                addPageButton(i);
            }

            if (endPage < totalPages) {
                if (endPage < totalPages - 1) {
                    const dots = document.createElement("li");
                    dots.className = "page-item disabled";
                    dots.innerHTML = `<span class="page-link border-0 bg-transparent">...</span>`;
                    paginationList.appendChild(dots);
                }
                addPageButton(totalPages);
            }

            // Tombol Next
            const nextLi = document.createElement("li");
            nextLi.className = `page-item ${state.currentPage === totalPages ? "disabled" : ""}`;
            nextLi.innerHTML = `<button class="page-link" aria-label="Berikutnya"><i class="bi bi-chevron-right"></i></button>`;
            if (state.currentPage < totalPages) {
                nextLi.querySelector("button").addEventListener("click", () => goToPage(state.currentPage + 1));
            }
            paginationList.appendChild(nextLi);
        }

        function addPageButton(pageNumber) {
            const li = document.createElement("li");
            li.className = `page-item ${state.currentPage === pageNumber ? "active" : ""}`;
            li.innerHTML = `<button class="page-link">${pageNumber}</button>`;
            li.querySelector("button").addEventListener("click", () => goToPage(pageNumber));
            paginationList.appendChild(li);
        }

        function goToPage(pageNumber) {
            state.currentPage = pageNumber;
            renderProducts();
            // Gulir halus ke bagian atas katalog produk
            document.querySelector(".control-panel").scrollIntoView({ behavior: "smooth", block: "start" });
        }

        function attachCardEvents() {
            document.querySelectorAll(".btn-detail").forEach(btn => {
                btn.addEventListener("click", (e) => {
                    const id = parseInt(e.currentTarget.dataset.id);
                    openProductDetail(id);
                });
            });

            document.querySelectorAll(".btn-add-cart").forEach(btn => {
                btn.addEventListener("click", (e) => {
                    const id = parseInt(e.currentTarget.dataset.id);
                    addToCart(id);
                });
            });
        }

        // --- MODAL DETAIL PRODUK ---
        function openProductDetail(productId) {
            const product = products.find(p => p.id === productId);
            if (!product) return;

            document.getElementById("modalCategory").textContent = product.category;
            const modalImage = document.getElementById("modalImage");
            modalImage.onerror = () => {
                modalImage.onerror = null;
                modalImage.src = "product-placeholder.svg";
            };
            modalImage.src = product.image;
            modalImage.alt = product.name;
            document.getElementById("modalTitle").textContent = product.name;
            document.getElementById("modalPrice").textContent = formatRupiah(product.price);
            document.getElementById("modalDescription").textContent = product.description;

            const modalAddBtn = document.getElementById("modalAddToCartBtn");
            modalAddBtn.onclick = () => {
                addToCart(product.id);
                productDetailModal.hide();
            };

            productDetailModal.show();
        }

        // --- FITUR KERANJANG BELANJA ---
        function addToCart(productId) {
            const product = products.find(p => p.id === productId);
            if (!product) return;

            const existingItem = state.cart.find(item => item.id === productId);
            if (existingItem) {
                existingItem.qty += 1;
            } else {
                state.cart.push({ ...product, qty: 1 });
            }

            updateCartUI();
            showToast(`"${product.name}" ditambahkan ke keranjang!`);
        }

        function removeFromCart(productId) {
            state.cart = state.cart.filter(item => item.id !== productId);
            updateCartUI();
        }

        function changeCartQty(productId, delta) {
            const item = state.cart.find(i => i.id === productId);
            if (!item) return;

            item.qty += delta;
            if (item.qty <= 0) {
                removeFromCart(productId);
            } else {
                updateCartUI();
            }
        }

        function updateCartUI() {
            const totalItems = state.cart.reduce((sum, item) => sum + item.qty, 0);
            const totalPrice = state.cart.reduce((sum, item) => sum + (item.price * item.qty), 0);

            cartBadge.textContent = totalItems;
            cartTotalPrice.textContent = formatRupiah(totalPrice);
            checkoutBtn.disabled = state.cart.length === 0;

            if (state.cart.length === 0) {
                cartItemsList.innerHTML = `
                    <div class="text-center text-muted my-5 py-4">
                        <i class="bi bi-cart-x display-4 opacity-50 d-block mb-2"></i>
                        <p class="mb-0">Keranjang belanja masih kosong.</p>
                    </div>
                `;
                return;
            }

            cartItemsList.innerHTML = state.cart.map(item => `
                <div class="d-flex align-items-center gap-3 border-bottom py-3">
                    <img src="${escapeHtml(item.image)}" alt="${escapeHtml(item.name)}" class="rounded-3 object-fit-cover" style="width: 60px; height: 60px;">
                    <div class="flex-grow-1 min-w-0">
                        <h6 class="mb-1 text-truncate small fw-semibold">${escapeHtml(item.name)}</h6>
                        <div class="text-primary small fw-bold">${formatRupiah(item.price)}</div>
                        <div class="d-flex align-items-center gap-2 mt-1">
                            <button class="btn btn-outline-secondary btn-sm py-0 px-2" onclick="changeCartQty(${item.id}, -1)">-</button>
                            <span class="small fw-semibold">${item.qty}</span>
                            <button class="btn btn-outline-secondary btn-sm py-0 px-2" onclick="changeCartQty(${item.id}, 1)">+</button>
                        </div>
                    </div>
                    <button class="btn btn-link text-danger p-1" onclick="removeFromCart(${item.id})" title="Hapus">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
            `).join("");
            cartItemsList.querySelectorAll("img").forEach(image => {
                image.addEventListener("error", event => {
                    event.currentTarget.src = "product-placeholder.svg";
                }, { once: true });
            });
        }

        // --- EVENT LISTENERS KONTROL ---
        searchInput.addEventListener("input", (e) => {
            state.searchQuery = e.target.value;
            state.currentPage = 1; // Reset ke halaman 1 saat mencari
            clearSearchBtn.classList.toggle("d-none", state.searchQuery.length === 0);
            renderProducts();
        });

        clearSearchBtn.addEventListener("click", () => {
            searchInput.value = "";
            state.searchQuery = "";
            state.currentPage = 1;
            clearSearchBtn.classList.add("d-none");
            renderProducts();
            searchInput.focus();
        });

        categorySelect.addEventListener("change", (e) => {
            state.selectedCategory = e.target.value;
            state.currentPage = 1; // Reset ke halaman 1 saat ganti kategori
            updateActivePill();
            renderProducts();
        });

        sortSelect.addEventListener("change", (e) => {
            state.sortBy = e.target.value;
            state.currentPage = 1; // Reset ke halaman 1 saat mengubah urutan
            renderProducts();
        });

        itemsPerPageSelect.addEventListener("change", (e) => {
            state.itemsPerPage = e.target.value === "all" ? Math.max(products.length, 1) : parseInt(e.target.value, 10);
            state.currentPage = 1;
            renderProducts();
        });

        resetAllBtn.addEventListener("click", () => {
            state.searchQuery = "";
            state.selectedCategory = "all";
            state.sortBy = "default";
            state.currentPage = 1;

            searchInput.value = "";
            clearSearchBtn.classList.add("d-none");
            categorySelect.value = "all";
            sortSelect.value = "default";

            updateActivePill();
            renderProducts();
        });

        checkoutBtn.addEventListener("click", () => {
            const offcanvasEl = document.getElementById("cartOffcanvas");
            const offcanvasInstance = bootstrap.Offcanvas.getInstance(offcanvasEl);
            if (offcanvasInstance) offcanvasInstance.hide();

            state.cart = [];
            updateCartUI();
            showToast("Simulasi checkout selesai. Pesanan tidak disimpan.");
        });

        // --- JALANKAN SAAT HALAMAN DIMUAT ---
        document.addEventListener("DOMContentLoaded", () => {
            initCategories();
            renderProducts();
            updateCartUI();
        });
