<?php
include 'includes/customer_header.php';
?>

<!-- 1. Stats and Welcome greetings card -->
<div class="card-modern p-4 mb-4 bg-gradient-primary text-white border-0">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
        <div>
            <h3 class="fw-bold text-white mb-1">Halo, Selamat Datang Kembali!</h3>
            <p class="text-white-50 small mb-0">Disini Anda dapat memantau status pesanan, melihat riwayat transaksi pembelian, dan mencetak invoice struk.</p>
        </div>
        <div class="d-flex gap-3 text-center">
            <div class="bg-white-10 p-3 rounded text-white" style="backdrop-filter: blur(5px);">
                <span class="d-block small text-white-50">PESANAN SAYA</span>
                <strong class="fs-4" id="statCustOrdersCount">0</strong>
            </div>
            <div class="bg-white-10 p-3 rounded text-white" style="backdrop-filter: blur(5px);">
                <span class="d-block small text-white-50">DI KERANJANG</span>
                <strong class="fs-4" id="statCustCartCount">0</strong>
            </div>
        </div>
    </div>
</div>

<!-- 2. Active / Pending Transactions Table -->
<div class="card-modern p-4 mb-4">
    <h5 class="fw-bold mb-3 text-gradient d-flex align-items-center gap-2">
        <i class="fa-solid fa-clock-rotate-left"></i> Riwayat Transaksi Belanja
    </h5>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr class="text-muted-custom border-bottom">
                    <th>Kode Order</th>
                    <th>Tanggal Order</th>
                    <th>Total Pembayaran</th>
                    <th>Metode Pembayaran</th>
                    <th>Status Pesanan</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody id="custOrdersTableBody">
                <tr>
                    <td colspan="6" class="text-center py-4">Memuat riwayat transaksi Anda...</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<!-- 3. Shipping Address Section -->
