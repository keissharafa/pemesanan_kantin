<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    // ================= CUSTOMER =================

    public function index(Request $request)
    {
        $vendors = DB::table('vendor')->get();

        $menus = [];

        if ($request->idvendor) {
            $menus = DB::table('menu')
                ->where('idvendor', $request->idvendor)
                ->get();
        }

        return view('customer.index', compact('vendors', 'menus'));
    }

    public function addToCart(Request $request)
    {
        $menu = Menu::find($request->idmenu);

        $cart = session()->get('cart', []);

        // Tambah item (pakai idmenu sebagai key konsisten)
        $cart[] = [
            'id'    => $menu->idmenu,
            'nama'  => $menu->nama_menu,
            'harga' => $menu->harga,
        ];

        session()->put('cart', $cart);

        return redirect('/?idvendor=' . $request->idvendor);
    }

    public function increase(Request $request)
    {
        $id   = $request->input('id');
        $cart = session()->get('cart', []);

        foreach ($cart as $item) {
            if ($item['id'] == $id) {
                $cart[] = $item;
                break;
            }
        }

        session()->put('cart', $cart);
        return response()->json(['success' => true]);
    }

    public function decrease(Request $request)
    {
        $id   = $request->input('id');
        $cart = session()->get('cart', []);

        $keys = array_reverse(array_keys($cart));
        foreach ($keys as $index) {
            if ($cart[$index]['id'] == $id) {
                unset($cart[$index]);
                break;
            }
        }

        session()->put('cart', array_values($cart));
        return response()->json(['success' => true]);
    }

    public function checkout(Request $request)
    {
        $cart = session('cart', []);

        // Jika JS mengirim cart_data, sync session dengan state DOM
        if ($request->filled('cart_data')) {
            $cartData = json_decode($request->input('cart_data'), true);
            $cart = [];
            foreach ($cartData as $entry) {
                $menu = \App\Models\Menu::find($entry['id']);
                if (!$menu) continue;
                for ($i = 0; $i < $entry['qty']; $i++) {
                    $cart[] = [
                        'id'    => $menu->idmenu,
                        'nama'  => $menu->nama_menu,
                        'harga' => $menu->harga,
                    ];
                }
            }
            session()->put('cart', $cart);
        }

        if (empty($cart)) {
            return redirect('/')->with('error', 'Keranjang kosong');
        }

        if ($request->filled('nama_customer')) {
            session(['nama_customer' => $request->input('nama_customer')]);
        }
        if ($request->filled('nomor_meja')) {
            session(['nomor_meja' => $request->input('nomor_meja')]);
        }

        $total = 0;
        foreach ($cart as $item) {
            $total += $item['harga'];
        }

        \Midtrans\Config::$serverKey    = env('MIDTRANS_SERVER_KEY');
        \Midtrans\Config::$isProduction = false;
        \Midtrans\Config::$isSanitized  = true;
        \Midtrans\Config::$is3ds        = true;

        $params = [
            'transaction_details' => [
                'order_id'     => uniqid(),
                'gross_amount' => $total,
            ],
        ];

        $snapToken = \Midtrans\Snap::getSnapToken($params);

        $idpesanan = DB::table('pesanan')->insertGetId([
            'nama'         => session('nama_customer', 'Guest'),
            'total'        => $total,
            'metode_bayar' => 1,
            'status_bayar' => 0,
            'snap_token'   => $snapToken,
        ]);

        $grouped = [];
        foreach ($cart as $item) {
            $key = $item['id'];
            if (isset($grouped[$key])) {
                $grouped[$key]['jumlah']++;
                $grouped[$key]['subtotal'] += $item['harga'];
            } else {
                $grouped[$key] = [
                    'idmenu'    => $item['id'],
                    'idpesanan' => $idpesanan,
                    'jumlah'    => 1,
                    'harga'     => $item['harga'],
                    'subtotal'  => $item['harga'],
                ];
            }
        }

        foreach ($grouped as $detail) {
            DB::table('detail_pesanan')->insert($detail);
        }

        session()->forget('cart');

        return view('customer.payment', [
            'snapToken' => $snapToken,
            'idpesanan' => $idpesanan,
        ]);
    }

    public function updateStatus(Request $request)
    {
        DB::table('pesanan')
            ->where('idpesanan', $request->id)
            ->update(['status_bayar' => 1]);

        return response()->json(['success' => true]);
    }

    public function bayarSukses($id)
    {
    return view('customer.bayar_sukses', [
        'idpesanan' => $id
    ]);
    }

    // ================= VENDOR =================

    public function formMenu()
{
    if (!session('vendor')) {
        return redirect('/vendor/login');
    }

    $vendor = DB::table('vendor')
        ->where('idvendor', session('vendor')['idvendor'])
        ->first();

    return view('vendor.menu', compact('vendor'));
}

    public function storeMenu(Request $request)
    {
        if (!session('vendor')) {
            return redirect('/vendor/login');
        }

        DB::table('menu')->insert([
            'nama_menu'   => $request->nama_menu,
            'harga'       => $request->harga,
            'idvendor'    => $request->idvendor,
            'path_gambar' => null,
        ]);

        return redirect('/vendor/menu')->with('success', 'Menu berhasil ditambahkan!');
    }

    public function pesananLunas()
{
    if (!session('vendor')) {
        return redirect('/vendor/login');
    }

    $pesanan = DB::table('pesanan')
    ->join('detail_pesanan', 'pesanan.idpesanan', '=', 'detail_pesanan.idpesanan')
    ->join('menu', 'menu.idmenu', '=', 'detail_pesanan.idmenu')
    ->where('menu.idvendor', session('vendor')['idvendor']) //filter vendor login
    ->where('pesanan.status_bayar', 'lunas')
    ->select(
        'pesanan.idpesanan',
        'pesanan.nama',
        'menu.nama_menu',
        'detail_pesanan.jumlah',
        'detail_pesanan.subtotal'
    )
    ->paginate(5);

    return view('vendor.pesanan', compact('pesanan'));
}

