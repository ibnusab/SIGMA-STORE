<?php
include 'includes/header.php';
?>

<!-- Carousel Banner -->
<div class="container my-4">
    <div id="promoCarousel" class="carousel slide card-modern border-0 shadow-sm" data-bs-ride="carousel">
        <div class="carousel-indicators" id="carouselIndicators">
            <!-- Loaded via AJAX -->
        </div>
        <div class="carousel-inner" id="carouselInner" style="max-height: 400px; border-radius: 16px;">
            <!-- Loaded via AJAX -->
            <div class="carousel-item active">
                <div class="skeleton w-100" style="height: 400px;"></div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#promoCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#promoCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
</div>

<!-- Main Section -->
<div class="container my-5">
    <div class="row g-4">
        <!-- Filter Sidebar -->
        <div class="col-lg-3 col-12">
            <!-- Kategori -->
            <div class="card-modern p-4 mb-4">
                <h5 class="fw-bold mb-3 d-flex align-items-center gap-2">
                    <i class="fa-solid fa-list-ul text-primary"></i> Kategori
                </h5>
                <div class="list-group list-group-flush" id="categoriesListGroup">
                    <!-- Loaded via AJAX -->
                    <div class="py-2"><div class="skeleton w-75 py-2 rounded"></div></div>
                    <div class="py-2"><div class="skeleton w-50 py-2 rounded"></div></div>
                </div>
            </div>

            <!-- Brand -->
            <div class="card-modern p-4">
                <h5 class="fw-bold mb-3 d-flex align-items-center gap-2">
                    <i class="fa-solid fa-tag text-primary"></i> Brand Resmi
                </h5>
                <div class="list-group list-group-flush" id="brandsListGroup">
                    <!-- Loaded via AJAX -->
                    <div class="py-2"><div class="skeleton w-60 py-2 rounded"></div></div>
                    <div class="py-2"><div class="skeleton w-80 py-2 rounded"></div></div>
                </div>
            </div>
        </div>

        <!-- Products Area -->
        <div class="col-lg-9 col-12">
            <!-- Search, Info & Sorting Toolbar -->
            <div class="card-modern p-3 mb-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="text-muted-custom" id="productsCountText">Menampilkan produk...</span>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <label for="sortProducts" class="text-nowrap text-muted-custom small">Urutkan:</label>
                    <select class="form-select form-select-sm border-custom rounded" id="sortProducts" style="width: 180px;">
                        <option value="default">Rekomendasi</option>
                        <option value="price-asc">Harga Terendah</option>
                        <option value="price-desc">Harga Tertinggi</option>
                        <option value="name-asc">Nama A - Z</option>
                    </select>
                </div>
            </div>

            <!-- Products Grid -->
            <div class="row g-4" id="productsGrid">
                <!-- Skeleton Loader initially -->
                <div class="col-md-4 col-sm-6 col-12">
                    <div class="card-modern p-3">
                        <div class="skeleton rounded mb-3" style="height: 180px;"></div>
                        <div class="skeleton w-75 py-2 rounded mb-2"></div>
                        <div class="skeleton w-50 py-2 rounded mb-3"></div>
                        <div class="skeleton w-100 py-3 rounded"></div>
                    </div>
                </div>
                <div class="col-md-4 col-sm-6 col-12">
                    <div class="card-modern p-3">
                        <div class="skeleton rounded mb-3" style="height: 180px;"></div>
                        <div class="skeleton w-75 py-2 rounded mb-2"></div>
                        <div class="skeleton w-50 py-2 rounded mb-3"></div>
                        <div class="skeleton w-100 py-3 rounded"></div>
                    </div>
                </div>
                <div class="col-md-4 col-sm-6 col-12">
                    <div class="card-modern p-3">
                        <div class="skeleton rounded mb-3" style="height: 180px;"></div>
                        <div class="skeleton w-75 py-2 rounded mb-2"></div>
                        <div class="skeleton w-50 py-2 rounded mb-3"></div>
                        <div class="skeleton w-100 py-3 rounded"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // 1. Parse query parameters
    const getQueryParam = (name) => {
        const urlParams = new URLSearchParams(window.location.search);
        return urlParams.get(name);
    };

    let activeCategory = getQueryParam("category") || "";
    let activeBrand = getQueryParam("brand") || "";
    let searchQuery = getQueryParam("search") || "";

    // 2. Fetch Banners
    const loadBanners = () => {
        $.get("/api/reports.php", function(data) {
            // we can get reports data or mock directly
            const banners = [
                { id: 1, judul: "Mega Promo Gadget Impian", deskripsi: "Diskon hingga 15% untuk iPhone dan Samsung terbaru!", gambar: "https://images.unsplash.com/photo-1607082348824-0a96f2a4b9da?auto=format&fit=crop&w=1200&q=80" },
                { id: 2, judul: "Laptop Gaming Super Gahar", deskripsi: "ASUS ROG & TUF Gaming sikat habis! Free aksesoris gahar.", gambar: "https://images.unsplash.com/photo-1607082349566-187342175e2f?auto=format&fit=crop&w=1200&q=80" }
            ];
            
            let indicatorHtml = "";
            let innerHtml = "";
            
            banners.forEach((banner, index) => {
                indicatorHtml += `<button type="button" data-bs-target="#promoCarousel" data-bs-slide-to="${index}" class="${index === 0 ? 'active' : ''}" aria-current="${index === 0 ? 'true' : 'false'}"></button>`;
                
                innerHtml += `
                    <div class="carousel-item ${index === 0 ? 'active' : ''}">
                        <div class="position-relative" style="height: 350px;">
                            <img src="${banner.gambar}" class="d-block w-100 h-100" style="object-fit: cover;" alt="${banner.judul}">
                            <div class="carousel-caption d-none d-md-block text-start p-4" style="background: rgba(0,0,0,0.4); border-radius: 12px; max-width: 500px; bottom: 40px; left: 40px;">
                                <h3 class="fw-bold text-white mb-2">${banner.judul}</h3>
                                <p class="text-light mb-0">${banner.deskripsi}</p>
                            </div>
                        </div>
                    </div>
                `;
            });

            $("#carouselIndicators").html(indicatorHtml);
            $("#carouselInner").html(innerHtml);
        });
    };

    // 3. Load filters
    const loadFilters = () => {
        // Load Categories
        $.get("/api/categories.php", function(categories) {
            let catHtml = `<a href="/index.php" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-3 border-0 bg-transparent ${!activeCategory ? 'fw-bold text-primary' : 'text-muted-custom'}">Semua Produk <i class="fa-solid fa-chevron-right small"></i></a>`;
            categories.forEach(cat => {
                const isActive = activeCategory === cat.slug;
                catHtml += `<a href="/index.php?category=${cat.slug}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-3 border-0 bg-transparent ${isActive ? 'fw-bold text-primary' : 'text-muted-custom'}">${cat.nama_kategori} <i class="fa-solid fa-chevron-right small"></i></a>`;
            });
            $("#categoriesListGroup").html(catHtml);
        });

        // Load Brands
        $.get("/api/brands.php", function(brands) {
            let brandHtml = `<a href="/index.php" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-3 border-0 bg-transparent ${!activeBrand ? 'fw-bold text-primary' : 'text-muted-custom'}">Semua Brand <i class="fa-solid fa-chevron-right small"></i></a>`;
            brands.forEach(br => {
                const isActive = activeBrand === br.slug;
                brandHtml += `<a href="/index.php?brand=${br.slug}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-3 border-0 bg-transparent ${isActive ? 'fw-bold text-primary' : 'text-muted-custom'}">${br.nama_brand} <i class="fa-solid fa-chevron-right small"></i></a>`;
            });
            $("#brandsListGroup").html(brandHtml);
        });
    };

    // 4. Load Products
    const loadProducts = () => {
        let url = `/api/products.php?`;
        if (activeCategory) url += `category=${activeCategory}&`;
        if (activeBrand) url += `brand=${activeBrand}&`;
        if (searchQuery) url += `search=${encodeURIComponent(searchQuery)}&`;

        $.get(url, function(products) {
            // Sort
            const sortBy = $("#sortProducts").val();
            if (sortBy === "price-asc") {
                products.sort((a, b) => (a.harga * (1 - a.diskon/100)) - (b.harga * (1 - b.diskon/100)));
            } else if (sortBy === "price-desc") {
                products.sort((a, b) => (b.harga * (1 - b.diskon/100)) - (a.harga * (1 - a.diskon/100)));
            } else if (sortBy === "name-asc") {
                products.sort((a, b) => a.nama_produk.localeCompare(b.nama_produk));
            }

            $("#productsCountText").text(`Menampilkan ${products.length} produk`);

            if (products.length === 0) {
                $("#productsGrid").html(`
                    <div class="col-12 text-center py-5">
                        <i class="fa-solid fa-box-open fs-1 text-muted mb-3 d-block"></i>
                        <h5 class="fw-bold text-muted">Produk Tidak Ditemukan</h5>
                        <p class="text-muted-custom mb-4">Coba cari kata kunci lain atau hapus filter filter Anda.</p>
                        <a href="/index.php" class="btn btn-primary btn-sm rounded">Reset Pencarian</a>
                    </div>
                `);
                return;
            }

            let gridHtml = "";
            products.forEach(p => {
                const finalPrice = p.harga * (1 - p.diskon / 100);
                const showDiscount = p.diskon > 0;
                
                gridHtml += `
                    <div class="col-md-4 col-sm-6 col-12">
                        <div class="card-modern h-100 d-flex flex-column p-3">
                            <div class="position-relative overflow-hidden mb-3 text-center rounded-3 bg-light" style="height: 180px; display: flex; align-items: center; justify-content: center;">
                                <img src="/assets/images/${p.foto_utama}" alt="${p.nama_produk}" class="img-fluid" style="max-height: 150px; transition: transform 0.3s;" onmouseover="this.style.transform='scale(1.08)'" onmouseout="this.style.transform='scale(1)'">
                                ${showDiscount ? `<span class="badge bg-danger position-absolute top-2 start-2 badge-custom">Diskon ${p.diskon}%</span>` : ''}
                                ${p.unggulan ? `<span class="badge bg-warning position-absolute top-2 end-2 badge-custom text-dark"><i class="fa fa-star"></i> Unggulan</span>` : ''}
                            </div>
                            
                            <h6 class="fw-bold text-gradient mb-1" style="font-size: 0.85rem;">SKU: ${p.sku}</h6>
                            <a href="/product-detail.php?id=${p.id}" class="text-decoration-none text-dark hover-text-primary mb-2">
                                <h6 class="fw-bold mb-0 text-truncate-2" style="height: 42px; overflow: hidden; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;">${p.nama_produk}</h6>
                            </a>
                            
                            <div class="mt-auto">
                                ${showDiscount ? `<div class="text-decoration-line-through text-muted small">${formatRupiah(p.harga)}</div>` : ''}
                                <h5 class="fw-bold text-primary mb-3">${formatRupiah(finalPrice)}</h5>
                                
                                <div class="d-flex gap-2">
                                    <a href="/product-detail.php?id=${p.id}" class="btn btn-outline-primary btn-sm flex-fill rounded py-2"><i class="fa fa-eye"></i> Detail</a>
                                    <button class="btn btn-primary btn-sm flex-fill btn-add-to-cart rounded py-2" data-product-id="${p.id}" ${p.stok <= 0 ? 'disabled' : ''}>
                                        <i class="fa-solid fa-cart-plus"></i> ${p.stok <= 0 ? 'Habis' : 'Beli'}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
            });
            $("#productsGrid").html(gridHtml);
        });
    };

    // Load initial data
    loadBanners();
    loadFilters();
    loadProducts();

    // Trigger Sort change
    $("#sortProducts").change(function() {
        loadProducts();
    });
});
</script>

<?php
include 'includes/footer.php';
?>
