<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="row">
    <div class="col-lg-6">
        <?= form_open('buy', 'class="row g-3"', ['username' => session()->get('username')]) ?>

        <input type="hidden" name="total_harga" id="total_harga" value="<?= $total ?>">

        <div class="col-12">
            <?= form_label('Nama Pembeli', 'nama', ['class' => 'form-label']) ?>
            <?= form_input([
                'name'     => 'nama',
                'id'       => 'nama',
                'class'    => 'form-control',
                'value'    => session()->get('username'),
                'readonly' => true]) ?>
        </div>

        <div class="col-12">
            <?= form_label('Alamat Lengkap', 'alamat', ['class' => 'form-label']) ?>
            <?= form_input([
                'name'     => 'alamat',
                'id'       => 'alamat',
                'class'    => 'form-control',
                'required' => true]) ?>
        </div> 

        <div class="col-12"> 
            <label for="kelurahan" class="form-label">Kelurahan / Kota Tujuan</label>
            <select name="kelurahan" id="kelurahan" class="form-select" style="width: 100%;" required>
                <option value=""></option>
            </select>
        </div>

        <div class="col-12"> 
            <label for="layanan" class="form-label">Layanan Ekspedisi (JNE)</label> 
            <select name="layanan" id="layanan" class="form-select" required>
                <option value="">-- Pilih Wilayah Dahulu --</option>
            </select>
        </div>

        <div class="col-12">
            <?= form_label('Ongkos Kirim (IDR)', 'ongkir_view', ['class' => 'form-label']) ?>
            <input type="number" name="ongkir" id="ongkir" class="form-control" value="0" readonly>
        </div>

        <div class="col-12">
            <?= form_label('Kode Voucher', 'voucher_code', ['class' => 'form-label']) ?>
            <?= form_input([
                'name'        => 'voucher_code',
                'id'          => 'voucher_code',
                'class'       => 'form-control',
                'placeholder' => 'Masukkan kode voucher jika ada']) ?>
            <small class="text-muted">Tersedia: PROMO2025 (10%), PROMO2026 (15%), AKHIRTAHUN (25% 🎉)</small>
        </div>

        <div class="col-12 mt-4">
            <?= form_submit('submit', 'Buat Pesanan Sekarang', ['class' => 'btn btn-primary w-100 p-2 fw-bold']) ?>
        </div>

        <?= form_close() ?> 
    </div>

    <div class="col-lg-6">
        <div class="p-3 bg-light rounded border">
            <h5 class="card-title p-0 mb-3">Ringkasan Pesanan</h5>
            <table class="table table-sm align-middle">
                <thead>
                    <tr>
                        <th scope="col">Nama Produk</th>
                        <th scope="col">Harga</th>
                        <th scope="col" class="text-center">Jumlah</th>
                        <th scope="col">Sub Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($items)) : foreach ($items as $item) : ?>
                    <tr>
                        <td><?= $item['name'] ?></td>
                        <td><?= number_to_currency($item['price'], 'IDR') ?></td>
                        <td class="text-center"><?= $item['qty'] ?></td>
                        <td><?= number_to_currency($item['price'] * $item['qty'], 'IDR') ?></td>
                    </tr>
                    <?php endforeach; endif; ?>
                    <tr class="table-group-divider">
                        <td colspan="3">Subtotal Produk</td>
                        <td><?= number_to_currency($total, 'IDR') ?></td>
                    </tr>
                    <tr>
                        <td colspan="3" class="text-danger">Diskon Voucher</td>
                        <td id="diskon_voucher" class="text-danger">-IDR 0</td>
                    </tr>
                    <tr>
                        <td colspan="3" class="text-muted">Biaya Jasa Admin</td>
                        <td id="biaya_jasa" class="text-muted">IDR 0</td>
                    </tr>
                    <tr>
                        <td colspan="3" class="text-success">Hadiah (Free Mouse)</td>
                        <td id="free_mouse" class="text-success">IDR 0</td>
                    </tr>
                    <tr>
                        <td colspan="3" class="fw-bold">Subtotal Akhir Promo</td>
                        <td id="subtotal_akhir" class="fw-bold">IDR 0</td>
                    </tr>
                    <tr class="table-primary">
                        <td colspan="3" class="fw-bold text-primary">Grand Total (incl. Ongkir)</td>
                        <td><span id="grand_total" class="fw-bold text-primary">IDR 0</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('script') ?>
