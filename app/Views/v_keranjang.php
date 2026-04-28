<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<style>
    .cart-card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
    }
    .table thead th {
        background-color: #f8f9fa;
        border-bottom: none;
        color: #666;
        font-weight: 600;
        padding: 15px;
    }
    .prod-img {
        width: 70px;
        height: 70px;
        border-radius: 10px;
        object-fit: cover;
    }
    .qty-input {
        width: 60px !important;
        text-align: center;
        border-radius: 8px;
    }
    .total-label {
        color: #888;
        font-size: 0.9rem;
        margin-bottom: 5px;
    }
    .total-amount {
        font-size: 1.5rem;
        font-weight: 700;
        color: #2ecc71;
    }
    .btn-checkout {
        padding: 12px 30px;
        border-radius: 10px;
        font-weight: 600;
        transition: all 0.3s;
    }
    .btn-checkout:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(13, 110, 253, 0.3);
    }
</style>

<section class="section">
    <div class="card cart-card">
        <div class="card-body p-4">
            <div class="mb-4">
                <a href="<?= base_url('produk') ?>" class="text-decoration-none text-muted">
                    <i class="bi bi-arrow-left"></i> Kembali Belanja
                </a>
                <h2 class="mt-3 fw-bold">Keranjang Belanja</h2>
            </div>

            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Harga</th>
                            <th style="width: 100px;">Jumlah</th>
                            <th>Subtotal</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <img src="https://www.droidlime.com/wp-content/uploads/2024/05/Asus-ROG-Strix-G12.jpg" class="prod-img shadow-sm" alt="Produk">
                                    <div>
                                        <h6 class="mb-0 fw-bold">Asus ROG STRIX G12</h6>
                                        <small class="text-muted">Elektronik</small>
                                    </div>
                                </div>
                            </td>
                            <td>Rp 15.000.000</td>
                            <td>
                                <input type="number" class="form-control qty-input" value="1" min="1">
                            </td>
                            <td><span class="fw-bold text-dark">Rp 15.000.000</span></td>
                            <td class="text-center">
                                <a href="#" class="btn btn-outline-danger btn-sm border-0">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <hr class="my-4" style="border-top: 2px dashed #eee;">

            <div class="row align-items-center">
                <div class="col-md-6 mb-3 mb-md-0">
                    <p class="total-label mb-0">Total Pembayaran:</p>
                    <div class="total-amount">Rp 15.000.000</div>
                </div>
                <div class="col-md-6 text-md-end">
                    <a href="#" class="btn btn-primary btn-checkout shadow-sm">
                        Lanjut Pembayaran <i class="bi bi-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