public function scanPesanan()
{
    if (!session('vendor')) {
        return redirect('/vendor/login');
    }

    return view('vendor.scan');
}

public function scanResult(Request $request)
{
    if (!session('vendor')) {
        return response()->json([
            'success' => false,
            'message' => 'Vendor belum login.'
        ]);
    }

    $qrText = $request->qr_text;

    // QR kamu isinya JSON, contoh: {"idpesanan":"36"}
    $decoded = json_decode($qrText, true);

    if (!$decoded || !isset($decoded['idpesanan'])) {
        return response()->json([
            'success' => false,
            'message' => 'Format QR tidak valid.'
        ]);
    }

    $idpesanan = $decoded['idpesanan'];

    $pesanan = DB::table('pesanan')
        ->join('detail_pesanan', 'pesanan.idpesanan', '=', 'detail_pesanan.idpesanan')
        ->join('menu', 'menu.idmenu', '=', 'detail_pesanan.idmenu')
        ->where('pesanan.idpesanan', $idpesanan)
        ->where('menu.idvendor', session('vendor')['idvendor'])
        ->select(
            'pesanan.idpesanan',
            'pesanan.nama',
            'pesanan.status_bayar',
            'menu.nama_menu',
            'detail_pesanan.jumlah',
            'detail_pesanan.subtotal'
        )
        ->get();

    if ($pesanan->isEmpty()) {
        return response()->json([
            'success' => false,
            'message' => 'Pesanan tidak ditemukan untuk vendor ini.'
        ]);
    }

    return response()->json([
        'success' => true,
        'idpesanan' => $idpesanan,
        'nama' => $pesanan[0]->nama,
        'status_bayar' => $pesanan[0]->status_bayar == 1 ? 'Lunas' : 'Belum Lunas',
        'items' => $pesanan
    ]);
}

    // ================= AUTH =================

    public function loginForm()
    {
        return view('vendor.login');
    }

    public function login(Request $request)
    {
        $user = DB::table('users')
            ->where('username', $request->username)
            ->where('password', md5($request->password))
            ->where('role', 'vendor')
            ->first();

        if ($user) {
            session(['vendor' => $user]);
            return redirect('/vendor/menu');
        }

        return back()->with('error', 'Login gagal!');
    }

    public function logout()
    {
        session()->forget('vendor');
        return redirect('/vendor/login');
    }
}