<script>
$(document).ready(function() {
    let ongkir = 0;
    const subtotal = parseInt("<?= $total ?>") || 0;

    const voucherRates = {
        'PROMO2025': 0.10,
        'PROMO2026': 0.15,
        'AKHIRTAHUN': 0.25
    };

    function formatIDR(num) {
        return `IDR ${Math.round(num).toLocaleString('id-ID')}`;
    }

    function hitungSemua() {
        let voucherInput = $('#voucher_code').val().toUpperCase().trim();
        let voucherRate = voucherRates[voucherInput] || 0;

        let biayaJasaRate = subtotal <= 10000000 ? 0.01 : 0.02;
        let biayaJasa = subtotal * biayaJasaRate;
        let diskonVoucher = subtotal * voucherRate;
        let freeMouse = subtotal > 15000000 ? 150000 : 0;

        let subtotalAkhir = subtotal + biayaJasa - diskonVoucher - freeMouse;
        let grandTotal = subtotalAkhir + ongkir;

        $('#biaya_jasa').text(formatIDR(biayaJasa));
        $('#diskon_voucher').text(diskonVoucher > 0 ? `-${formatIDR(diskonVoucher)}` : formatIDR(0));
        $('#free_mouse').text(freeMouse > 0 ? `-${formatIDR(freeMouse)}` : formatIDR(0));
        $('#subtotal_akhir').text(formatIDR(subtotalAkhir));
        $('#grand_total').text(formatIDR(grandTotal));
        
        $('#ongkir').val(ongkir);

        $('#total_harga').val(Math.round(subtotalAkhir)); 
    }

    // Inisialisasi Dropdown Wilayah RajaOngkir
    $('#kelurahan').select2({
        placeholder: 'Ketik minimal 3 huruf wilayah tujuan...',
        minimumInputLength: 3, 
        allowClear: true,
        ajax: {
            url: '<?= site_url('ajax/destinations') ?>',
            dataType: 'json',
            delay: 300,
            data: function(params) {
                return { q: params.term };
            },
            processResults: function(data) {
                return {
                    results: data.results ? data.results : data
                };
            },
            cache: true
        }
    });

    $("#kelurahan").on('change', function () {
        let id_kelurahan = $(this).val();
        if(!id_kelurahan) return;

        $("#layanan").html('<option value="">-- Menghubungi Kurir RajaOngkir --</option>');
        ongkir = 0;
        hitungSemua(); 

        $.ajax({
            url: "<?= site_url('ajax/costs') ?>", 
            dataType: "json",
            data: { destination: id_kelurahan },
            success: function (data) { 
                $("#layanan").html('<option value="">-- Pilih Layanan Ongkir JNE --</option>');
                
                let listData = data.results ? data.results : data;
                
                listData.forEach(function (item) {
                    $("#layanan").append(
                        $('<option>', {
                            value: item.cost,
                            text: `${item.description} (${item.service}) : IDR ${parseInt(item.cost).toLocaleString('id-ID')} (Estimasi ${item.etd} Hari)`
                        })
                    );
                });
            },
            error: function() {
                $("#layanan").html('<option value="">Gagal memuat ongkos kirim. Masukkan manual.</option>');
            }
        });
    });

    $("#layanan").on('change', function() {
        let val = $(this).val();
        ongkir = val ? parseInt(val) : 0;
        hitungSemua();
    });

    // Event saat mengetik kode voucher promo
    $("#voucher_code").on('keyup change', function() {
        hitungSemua();
    });

    hitungSemua();
});
</script>
<?= $this->endSection() ?>