<div class="card-modern p-4">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
        <h5 class="fw-bold mb-0 text-gradient"><i class="fa-solid fa-map-location-dot"></i> Daftar Alamat Pengiriman Saya</h5>
        <button class="btn btn-primary btn-sm rounded btn-add-address"><i class="fa-solid fa-plus me-1"></i> Tambah Alamat Baru</button>
    </div>

    <div class="row g-3" id="custAddressesList">
        <div class="col-12 text-center py-4">
            <span class="text-muted">Memuat alamat pengiriman Anda...</span>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    const sessionUser = window.PHP_SESSION.user;
    let customerAddresses = [];
 
    const loadAddresses = () => {
        $.get("/api/alamat.php", function(addresses) {
            customerAddresses = addresses;
            if (addresses.length === 0) {
                $("#custAddressesList").html('<div class="col-12 text-center text-muted small py-3">Belum ada alamat pengiriman. Silakan tambah alamat baru.</div>');
                return;
            }

            let html = "";
            addresses.forEach(addr => {
                const isUtama = addr.status_utama === 1;
                html += `
                    <div class="col-md-6 col-12">
                        <div class="p-3 border border-custom rounded-3 bg-light h-100" style="${isUtama ? 'border-color: var(--color-primary) !important;' : 'opacity: 0.85;'}">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge ${isUtama ? 'bg-primary' : 'bg-secondary'}">${addr.label_alamat}${isUtama ? ' (Utama)' : ''}</span>
                                <button class="btn btn-link text-primary p-0 small text-decoration-none btn-edit-address" data-id="${addr.id}"><i class="fa fa-pen"></i> Ubah</button>
                            </div>
                            <strong class="text-dark small d-block mb-1">Penerima: ${addr.penerima} (${addr.no_hp})</strong>
                            <p class="small text-muted-custom mb-1">
                                ${addr.provinsi}, ${addr.kota_kabupaten}, ${addr.kecamatan}, ${addr.kode_pos}
                            </p>
                            <p class="small text-muted-custom mb-0"><strong>Detail:</strong> ${addr.detail_alamat}</p>
                        </div>
                    </div>
                `;
            });
            $("#custAddressesList").html(html);
        });
    };

    const loadCustomerDashboard = () => {
        // Load Orders
        $.get("/api/orders.php", function(orders) {
            $("#statCustOrdersCount").text(orders.length);
 
            if (orders.length === 0) {
                $("#custOrdersTableBody").html(`<tr><td colspan="6" class="text-center py-4 text-muted">Anda belum memiliki riwayat transaksi apapun.</td></tr>`);
                return;
            }
 
            let html = "";
            orders.forEach(order => {
                // Status mapping
                let statusBadge = "";
                if (order.status_order === "pending") {
                    statusBadge = `<span class="badge bg-warning text-dark">Menunggu Verifikasi</span>`;
                } else if (order.status_order === "diproses") {
                    statusBadge = `<span class="badge bg-primary">Diproses</span>`;
                } else if (order.status_order === "dikirim") {
                    statusBadge = `<span class="badge bg-info">Dikirim (Resi: ${order.resi || '-'})</span>`;
                } else if (order.status_order === "selesai") {
                    statusBadge = `<span class="badge bg-success">Selesai</span>`;
                } else {
                    statusBadge = `<span class="badge bg-danger">Batal</span>`;
                }
 
                html += `
                    <tr class="border-bottom border-custom">
                        <td><a href="/invoice.php?kode=${order.kode_order}" class="fw-bold text-decoration-none text-gradient">${order.kode_order}</a></td>
                        <td class="small text-muted-custom">${order.tanggal_order}</td>
                        <td class="fw-bold text-primary">${formatRupiah(order.total_bayar)}</td>
                        <td class="text-capitalize small fw-semibold">${order.pembayaran?.metode_pembayaran || 'transfer'}</td>
                        <td>${statusBadge}</td>
                        <td class="text-end">
                            <a href="/invoice.php?kode=${order.kode_order}" class="btn btn-outline-primary btn-sm rounded"><i class="fa fa-print"></i> Struk / Upload</a>
                        </td>
                    </tr>
                `;
            });
            $("#custOrdersTableBody").html(html);
        });
 
        // Load Cart count
        $.get("/api/cart.php", function(resp) {
            $("#statCustCartCount").text(resp.items?.length || 0);
        });

        // Load Addresses
        loadAddresses();
    };
 
    loadCustomerDashboard();
 
    // Add/Edit Address Modal Form Function
    const showAddressModal = (address = null) => {
        const isEdit = address !== null;
        const title = isEdit ? 'Ubah Alamat Pengiriman' : 'Tambah Alamat Pengiriman';
        const label = isEdit ? address.label_alamat : 'Rumah';
        const penerima = isEdit ? address.penerima : (sessionUser?.nama_lengkap || '');
        const no_hp = isEdit ? address.no_hp : (sessionUser?.no_hp || '');
        const provinsi = isEdit ? address.provinsi : 'DKI Jakarta';
        const kota = isEdit ? address.kota_kabupaten : 'Jakarta Selatan';
        const kecamatan = isEdit ? address.kecamatan : 'Kebayoran Baru';
        const kodepos = isEdit ? address.kode_pos : '12110';
        const detail = isEdit ? address.detail_alamat : '';
        const isUtama = isEdit ? (address.status_utama === 1) : true;

        Swal.fire({
            title: title,
            html: `
                <div class="text-start">
                    <div class="row g-2">
                        <div class="col-6 mb-2">
                            <label class="form-label small fw-bold text-muted mb-1">Label Alamat:</label>
                            <input type="text" id="addrLabel" class="form-control form-control-sm" value="${label}" placeholder="Rumah, Kantor..." required>
                        </div>
                        <div class="col-6 mb-2">
                            <label class="form-label small fw-bold text-muted mb-1">Penerima:</label>
                            <input type="text" id="addrPenerima" class="form-control form-control-sm" value="${penerima}" placeholder="Nama Penerima" required>
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-bold text-muted mb-1">Nomor HP / WA:</label>
                        <input type="text" id="addrNoHp" class="form-control form-control-sm" value="${no_hp}" placeholder="08xxxxxxxxxx" required>
                    </div>
                    <div class="row g-2">
                        <div class="col-6 mb-2">
                            <label class="form-label small fw-bold text-muted mb-1">Provinsi:</label>
                            <input type="text" id="addrProvinsi" class="form-control form-control-sm" value="${provinsi}" placeholder="Provinsi" required>
                        </div>
                        <div class="col-6 mb-2">
                            <label class="form-label small fw-bold text-muted mb-1">Kota/Kabupaten:</label>
                            <input type="text" id="addrKota" class="form-control form-control-sm" value="${kota}" placeholder="Kota/Kabupaten" required>
                        </div>
                    </div>
                    <div class="row g-2">
                        <div class="col-6 mb-2">
                            <label class="form-label small fw-bold text-muted mb-1">Kecamatan:</label>
                            <input type="text" id="addrKecamatan" class="form-control form-control-sm" value="${kecamatan}" placeholder="Kecamatan" required>
                        </div>
                        <div class="col-6 mb-2">
                            <label class="form-label small fw-bold text-muted mb-1">Kode Pos:</label>
                            <input type="text" id="addrKodePos" class="form-control form-control-sm" value="${kodepos}" placeholder="Kode Pos" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted mb-1">Alamat Lengkap / Detail:</label>
                        <textarea id="addrDetail" class="form-control form-control-sm" rows="3" placeholder="Nama Jalan, RT/RW, No Rumah..." required>${detail}</textarea>
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="addrUtama" ${isUtama ? 'checked' : ''}>
                        <label class="form-check-label small fw-semibold text-muted" for="addrUtama">Jadikan Alamat Utama</label>
                    </div>
                </div>
            `,
            showCancelButton: true,
            confirmButtonColor: '#2563EB',
            confirmButtonText: 'Simpan Alamat',
            cancelButtonText: 'Batal',
            preConfirm: () => {
                const labelVal = $("#addrLabel").val().trim();
                const penerimaVal = $("#addrPenerima").val().trim();
                const noHpVal = $("#addrNoHp").val().trim();
                const provinsiVal = $("#addrProvinsi").val().trim();
                const kotaVal = $("#addrKota").val().trim();
                const kecamatanVal = $("#addrKecamatan").val().trim();
                const kodePosVal = $("#addrKodePos").val().trim();
                const detailVal = $("#addrDetail").val().trim();
                const utamaVal = $("#addrUtama").is(":checked") ? 1 : 0;

                if (!labelVal || !penerimaVal || !noHpVal || !provinsiVal || !kotaVal || !kecamatanVal || !kodePosVal || !detailVal) {
                    Swal.showValidationMessage('Semua inputan alamat wajib diisi!');
                    return false;
                }

                return {
                    id: isEdit ? address.id : null,
                    label_alamat: labelVal,
                    penerima: penerimaVal,
                    no_hp: noHpVal,
                    provinsi: provinsiVal,
                    kota_kabupaten: kotaVal,
                    kecamatan: kecamatanVal,
                    kode_pos: kodePosVal,
                    detail_alamat: detailVal,
                    status_utama: utamaVal
                };
            }
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: 'Menyimpan...',
                    allowOutsideClick: false,
                    didOpen: () => { Swal.showLoading(); }
                });

                $.ajax({
                    url: "/api/alamat-save.php",
                    method: "POST",
                    contentType: "application/json",
                    data: JSON.stringify(result.value),
                    success: function(resp) {
                        Swal.close();
                        if (resp.status === "success") {
                            showToast(resp.message, "success");
                            loadAddresses();
                        } else {
                            Swal.fire({ icon: 'error', title: 'Gagal!', text: resp.message });
                        }
                    },
                    error: function() {
                        Swal.close();
                        Swal.fire({ icon: 'error', title: 'Error!', text: 'Terjadi kesalahan sistem saat menyimpan alamat.' });
                    }
                });
            }
        });
    };

    // Add Address Button
    $(document).on("click", ".btn-add-address", function(e) {
        e.preventDefault();
        showAddressModal();
    });

    // Edit Address Button
    $(document).on("click", ".btn-edit-address", function(e) {
        e.preventDefault();
        const addrId = $(this).data("id");
        const found = customerAddresses.find(a => a.id === Number(addrId));
        if (found) {
            showAddressModal(found);
        }
    });
});
</script>

<?php
include 'includes/customer_footer.php';
?>
