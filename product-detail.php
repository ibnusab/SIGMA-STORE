<?php
include 'includes/header.php';
?>

<div class="container my-5">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/index.php" class="text-decoration-none">Beranda</a></li>
            <li class="breadcrumb-item active" aria-current="page">Detail Produk</li>
        </ol>
    </nav>

    <!-- Product Display -->
    <div class="row g-5" id="productDetailContainer">
        <!-- Skeleton initially -->
        <div class="col-lg-6 col-12">
            <div class="skeleton rounded mb-3" style="height: 350px;"></div>
            <div class="d-flex gap-2">
                <div class="skeleton rounded" style="width: 80px; height: 80px;"></div>
                <div class="skeleton rounded" style="width: 80px; height: 80px;"></div>
            </div>
        </div>
        <div class="col-lg-6 col-12">
            <div class="skeleton w-50 py-3 rounded mb-3"></div>
            <div class="skeleton w-75 py-2 rounded mb-2"></div>
            <div class="skeleton w-100 py-5 rounded mb-4"></div>
            <div class="skeleton w-30 py-4 rounded"></div>
        </div>
    </div>

    <!-- Product Reviews & Ratings -->
    <div class="card-modern p-4 mt-5">
        <h4 class="fw-bold mb-4 d-flex align-items-center gap-2">
            <i class="fa-solid fa-star text-warning"></i> Ulasan & Rating Pelanggan
        </h4>
        
        <div class="row g-4 mb-4">
            <!-- Summary -->
            <div class="col-md-4 text-center border-end border-custom d-flex flex-column justify-content-center">
                <h1 class="fw-bold text-primary mb-1" id="averageRatingText">4.8</h1>
                <div class="text-warning mb-2" id="averageStars">
                    <i class="fa fa-star"></i>
                    <i class="fa fa-star"></i>
                    <i class="fa fa-star"></i>
                    <i class="fa fa-star"></i>
                    <i class="fa fa-star-half-alt"></i>
                </div>
                <span class="text-muted-custom" id="totalReviewsCount">Berdasarkan 0 ulasan</span>
            </div>
            
            <!-- Write Review Form -->
            <div class="col-md-8">
                <h5 class="fw-bold mb-2">Tulis Ulasan Anda</h5>
                <form id="formReview" class="row g-3">
                    <div class="col-md-4">
                        <label for="reviewRating" class="form-label small text-muted-custom">Rating:</label>
                        <select class="form-select" id="reviewRating" required>
                            <option value="5">⭐⭐⭐⭐⭐ (5 - Sangat Bagus)</option>
                            <option value="4">⭐⭐⭐⭐ (4 - Bagus)</option>
                            <option value="3">⭐⭐⭐ (3 - Cukup)</option>
                            <option value="2">⭐⭐ (2 - Kurang)</option>
                            <option value="1">⭐ (1 - Buruk)</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label for="reviewComment" class="form-label small text-muted-custom">Ulasan Anda:</label>
                        <textarea class="form-control" id="reviewComment" rows="3" placeholder="Bagikan pengalaman belanja Anda..." required></textarea>
                    </div>
                    <div class="col-12 text-end">
                        <button type="submit" class="btn btn-primary btn-sm rounded px-4"><i class="fa-solid fa-paper-plane"></i> Kirim Ulasan</button>
                    </div>
                </form>
            </div>
        </div>

        <hr class="my-4 border-custom">

        <!-- Reviews List -->
        <div class="d-flex flex-column gap-3" id="reviewsList">
            <!-- Loaded via AJAX -->
            <p class="text-center text-muted-custom py-3">Memuat ulasan produk...</p>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    const urlParams = new URLSearchParams(window.location.search);
    const productId = urlParams.get("id");

    if (!productId) {
        window.location.href = "/index.php";
        return;
    }

    // Load Product details
    const loadProductDetails = () => {
        $.get("/api/products.php", function(products) {
            const p = products.find(item => item.id === Number(productId));
            
            if (!p) {
                $("#productDetailContainer").html(`
                    <div class="col-12 text-center py-5">
                        <i class="fa-solid fa-circle-exclamation fs-1 text-danger mb-3"></i>
                        <h4 class="fw-bold">Produk Tidak Ditemukan!</h4>
                        <a href="/index.php" class="btn btn-primary btn-sm rounded mt-3">Kembali ke Toko</a>
                    </div>
                `);
                return;
            }

            const finalPrice = p.harga * (1 - p.diskon / 100);
            const isDiscount = p.diskon > 0;

            const detailHtml = `
                <!-- Gallery Image -->
                <div class="col-lg-6 col-12">
                    <div class="card-modern overflow-hidden p-4 bg-light text-center position-relative mb-3 d-flex align-items-center justify-content-center" style="min-height: 400px; border-radius: 20px;">
                        <img src="/assets/images/${p.foto_utama}" alt="${p.nama_produk}" class="img-fluid" style="max-height: 350px;">
                        ${isDiscount ? `<span class="badge bg-danger position-absolute top-3 start-3 badge-custom">Diskon ${p.diskon}%</span>` : ''}
                    </div>
                    <!-- Small gallery items -->
                    <div class="d-flex gap-3">
                        <div class="card-modern p-2 active" style="width: 80px; height: 80px; cursor: pointer; border-color: var(--primary-color);">
                            <img src="/assets/images/${p.foto_utama}" alt="gallery" class="img-fluid h-100 w-100" style="object-fit: contain;">
                        </div>
                        <div class="card-modern p-2" style="width: 80px; height: 80px; cursor: pointer; opacity: 0.6;">
                            <img src="https://images.unsplash.com/photo-1542496658-e33a6d0d50f6?auto=format&fit=crop&w=150&q=80" alt="gallery" class="img-fluid h-100 w-100" style="object-fit: contain;">
                        </div>
                    </div>
                </div>

                <!-- Product Specifications -->
                <div class="col-lg-6 col-12">
                    <div class="d-flex flex-column h-100 justify-content-center">
                        <span class="badge bg-primary align-self-start badge-custom mb-2">Original Brand</span>
                        <h2 class="fw-bold mb-1">${p.nama_produk}</h2>
                        
                        <div class="d-flex flex-wrap align-items-center gap-3 mb-3">
                            <span class="text-muted-custom small"><i class="fa fa-barcode text-primary"></i> Barcode: <strong>${p.barcode}</strong></span>
                            <span class="text-muted-custom small"><i class="fa fa-boxes text-primary"></i> SKU: <strong>${p.sku}</strong></span>
                            <span class="text-muted-custom small"><i class="fa fa-weight-hanging text-primary"></i> Berat: <strong>${p.berat}g</strong></span>
                        </div>

                        <hr class="border-custom my-3">

                        <!-- Pricing and Discount -->
                        <div class="mb-4">
                            ${isDiscount ? `
                                <div class="d-flex align-items-center gap-2 mb-1">
                                    <span class="text-decoration-line-through text-muted fs-5">${formatRupiah(p.harga)}</span>
                                    <span class="badge bg-danger-subtle text-danger font-bold rounded-pill px-2 py-1 small">Diskon ${p.diskon}%</span>
                                </div>
                            ` : ''}
                            <h2 class="fw-bold text-primary mb-1">${formatRupiah(finalPrice)}</h2>
                            <p class="text-muted-custom small mb-0 mt-2">
                                Status Stok: 
                                ${p.stok > 0 ? `<span class="badge bg-success-subtle text-success border border-success px-2 py-1"><i class="fa fa-check-circle"></i> Tersedia (${p.stok} unit)</span>` : `<span class="badge bg-danger-subtle text-danger border border-danger px-2 py-1"><i class="fa fa-times-circle"></i> Stok Habis</span>`}
                            </p>
                        </div>

                        <!-- Description -->
                        <div class="mb-4">
                            <h6 class="fw-bold text-gradient mb-2">Deskripsi Produk:</h6>
                            <p class="text-muted-custom leading-relaxed">${p.deskripsi || "Tidak ada deskripsi produk."}</p>
                        </div>

                        <!-- Actions -->
                        <div class="d-flex flex-wrap gap-3 align-items-center">
                            <div class="input-group" style="max-width: 130px;">
                                <button class="btn btn-outline-secondary border-custom" type="button" id="btnQtyMinus"><i class="fa fa-minus"></i></button>
                                <input type="number" class="form-control text-center border-custom" value="1" min="1" max="${p.stok}" id="inputQty">
                                <button class="btn btn-outline-secondary border-custom" type="button" id="btnQtyPlus"><i class="fa fa-plus"></i></button>
                            </div>
                            
                            <button class="btn btn-primary btn-add-to-cart px-4 py-3 d-flex align-items-center gap-2 rounded-3 shadow-sm flex-fill flex-sm-none" data-product-id="${p.id}" id="btnAddToCartMain" ${p.stok <= 0 ? 'disabled' : ''}>
                                <i class="fa-solid fa-cart-shopping"></i> ${p.stok <= 0 ? 'Stok Habis' : 'Tambah Ke Keranjang'}
                            </button>
                        </div>
                    </div>
                </div>
            `;
            $("#productDetailContainer").html(detailHtml);

            // Bind Qty Buttons inside detailHtml after injection
            $("#btnQtyMinus").click(function() {
                const input = $("#inputQty");
                let val = parseInt(input.val());
                if (val > 1) {
                    input.val(val - 1);
                }
            });

            $("#btnQtyPlus").click(function() {
                const input = $("#inputQty");
                let val = parseInt(input.val());
                if (val < p.stok) {
                    input.val(val + 1);
                }
            });

            $("#btnAddToCartMain").click(function() {
                const qty = parseInt($("#inputQty").val());
                window.loadCartCount();
                // trigger app.js quick add logic but with chosen qty
                $.ajax({
                    url: "/api/cart.php",
                    method: "POST",
                    data: { action: "add", produk_id: productId, qty: qty },
                    success: function(resp) {
                        Swal.fire({ icon: 'success', title: 'Berhasil!', text: resp.message, timer: 1500, showConfirmButton: false });
                        window.loadCartCount();
                    },
                    error: function(xhr) {
                        Swal.fire({ icon: 'error', title: 'Gagal!', text: xhr.responseJSON?.message || 'Error' });
                    }
                });
            });
        });
    };

    // Load reviews
    const loadReviews = () => {
        $.get(`/api/reviews.php?produk_id=${productId}`, function(reviews) {
            $("#totalReviewsCount").text(`Berdasarkan ${reviews.length} ulasan`);
            
            if (reviews.length === 0) {
                $("#averageRatingText").text("0.0");
                $("#averageStars").html(`<i class="far fa-star"></i><i class="far fa-star"></i><i class="far fa-star"></i><i class="far fa-star"></i><i class="far fa-star"></i>`);
                $("#reviewsList").html(`<p class="text-center text-muted-custom py-3">Belum ada ulasan untuk produk ini.</p>`);
                return;
            }

            // Calc average
            const sum = reviews.reduce((acc, r) => acc + r.rating, 0);
            const avg = (sum / reviews.length).toFixed(1);
            $("#averageRatingText").text(avg);
            
            // Render average stars
            let avgStarsHtml = "";
            const roundedAvg = Math.round(avg);
            for (let i = 1; i <= 5; i++) {
                if (i <= roundedAvg) {
                    avgStarsHtml += `<i class="fa fa-star text-warning"></i>`;
                } else {
                    avgStarsHtml += `<i class="far fa-star text-warning"></i>`;
                }
            }
            $("#averageStars").html(avgStarsHtml);

            let reviewItemsHtml = "";
            reviews.forEach(r => {
                let starsHtml = "";
                for (let i = 1; i <= 5; i++) {
                    if (i <= r.rating) {
                        starsHtml += `<i class="fa fa-star text-warning"></i>`;
                    } else {
                        starsHtml += `<i class="far fa-star text-secondary"></i>`;
                    }
                }

                reviewItemsHtml += `
                    <div class="card-modern bg-transparent border-custom p-3">
                        <div class="d-flex align-items-start gap-3">
                            <img src="${r.customer_foto || 'https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?auto=format&fit=crop&w=100&q=80'}" alt="Customer" class="rounded-circle" style="width: 48px; height: 48px; object-fit: cover;">
                            <div class="w-100">
                                <div class="d-flex align-items-center justify-content-between mb-1">
                                    <h6 class="fw-bold mb-0">${r.customer_name}</h6>
                                    <span class="text-muted-custom small">${r.created_at}</span>
                                </div>
                                <div class="mb-2">${starsHtml}</div>
                                <p class="text-muted-custom mb-0">${r.ulasan || "Tidak ada komentar."}</p>
                                
                                ${r.balasan_admin ? `
                                    <div class="card-modern bg-light border-0 p-3 mt-3">
                                        <div class="d-flex align-items-center gap-2 mb-1">
                                            <i class="fa-solid fa-reply text-primary" style="transform: scaleX(-1);"></i>
                                            <h6 class="fw-bold text-gradient mb-0">Balasan Admin:</h6>
                                        </div>
                                        <p class="text-muted-custom mb-0 small">${r.balasan_admin}</p>
                                    </div>
                                ` : ''}
                            </div>
                        </div>
                    </div>
                `;
            });
            $("#reviewsList").html(reviewItemsHtml);
        });
    };

    loadProductDetails();
    loadReviews();

    // Submit Review Form
    $("#formReview").submit(function(e) {
        e.preventDefault();
        
        // Ensure user is customer logged in
        if (!window.PHP_SESSION.user) {
            Swal.fire({
                icon: 'warning',
                title: 'Perhatian!',
                text: 'Silakan login terlebih dahulu untuk memberikan ulasan.',
                showCancelButton: true,
                confirmButtonText: 'Login Sekarang',
                cancelButtonText: 'Batal'
            }).then((res) => {
                if (res.isConfirmed) {
                    window.location.href = "/login.php";
                }
            });
            return;
        }

        const rating = $("#reviewRating").val();
        const comment = $("#reviewComment").val();

        $.ajax({
            url: "/api/reviews.php",
            method: "POST",
            data: {
                produk_id: productId,
                rating: rating,
                ulasan: comment
            },
            success: function(response) {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: response.message,
                    timer: 1500,
                    showConfirmButton: false
                });
                $("#reviewComment").val("");
                loadReviews();
            },
            error: function(xhr) {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: xhr.responseJSON?.message || 'Gagal mengirimkan ulasan.'
                });
            }
        });
    });
});
</script>

<?php
include 'includes/footer.php';
?>
