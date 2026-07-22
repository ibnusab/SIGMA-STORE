<?php
include 'includes/admin_header.php';
?>

<div class="row g-4">
    <!-- 1. Store Identity Settings (Left Row) -->
    <div class="col-lg-6 col-12">
        <div class="card-modern p-4 h-100">
            <h5 class="fw-bold mb-4 d-flex align-items-center gap-2">
                <i class="fa-solid fa-store text-primary"></i> Identitas Toko Utama
            </h5>

            <form id="formStoreSettings">
                <div class="mb-3">
                    <label for="setNamaToko" class="form-label small text-muted-custom fw-semibold">Nama Toko:</label>
                    <input type="text" class="form-control border-custom" id="setNamaToko" value="Sigma Store" required>
                </div>

                <div class="mb-3">
                    <label for="setSlogan" class="form-label small text-muted-custom fw-semibold">Slogan / Tagline Toko:</label>
                    <input type="text" class="form-control border-custom" id="setSlogan" value="World Class Gadget & Premium Accessories" required>
                </div>

                <div class="mb-3">
                    <label for="setTelp" class="form-label small text-muted-custom fw-semibold">No. Telepon / Layanan Pelanggan:</label>
                    <input type="text" class="form-control border-custom" id="setTelp" value="021-99887766" required>
                </div>

                <div class="mb-3">
                    <label for="setEmail" class="form-label small text-muted-custom fw-semibold">Email Korespondensi:</label>
                    <input type="email" class="form-control border-custom" id="setEmail" value="support@sigmastore.com" required>
                </div>

                <div class="mb-4">
                    <label for="setAlamat" class="form-label small text-muted-custom fw-semibold">Alamat Kantor / Toko Fisik:</label>
                    <textarea class="form-control border-custom" id="setAlamat" rows="3" required>Ruko Emerald Blok B No. 12, Sudirman, Jakarta Selatan</textarea>
                </div>

                <button type="submit" class="btn btn-primary px-4 py-2 rounded-3">Simpan Konfigurasi</button>
            </form>
        </div>
    </div>

    <!-- 2. System and Maintenance Controls (Right Row) -->
    <div class="col-lg-6 col-12">
        <div class="card-modern p-4 mb-4">
            <h5 class="fw-bold mb-4 d-flex align-items-center gap-2">
                <i class="fa-solid fa-server-control text-primary"></i> Sistem & Pemeliharaan (Maintenance)
            </h5>

            <div class="mb-3 d-flex justify-content-between align-items-center border-bottom border-custom pb-3">
                <div>
                    <h6 class="fw-bold mb-0 text-dark">Mode Pemeliharaan</h6>
                    <p class="small text-muted-custom mb-0">Tutup website toko untuk pengunjung umum</p>
                </div>
                <div class="form-check form-switch fs-4">
                    <input class="form-check-input" type="checkbox" id="switchMaintenanceMode" style="cursor: pointer;">
                </div>
            </div>

            <div class="mb-3 d-flex justify-content-between align-items-center border-bottom border-custom pb-3">
                <div>
                    <h6 class="fw-bold mb-0 text-dark">Pembersihan Cache Sistem</h6>
                    <p class="small text-muted-custom mb-0">Hapus file cache sesi dan loading gambar untuk optimasi</p>
                </div>
                <button class="btn btn-outline-warning btn-sm rounded" id="btnClearCache"><i class="fa fa-broom"></i> Bersihkan</button>
            </div>

            <div class="mb-0 d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="fw-bold mb-0 text-dark">Reset & Seeding Database Toko</h6>
                    <p class="small text-muted-custom mb-0 text-danger">Kembalikan database ke data bawaan pabrik (Semua transaksi terhapus)</p>
                </div>
                <button class="btn btn-danger btn-sm rounded" id="btnResetSeedDb"><i class="fa fa-rotate-left"></i> Reset & Seed</button>
            </div>
        </div>

        <!-- DB Backup Restore Area -->
        <div class="card-modern p-4">
            <h5 class="fw-bold mb-3 d-flex align-items-center gap-2">
                <i class="fa-solid fa-clock-rotate-left text-primary"></i> Riwayat Backup & Pemulihan
            </h5>
            
            <div class="table-responsive">
                <table class="table table-sm text-muted-custom small">
                    <thead>
                        <tr>
                            <th>Waktu Backup</th>
                            <th>Nama File Backup</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>2026-07-20 14:12:09</td>
                            <td class="font-monospace">sigma_store_backup_1.sql</td>
                            <td><button class="btn btn-link btn-sm p-0 text-success fw-bold text-decoration-none btn-restore-simulator"><i class="fa fa-clock"></i> Restore</button></td>
                        </tr>
                        <tr>
                            <td>2026-07-18 09:44:31</td>
                            <td class="font-monospace">sigma_store_backup_initial.sql</td>
                            <td><button class="btn btn-link btn-sm p-0 text-success fw-bold text-decoration-none btn-restore-simulator"><i class="fa fa-clock"></i> Restore</button></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $("#adminPageTitle").text("Pengaturan Toko & Sistem");
    $("#adminPageSubtitle").text("Mengatur alamat detail, status pemeliharaan (maintenance), reset pabrik, dan log backup database");

    // Form Store Settings submission
    $("#formStoreSettings").submit(function(e) {
        e.preventDefault();
        
        Swal.fire({
            title: 'Simpan konfigurasi?',
            text: 'Informasi identitas toko akan langsung diupdate secara global.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#2563EB',
            confirmButtonText: 'Ya, Simpan'
        }).then((result) => {
            if (result.isConfirmed) {
                showToast("Identitas toko berhasil disimpan!", "success");
            }
        });
    });

    // Toggle maintenance status
    $("#switchMaintenanceMode").change(function() {
        const active = $(this).is(":checked");
        showToast(active ? "Mode Pemeliharaan DIAKTIFKAN!" : "Mode Pemeliharaan DINONAKTIFKAN!", "info");
    });

    // Clear Cache Button
    $("#btnClearCache").click(function() {
        Swal.fire({
            title: 'Bersihkan Cache?',
            text: 'Ini akan melonggarkan memory sistem penyimpanan lokal.',
            icon: 'info',
            showCancelButton: true,
            confirmButtonColor: '#F59E0B',
            confirmButtonText: 'Bersihkan'
        }).then((res) => {
            if (res.isConfirmed) {
                Swal.fire({ title: 'Menghapus...', allowOutsideClick: false, didOpen: () => { Swal.showLoading() } });
                setTimeout(() => {
                    Swal.close();
                    Swal.fire({ icon: 'success', title: 'Cache Terhapus!', text: 'File cache session berhasil dibersihkan dengan mulus.', timer: 1500, showConfirmButton: false });
                }, 1000);
            }
        });
    });

    // Reset & Seed database trigger
    $("#btnResetSeedDb").click(function() {
        Swal.fire({
            title: 'RESET DATA BAWAAN PABRIK?',
            text: 'Semua transaksi belanja, voucher baru, dan kustomisasi produk akan DIHAPUS PERMANEN. Database akan dikembalikan ke data awal demo!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#EF4444',
            cancelButtonColor: '#64748B',
            confirmButtonText: 'Ya, Reset Total!',
            cancelButtonText: 'Batal'
        }).then((res) => {
            if (res.isConfirmed) {
                Swal.fire({ title: 'Mereset database...', text: 'Mengunggah SQL initial seeding...', allowOutsideClick: false, didOpen: () => { Swal.showLoading() } });
                
                $.post("/api/admin/database-reset.php", function(resp) {
                    Swal.close();
                    if (resp.status === "success") {
                        Swal.fire({
                            icon: 'success',
                            title: 'Database Ter-Reset!',
                            text: resp.message,
                            confirmButtonColor: '#2563EB'
                        }).then(() => {
                            window.location.reload();
                        });
                    }
                });
            }
        });
    });

    // Restore simulator click
    $(".btn-restore-simulator").click(function() {
        Swal.fire({
            title: 'Restore Database?',
            text: 'Apakah Anda yakin ingin memulihkan database ke poin backup ini?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#22C55E',
            confirmButtonText: 'Ya, Pulihkan!'
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({ title: 'Memulihkan...', allowOutsideClick: false, didOpen: () => { Swal.showLoading() } });
                setTimeout(() => {
                    Swal.close();
                    Swal.fire({ icon: 'success', title: 'Pemulihan Sukses!', text: 'Database berhasil dikembalikan ke poin backup dengan sempurna.' });
                }, 1200);
            }
        });
    });
});
</script>

<?php
include 'includes/admin_footer.php';
?>
