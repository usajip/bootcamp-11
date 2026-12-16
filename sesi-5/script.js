/**
         * 50 Data Produk Toko Online
         * Struktur: { id, name, description, category, image, price }
         */
        const products = [
            // --- KATEGORI: ELEKTRONIK (10 Produk) ---
            {
                id: 1,
                name: "Headphone Wireless Noise Cancelling Pro",
                description: "Headphone Bluetooth dengan fitur Active Noise Cancelling, baterai tahan 40 jam, dan bantalan telinga memory foam super nyaman.",
                category: "Elektronik",
                image: "https://placehold.co/600x450/1e293b/ffffff?text=Headphone+ANC",
                price: 1250000
            },
            {
                id: 2,
                name: "Smartwatch AMOLED Fitness Tracker",
                description: "Jam tangan pintar layar AMOLED 1.78 inci dengan pemantau detak jantung, kadar oksigen darah, GPS bawaan, dan tahan air 5ATM.",
                category: "Elektronik",
                image: "https://placehold.co/600x450/0f172a/38bdf8?text=Smartwatch+Pro",
                price: 899000
            },
            {
                id: 3,
                name: "Keyboard Mekanikal RGB 75% Wireless",
                description: "Keyboard mekanikal kompak dengan hot-swappable tactile switch, lampu latar RGB 16 juta warna, dan koneksi tri-mode.",
                category: "Elektronik",
                image: "https://placehold.co/600x450/312e81/e0e7ff?text=Mechanical+Keyboard",
                price: 750000
            },
            {
                id: 4,
                name: "Mouse Gaming Ergonomis Ultra-Light 58g",
                description: "Mouse gaming ringan dengan sensor optik 26.000 DPI, kabel paracord fleksibel, dan 6 tombol yang dapat diprogram.",
                category: "Elektronik",
                image: "https://placehold.co/600x450/1e1b4b/c7d2fe?text=Gaming+Mouse",
                price: 420000
            },
            {
                id: 5,
                name: "Powerbank Fast Charging 20.000mAh PD 65W",
                description: "Pengisi daya portabel berkapasitas besar yang sanggup mengisi daya laptop, tablet, dan smartphone secara bersamaan.",
                category: "Elektronik",
                image: "https://placehold.co/600x450/0284c7/ffffff?text=Powerbank+65W",
                price: 540000
            },
            {
                id: 6,
                name: "Speaker Bluetooth Portable Waterproof IPX7",
                description: "Speaker mini dengan bass mendalam 360 derajat, tahan cipratan air dan hujan, ideal untuk aktivitas luar ruangan.",
                category: "Elektronik",
                image: "https://placehold.co/600x450/0369a1/e0f2fe?text=Bluetooth+Speaker",
                price: 385000
            },
            {
                id: 7,
                name: "Webcam Full HD 1080p 60fps dengan Ring Light",
                description: "Kamera web jernih dengan mikrofon peredam bising ganda dan lampu cincin bawaan untuk rapat online maupun streaming.",
                category: "Elektronik",
                image: "https://placehold.co/600x450/334155/f8fafc?text=Webcam+1080p",
                price: 475000
            },
            {
                id: 8,
                name: "TWS Earbuds Low Latency Gaming & Music",
                description: "Earbuds nirkabel sejati dengan latensi rendah 45ms, driver dinamis 13mm, dan casing pengisi daya USB-C.",
                category: "Elektronik",
                image: "https://placehold.co/600x450/1e293b/94a3b8?text=TWS+Earbuds",
                price: 265000
            },
            {
                id: 9,
                name: "Monitor LED IPS 24 Inci 100Hz Frameless",
                description: "Monitor kerja dan hiburan berbingkai tipis dengan akurasi warna 99% sRGB, teknologi flicker-free, dan port HDMI/VGA.",
                category: "Elektronik",
                image: "https://placehold.co/600x450/0f172a/ffffff?text=Monitor+24+IPS",
                price: 1650000
            },
            {
                id: 10,
                name: "USB-C Hub 7-in-1 Adapter HDMI 4K & Card Reader",
                description: "Ekspansi port multifungsi berbahan aluminium untuk laptop modern, dilengkapi HDMI 4K, 3x USB 3.0, SD/TF slot, dan PD 100W.",
                category: "Elektronik",
                image: "https://placehold.co/600x450/475569/ffffff?text=USB-C+Hub+7in1",
                price: 295000
            },

            // --- KATEGORI: FASHION (10 Produk) ---
            {
                id: 11,
                name: "Jaket Bomber Pria Anti Angin Minimalis",
                description: "Jaket bomber berbahan parasut taslan premium dengan lapisan dalam lembut, cocok untuk berkendara maupun gaya kasual.",
                category: "Fashion",
                image: "https://placehold.co/600x450/3f3f46/ffffff?text=Jaket+Bomber",
                price: 289000
            },
            {
                id: 12,
                name: "Kemeja Linen Lengan Pendek Breathable",
                description: "Kemeja kasual berbahan katun linen sejuk yang menyerap keringat dengan potongan regular fit modern.",
                category: "Fashion",
                image: "https://placehold.co/600x450/78716c/ffffff?text=Kemeja+Linen",
                price: 175000
            },
            {
                id: 13,
                name: "Sepatu Sneakers Kanvas Klasik Low-Top",
                description: "Sepatu kasual harian dengan sol karet vulkanisir anti-selip dan insole empuk untuk kenyamanan berjalan seharian.",
                category: "Fashion",
                image: "https://placehold.co/600x450/18181b/f4f4f5?text=Sneakers+Klasik",
                price: 349000
            },
            {
                id: 14,
                name: "Tas Ransel Laptop Anti Air 15.6 Inci",
                description: "Backpack komuter elegan dengan kompartemen laptop empuk, port pengisi daya USB eksternal, dan bahan tahan air.",
                category: "Fashion",
                image: "https://placehold.co/600x450/27272a/e4e4e7?text=Ransel+Laptop",
                price: 315000
            },
            {
                id: 15,
                name: "Kacamata Hitam Polarized UV400 Frame Titanium",
                description: "Kacamata pelindung sinar UV dengan lensa polarized anti-silau dan bingkai ringan yang kokoh.",
                category: "Fashion",
                image: "https://placehold.co/600x450/52525b/ffffff?text=Kacamata+UV400",
                price: 195000
            },
            {
                id: 16,
                name: "Celana Chino Slim Fit Stretch Premium",
                description: "Celana panjang berbahan cotton twill melar yang nyaman dipakai bekerja di kantor maupun hangout akhir pekan.",
                category: "Fashion",
                image: "https://placehold.co/600x450/713f12/fef3c7?text=Celana+Chino",
                price: 225000
            },
            {
                id: 17,
                name: "Kaos Polos Katun Bambu 30s Ultra Soft",
                description: "Kaos harian berbahan serat bambu alami yang anti-bakteri, sangat halus di kulit, dan tidak mudah melar.",
                category: "Fashion",
                image: "https://placehold.co/600x450/064e3b/ecfdf5?text=Kaos+Katun+Bambu",
                price: 89000
            },
            {
                id: 18,
                name: "Dompet Kulit Asli Slim Bifold RFID Blocking",
                description: "Dompet pria berbahan kulit sapi asli dengan teknologi pelindung kartu dari pemindaian ilegal.",
                category: "Fashion",
                image: "https://placehold.co/600x450/451a03/fde68a?text=Dompet+Kulit",
                price: 165000
            },
            {
                id: 19,
                name: "Topi Baseball Bordir Minimalis Katun Twill",
                description: "Topi kasual dengan pengatur ukuran berbahan besi di bagian belakang, nyaman dan tidak panas di kepala.",
                category: "Fashion",
                image: "https://placehold.co/600x450/1e3a8a/dbeafe?text=Topi+Baseball",
                price: 75000
            },
            {
                id: 20,
                name: "Jam Tangan Analog Kulit Klasik Minimalis",
                description: "Jam tangan dress watch dengan mesin kuarsa Jepang akurat, kaca mineral tahan gores, dan tali kulit coklat.",
                category: "Fashion",
                image: "https://placehold.co/600x450/78350f/ffffff?text=Jam+Tangan+Klasik",
                price: 450000
            },

            // --- KATEGORI: RUMAH TANGGA (10 Produk) ---
            {
                id: 21,
                name: "Air Fryer Digital Low Watt 4.5 Liter",
                description: "Penggorengan tanpa minyak dengan layar sentuh LED, 8 mode memasak otomatis, dan keranjang anti lengket mudah dicuci.",
                category: "Rumah Tangga",
                image: "https://placehold.co/600x450/065f46/ffffff?text=Air+Fryer+4.5L",
                price: 799000
            },
            {
                id: 22,
                name: "Vacuum Cleaner Portable Cordless 2-in-1",
                description: "Penyedot debu nirkabel ringan dengan daya hisap kuat untuk membersihkan sofa, karpet, hingga interior mobil.",
                category: "Rumah Tangga",
                image: "https://placehold.co/600x450/047857/ecfdf5?text=Vacuum+Cordless",
                price: 625000
            },
            {
                id: 23,
                name: "Lampu Meja Belajar LED Eye-Care Dimmer",
                description: "Lampu meja fleksibel dengan 3 pilihan suhu warna cahaya dan tingkat kecerahan yang dapat diatur sesuai kebutuhan.",
                category: "Rumah Tangga",
                image: "https://placehold.co/600x450/0d9488/ffffff?text=Lampu+Meja+LED",
                price: 145000
            },
            {
                id: 24,
                name: "Set Wajan Anti Lengket Granite Ceramic 3 Pcs",
                description: "Peralatan masak bebas PFOA dengan lapisan granit mewah, distribusi panas merata, dan cocok untuk kompor induksi.",
                category: "Rumah Tangga",
                image: "https://placehold.co/600x450/374151/f3f4f6?text=Set+Wajan+Granite",
                price: 485000
            },
            {
                id: 25,
                name: "Diffuser Aromaterapi Ultrasonic 500ml",
                description: "Pelembap udara sekaligus pengharum ruangan dengan 7 warna lampu ambient lembut dan fitur mati otomatis saat air habis.",
                category: "Rumah Tangga",
                image: "https://placehold.co/600x450/115e59/ccfbf1?text=Aroma+Diffuser",
                price: 185000
            },
            {
                id: 26,
                name: "Ketel Listrik Stainless Steel 1.8L Auto Shut-Off",
                description: "Teko pemanas air cepat mendidih dalam 4 menit dengan bodi baja tahan karat food-grade dan pegangan anti panas.",
                category: "Rumah Tangga",
                image: "https://placehold.co/600x450/4b5563/ffffff?text=Ketel+Listrik",
                price: 159000
            },
            {
                id: 27,
                name: "Tumbler Vacuum Flask Stainless 750ml",
                description: "Botol minum termos yang menjaga suhu minuman dingin hingga 24 jam dan panas hingga 12 jam, anti bocor.",
                category: "Rumah Tangga",
                image: "https://placehold.co/600x450/0284c7/ffffff?text=Tumbler+750ml",
                price: 135000
            },
            {
                id: 28,
                name: "Rak Bumbu Dapur Putar 2 Tingkat Minimalis",
                description: "Organizer dapur hemat ruang yang dapat diputar 360 derajat untuk memudahkan pengambilan botol bumbu dan saus.",
                category: "Rumah Tangga",
                image: "https://placehold.co/600x450/65a30d/ffffff?text=Rak+Bumbu+Putar",
                price: 95000
            },
            {
                id: 29,
                name: "Bantal Tidur Orthopedic Memory Foam",
                description: "Bantal ergonomis yang mengikuti kontur leher dan kepala untuk mengurangi pegal serta meningkatkan kualitas tidur.",
                category: "Rumah Tangga",
                image: "https://placehold.co/600x450/4f46e5/e0e7ff?text=Bantal+Memory+Foam",
                price: 210000
            },
            {
                id: 30,
                name: "Timbangan Dapur Digital Presisi 0.1g - 5kg",
                description: "Timbangan kue dan kopi digital dengan layar LCD backlight, fitur tare, dan permukaan stainless mudah dibersihkan.",
                category: "Rumah Tangga",
                image: "https://placehold.co/600x450/64748b/ffffff?text=Timbangan+Digital",
                price: 79000
            },

            // --- KATEGORI: OLAHRAGA (10 Produk) ---
            {
                id: 31,
                name: "Matras Yoga TPE Anti-Slip Tebal 8mm",
                description: "Matras olahraga ramah lingkungan dengan dua lapisan tekstur anti-selip, ringan, dan sudah termasuk tas jinjing.",
                category: "Olahraga",
                image: "https://placehold.co/600x450/be123c/ffe4e6?text=Matras+Yoga+8mm",
                price: 189000
            },
            {
                id: 32,
                name: "Dumbbell Neoprene Set 2x3kg Anti Gelinding",
                description: "Sepasang barbel tangan berlapis neoprene lembut yang nyaman digenggam dan berbentuk heksagonal agar tidak menggelinding.",
                category: "Olahraga",
                image: "https://placehold.co/600x450/9f1239/ffffff?text=Dumbbell+Set",
                price: 245000
            },
            {
                id: 33,
                name: "Sepatu Lari Cushioning Lightweight",
                description: "Sepatu lari dengan sol busa responsif yang meredam benturan dan upper mesh bersirkulasi udara tinggi.",
                category: "Olahraga",
                image: "https://placehold.co/600x450/e11d48/ffffff?text=Sepatu+Lari",
                price: 580000
            },
            {
                id: 34,
                name: "Tali Skipping Speed Jump Rope Bearing",
                description: "Tali lompat kawat baja berlapis PVC dengan sistem ball-bearing putaran cepat untuk latihan kardio intensif.",
                category: "Olahraga",
                image: "https://placehold.co/600x450/881337/fecdd3?text=Speed+Jump+Rope",
                price: 65000
            },
            {
                id: 35,
                name: "Resistance Band Set 5 Level Kekuatan",
                description: "Karet latihan otot multifungsi dengan 5 tingkat resistensi berbeda, lengkap dengan pegangan busa dan jangkar pintu.",
                category: "Olahraga",
                image: "https://placehold.co/600x450/c026d3/fae8ff?text=Resistance+Bands",
                price: 135000
            },
            {
                id: 36,
                name: "Helm Sepeda Aerodinamis Ultralight",
                description: "Helm bersepeda dengan 22 ventilasi udara, busa dalam yang dapat dilepas, dan pengatur lingkar kepala presisi.",
                category: "Olahraga",
                image: "https://placehold.co/600x450/2563eb/dbeafe?text=Helm+Sepeda",
                price: 320000
            },
            {
                id: 37,
                name: "Tas Pinggang Lari Waterproof Running Belt",
                description: "Tas pinggang elastis anti guncang yang muat menyimpan smartphone 6.7 inci, kunci, dan kartu saat jogging.",
                category: "Olahraga",
                image: "https://placehold.co/600x450/1d4ed8/ffffff?text=Running+Belt",
                price: 69000
            },
            {
                id: 38,
                name: "Raket Badminton Carbon Graphite Ringan 4U",
                description: "Raket bulutangkis berbahan full carbon fiber dengan tarikan senar maksimal 30 lbs, lincah untuk menyerang maupun bertahan.",
                category: "Olahraga",
                image: "https://placehold.co/600x450/059669/ffffff?text=Raket+Badminton",
                price: 495000
            },
            {
                id: 39,
                name: "Botol Minum Olahraga 1 Liter Penanda Waktu",
                description: "Botol motivasi berbahan Tritan bebas BPA dengan sedotan pop-up dan penanda target minum harian.",
                category: "Olahraga",
                image: "https://placehold.co/600x450/0891b2/cffafe?text=Botol+Sport+1L",
                price: 85000
            },
            {
                id: 40,
                name: "Foam Roller Pijat Otot Pemulihan Pasca Latihan",
                description: "Alat terapi mandiri berbahan EVA padat untuk meredakan ketegangan otot punggung, betis, dan paha setelah olahraga.",
                category: "Olahraga",
                image: "https://placehold.co/600x450/4338ca/ffffff?text=Foam+Roller",
                price: 149000
            },

            // --- KATEGORI: HOBI & BUKU (10 Produk) ---
            {
                id: 41,
                name: "Buku Panduan Lengkap Full-Stack Web Developer",
                description: "Buku referensi praktis membahas HTML5, CSS3, JavaScript modern, hingga arsitektur backend dengan studi kasus nyata.",
                category: "Hobi & Buku",
                image: "https://placehold.co/600x450/d97706/ffffff?text=Buku+Web+Dev",
                price: 165000
            },
            {
                id: 42,
                name: "Alat Seduh Kopi Pour Over V60 Ceramic Set",
                description: "Paket lengkap penyeduh kopi manual terdiri dari dripper keramik V60, server kaca tahan panas 600ml, dan kertas filter.",
                category: "Hobi & Buku",
                image: "https://placehold.co/600x450/78350f/fef3c7?text=Kopi+V60+Set",
                price: 235000
            },
            {
                id: 43,
                name: "Gitar Akustik Pemula Spruce Top 38 Inci",
                description: "Gitar akustik dengan suara jernih dan resonansi hangat, dilengkapi senar empuk, tas gitar, pick, dan kunci L.",
                category: "Hobi & Buku",
                image: "https://placehold.co/600x450/92400e/ffffff?text=Gitar+Akustik",
                price: 690000
            },
            {
                id: 44,
                name: "Set Cat Air Profesional 36 Warna + Kuas",
                description: "Kit melukis cat air dengan pigmen warna cerah, mudah dicampur, lengkap dengan palet lipat dan kuas waterbrush.",
                category: "Hobi & Buku",
                image: "https://placehold.co/600x450/b45309/fffbeb?text=Set+Cat+Air",
                price: 145000
            },
            {
                id: 45,
                name: "Tripod Kamera & Smartphone Aluminium 170cm",
                description: "Tripod kokoh dengan ball-head 360 derajat, holder HP, dan remote shutter Bluetooth untuk fotografi maupun vlogging.",
                category: "Hobi & Buku",
                image: "https://placehold.co/600x450/334155/ffffff?text=Tripod+170cm",
                price: 215000
            },
            {
                id: 46,
                name: "Board Game Strategi Keluarga Edisi Klasik",
                description: "Permainan papan seru untuk 2-6 pemain yang mengasah kemampuan negosiasi, strategi, dan kebersamaan keluarga.",
                category: "Hobi & Buku",
                image: "https://placehold.co/600x450/4d7c0f/ecfccb?text=Board+Game",
                price: 275000
            },
            {
                id: 47,
                name: "Buku Jurnal Hardcover Dotted A5 120gsm",
                description: "Buku catatan bullet journal dengan kertas tebal anti-tembus tinta, pita pembatas, dan kantong penyimpanan belakang.",
                category: "Hobi & Buku",
                image: "https://placehold.co/600x450/57534e/fafaf9?text=Jurnal+Dotted+A5",
                price: 88000
            },
            {
                id: 48,
                name: "Grinder Kopi Manual Burr Stainless Steel",
                description: "Penggiling biji kopi manual dengan mata giling kerucut baja tahan karat dan pengatur kehalusan presisi.",
                category: "Hobi & Buku",
                image: "https://placehold.co/600x450/292524/e7e5e4?text=Coffee+Grinder",
                price: 310000
            },
            {
                id: 49,
                name: "Tenda Camping Dome Kapasitas 4 Orang Double Layer",
                description: "Tenda kemah tahan hujan lebat dengan rangka fiber fleksibel yang mudah dipasang dalam 5 menit.",
                category: "Hobi & Buku",
                image: "https://placehold.co/600x450/15803d/dcfce7?text=Tenda+Camping",
                price: 645000
            },
            {
                id: 50,
                name: "Novel Fiksi Sains Petualangan Antariksa",
                description: "Novel terlaris bertema eksplorasi luar angkasa dengan alur cerita menegangkan dan pembangunan dunia yang memukau.",
                category: "Hobi & Buku",
                image: "https://placehold.co/600x450/1e1b4b/e0e7ff?text=Novel+Sci-Fi",
                price: 115000
            }
        ];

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
                minimumFractionDigits: 0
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
            const categories = ["all", ...new Set(products.map(p => p.category))];

            // Isi Dropdown Select
            categorySelect.innerHTML = "";
            categories.forEach(cat => {
                const option = document.createElement("option");
                option.value = cat;
                option.textContent = cat === "all" ? "Semua Kategori" : cat;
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
                btn.className = `btn btn-category ${state.selectedCategory === cat ? "active" : ""}`;
                btn.textContent = cat === "all" ? "Semua Produk" : cat;
                btn.dataset.category = cat;
                
                btn.addEventListener("click", () => {
                    state.selectedCategory = cat;
                    state.currentPage = 1; // Reset ke halaman 1 saat ganti kategori
                    categorySelect.value = cat;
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
                const matchCategory = state.selectedCategory === "all" || product.category === state.selectedCategory;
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
                            <span class="badge-category">${product.category}</span>
                            <img src="${product.image}" alt="${product.name}" loading="lazy" 
                                 onerror="this.onerror=null;this.src='https://placehold.co/600x450/e2e8f0/475569?text=Gambar+Produk';">
                        </div>
                        <div class="product-body">
                            <h5 class="product-title" title="${product.name}">${product.name}</h5>
                            <p class="product-desc" title="${product.description}">${product.description}</p>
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
            document.getElementById("modalImage").src = product.image;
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
                    <img src="${item.image}" alt="${item.name}" class="rounded-3 object-fit-cover" style="width: 60px; height: 60px;">
                    <div class="flex-grow-1 min-w-0">
                        <h6 class="mb-1 text-truncate small fw-semibold">${item.name}</h6>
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
            state.itemsPerPage = parseInt(e.target.value);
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
            showToast("Terima kasih! Pesanan Anda sedang diproses.");
        });

        // --- JALANKAN SAAT HALAMAN DIMUAT ---
        document.addEventListener("DOMContentLoaded", () => {
            initCategories();
            renderProducts();
            updateCartUI();
        });