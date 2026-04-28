<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<style>
    .product-card {
        border: none;
        border-radius: 12px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        overflow: hidden;
        background: #fff;
        height: 100%; /* Agar tinggi kartu sama dalam satu baris */
    }

    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }

    .product-img {
        width: 100%;
        height: 200px;
        object-fit: cover;
    }

    .category-label {
        color: #007bff;
        font-size: 11px;
        text-transform: uppercase;
        font-weight: 700;
        letter-spacing: 0.5px;
    }

    .product-title {
        font-size: 1.2rem;
        font-weight: 600;
        color: #2c3e50;
        margin: 10px 0;
    }

    .product-price {
        font-size: 1.1rem;
        font-weight: 700;
        color: #e67e22;
    }

    .btn-buy {
        width: 100%;
        border-radius: 8px;
        font-weight: 600;
    }
</style>

<section class="section">
    <div class="row">
        <!-- Produk 1 -->
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card product-card">
                <img src="https://www.droidlime.com/wp-content/uploads/2024/05/Asus-ROG-Strix-G12.jpg" class="product-img" alt="Laptop Gaming">
                <div class="card-body p-4">
                    <span class="category-label">Elektronik</span>
                    <h5 class="product-title">Laptop Gaming Mantap</h5>
                    <p class="card-text text-muted small">
                        Performa kencang buat ngoding CodeIgniter 4 dan main game berat tanpa lag!
                    </p>
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <span class="product-price">Rp 15.000.000</span>
                    </div>
                    <a href="<?= base_url('keranjang') ?>" class="btn btn-primary btn-buy mt-3 shadow-sm">Beli Sekarang</a>
                </div>
            </div>
        </div>

        <!-- Produk 2 -->
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card product-card">
                <img src="https://www.droidlime.com/wp-content/uploads/2024/05/Asus-ROG-Strix-G12.jpg" class="product-img" alt="Laptop Gaming">
                <div class="card-body p-4">
                    <span class="category-label">Elektronik</span>
                    <h5 class="product-title">Laptop Gaming Mantap</h5>
                    <p class="card-text text-muted small">
                        Performa kencang buat ngoding CodeIgniter 4 dan main game berat tanpa lag!
                    </p>
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <span class="product-price">Rp 15.000.000</span>
                    </div>
                    <a href="<?= base_url('keranjang') ?>" class="btn btn-primary btn-buy mt-3 shadow-sm">Beli Sekarang</a>
                </div>
            </div>
        </div>

        <!-- Produk 3 -->
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card product-card">
                <img src="https://www.droidlime.com/wp-content/uploads/2024/05/Asus-ROG-Strix-G12.jpg" class="product-img" alt="Laptop Gaming">
                <div class="card-body p-4">
                    <span class="category-label">Elektronik</span>
                    <h5 class="product-title">Laptop Gaming Mantap</h5>
                    <p class="card-text text-muted small">
                        Performa kencang buat ngoding CodeIgniter 4 dan main game berat tanpa lag!
                    </p>
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <span class="product-price">Rp 15.000.000</span>
                    </div>
                    <a href="<?= base_url('keranjang') ?>" class="btn btn-primary btn-buy mt-3 shadow-sm">Beli Sekarang</a>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
