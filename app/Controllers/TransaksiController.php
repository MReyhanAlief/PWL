<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Services\RajaOngkirService; 

class TransaksiController extends BaseController
{
    protected $cart;
    protected $transactionModel;
    protected $transactionDetailModel;

    public function __construct()
    {
        helper(['number', 'form']);
        $this->cart = service('cart');
        
        $this->transactionModel = new \App\Models\TransactionModel(); 
        $this->transactionDetailModel = new \App\Models\TransactionDetailModel();
    }

    public function index()
    {  
        $data = [
            'items' => $this->cart->contents(),
            'total' => $this->cart->total()
        ];

        return view('v_keranjang', $data);
    }

    public function cart_add()
    {
        $this->cart->insert([
            'id'      => $this->request->getPost('id'),
            'qty'     => 1,
            'price'   => $this->request->getPost('harga'),
            'name'    => $this->request->getPost('nama'),
            'options' => [
                'foto' => $this->request->getPost('foto')
            ]
        ]);
        
        session()->setFlashdata(
            'success',
            'Produk berhasil ditambahkan ke keranjang. 
            <a href="' . base_url('keranjang') . '">Lihat</a>'
        );
        
        return redirect()->to(base_url('/'));
    } 

    public function cart_edit()
    {
        $i = 1;

        foreach ($this->cart->contents() as $item) {

            $qty = $this->request->getPost('qty' . $i++);

            $this->cart->update([
                'rowid' => $item['rowid'],
                'qty'   => $qty
            ]);
        }

        session()->setFlashdata(
            'success',
            'Keranjang berhasil diperbarui'
        );

        return redirect()->to(base_url('keranjang'));
    }

    public function cart_delete($rowid)
    {
        $this->cart->remove($rowid);

        session()->setFlashdata(
            'success',
            'Produk berhasil dihapus dari keranjang'
        );

        return redirect()->to(base_url('keranjang'));
    }

    public function cart_clear()
    {
        $this->cart->destroy();

        session()->setFlashdata(
            'success',
            'Keranjang berhasil dikosongkan'
        );

        return redirect()->to(base_url('keranjang'));
    }

    public function checkout()
    {  
        $data = [
            'items' => $this->cart->contents(),
            'total' => $this->cart->total() 
        ];

        return view('v_checkout', $data);
    }

    public function destinations()
    {
        $search = strtolower($this->request->getGet('q') ?? ''); 

        $mockKota = [
            ['id' => '501', 'text' => 'Kota Semarang'],
            ['id' => '502', 'text' => 'Kab. Semarang'],
            ['id' => '151', 'text' => 'Jakarta Barat'],
            ['id' => '152', 'text' => 'Jakarta Selatan'],
            ['id' => '153', 'text' => 'Jakarta Pusat'],
            ['id' => '399', 'text' => 'Kota Tangerang'],
            ['id' => '444', 'text' => 'Kota Surabaya'],
            ['id' => '222', 'text' => 'Kota Bandung'],
        ];

        if (empty($search)) {
            return $this->response->setJSON([
                'results' => $mockKota
            ]);
        }

        $results = [];
        foreach ($mockKota as $kota) {
            if (strpos(strtolower($kota['text']), $search) !== false) {
                $results[] = $kota;
            }
        }

        return $this->response->setJSON([
            'results' => $results
        ]);
    }

    public function costs()
    {
        // Kita tangkap ID kota yang dipilih (misal Semarang id-nya 501)
        $destination = $this->request->getGet('destination');

        $results = [
            [
                'service'     => 'REG',
                'description' => 'Layanan Reguler JNE',
                'cost'        => 15000, // Tarif Rp 15.000
                'etd'         => '2-3 HARI'
            ],
            [
                'service'     => 'YES',
                'description' => 'Yakin Esok Sampai',
                'cost'        => 30000, // Tarif Rp 30.000
                'etd'         => '1 HARI'
            ]
        ];

        return $this->response->setJSON($results);
    }

    public function buy()
    { 
        $cartItems = $this->cart->contents();

        if (empty($cartItems)) {
            return redirect()->back();
        }

        $db = \Config\Database::connect();
        $db->transStart(); 

        $total_harga = 0;
        foreach ($cartItems as $item) {
            $total_harga += $item['qty'] * $item['price'];
        }

        $voucher_code = $this->request->getPost('voucher_code') ?? ''; // Disesuaikan nama field v_checkout kamu

        $biaya_jasa     = $this->hitung_biaya_jasa($total_harga);
        $diskon_voucher = $this->hitung_diskon_voucher($total_harga, $voucher_code);
        $free_mouse     = $this->hitung_free_mouse($total_harga);

        $subtotal_akhir = $total_harga + $biaya_jasa - $diskon_voucher - $free_mouse;

        $ongkir = (int) $this->request->getPost('ongkir');
        $grand_total = $subtotal_akhir + $ongkir;

        $transaction = [
            'username'         => session()->get('username'),
            'alamat'           => $this->request->getPost('alamat'),
            'ongkir'           => $ongkir,
            'total_harga'      => $total_harga,      
            'biaya_jasa'       => $biaya_jasa,       
            'voucher_code'     => $voucher_code,     
            'diskon_voucher'   => $diskon_voucher,   
            'free_mouse'       => $free_mouse,       
            'subtotal'         => $subtotal_akhir,   
            'grand_total'      => $grand_total,       
            'status'           => 0, 
        ];

        if (!$this->transactionModel->insert($transaction)) {
            $db->transRollback();
            return redirect()->back()->with('error', 'Gagal membuat transaksi');
        }

        $transactionId = $this->transactionModel->getInsertID();

        foreach ($cartItems as $item) {
            $this->transactionDetailModel->insert([
                'transaction_id' => $transactionId,
                'product_id'     => $item['id'],
                'jumlah'         => $item['qty'],
                'diskon'         => 0,
                'subtotal_harga' => $item['qty'] * $item['price'] 
            ]);
        }

        $db->transComplete();

        if (!$db->transStatus()) {
            return redirect()->back()->with('error', 'Gagal membuat transaksi');
        }

        $this->cart->destroy();
        return redirect()->to(base_url())->with('success', 'Transaksi berhasil dibuat!');
    }

    public function history()
    {
        $username = session()->get('username'); 
     
        $transactions = $this->transactionModel->where('username', $username)->findAll();
        $transactionIds = array_column($transactions, 'id');

        $products = $this->transactionDetailModel->getProductsByTransactionIds($transactionIds);

        $data = [
            'username'      => $username,
            'transactions'  => $transactions,
            'products'      => $products
        ]; 

        return view('v_history', $data);
    }

    private function hitung_biaya_jasa($total_harga)
    {
        if ($total_harga <= 10000000) {
            return $total_harga * 0.01;
        } else {
            return $total_harga * 0.02;
        }
    }

    private function hitung_diskon_voucher($total_harga, $voucher_code)
    {
        $voucher = strtoupper(trim($voucher_code));

        switch ($voucher) {
            case 'PROMO2025':
                return $total_harga * 0.10;
            case 'PROMO2026':
                return $total_harga * 0.15;
            case 'AKHIRTAHUN':
                return $total_harga * 0.25;
            default:
                return 0;
        }
    }

    private function hitung_free_mouse($total_harga)
    {
        if ($total_harga > 15000000) {
            return 150000;
        }
        return 0;
    }
}