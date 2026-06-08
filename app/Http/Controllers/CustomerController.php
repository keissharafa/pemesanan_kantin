<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class CustomerController extends Controller
{
    public function dataCustomer()
{
    $customer = DB::table('customer')->get();

    return view('customer.data_customer', compact('customer'));
}

public function formCustomer1()
{
    return view('customer.tambah_customer1');
}

public function storeCustomer1(Request $request)
{
    $foto = $request->foto;

    if ($foto) {
        $foto = str_replace('data:image/jpeg;base64,', '', $foto);
        $foto = str_replace(' ', '+', $foto);
        $fotoBlob = base64_decode($foto);
    } else {
        $fotoBlob = null;
    }

    DB::table('customer')->insert([
        'nama'      => $request->nama,
        'alamat'    => $request->alamat,
        'provinsi'  => $this->ambilNamaWilayah($request->provinsi),
        'kota'      => $this->ambilNamaWilayah($request->kota),
        'kecamatan' => $this->ambilNamaWilayah($request->kecamatan),
        'kodepos'   => $request->kodepos,
        'foto_blob' => $fotoBlob,
        'foto_path' => null,
    ]);

    return redirect('/customer/data');
}

public function formCustomer2()
{
    return view('customer.tambah_customer2');
}

public function storeCustomer2(Request $request)
{
    $foto = $request->foto;
    $path = null;

    if ($foto) {
        $foto = str_replace('data:image/jpeg;base64,', '', $foto);
        $foto = str_replace(' ', '+', $foto);
        $fotoData = base64_decode($foto);

        $namaFile = 'customer_' . time() . '.jpg';

        $folderPath = public_path('uploads/customer');

        if (!file_exists($folderPath)) {
            mkdir($folderPath, 0777, true);
        }

        file_put_contents($folderPath . '/' . $namaFile, $fotoData);

        $path = 'uploads/customer/' . $namaFile;
    }

    DB::table('customer')->insert([
        'nama'      => $request->nama,
        'alamat'    => $request->alamat,
        'provinsi'  => $this->ambilNamaWilayah($request->provinsi),
        'kota'      => $this->ambilNamaWilayah($request->kota),
        'kecamatan' => $this->ambilNamaWilayah($request->kecamatan),
        'kelurahan' => $this->ambilNamaWilayah($request->kelurahan) ?? null,
        'kodepos'   => $request->kodepos,
        'foto_blob' => null,
        'foto_path' => $path,
    ]);

    return redirect('/customer/data');
}

public function getProvinsi()
{
    $response = Http::get('https://emsifa.github.io/api-wilayah-indonesia/api/provinces.json');
    return response()->json($response->json());
}

public function getKota($provinceId)
{
    $response = Http::get("https://emsifa.github.io/api-wilayah-indonesia/api/regencies/{$provinceId}.json");
    return response()->json($response->json());
}

public function getKecamatan($regencyId)
{
    $response = Http::get("https://emsifa.github.io/api-wilayah-indonesia/api/districts/{$regencyId}.json");
    return response()->json($response->json());
}

public function getKelurahan($districtId)
{
    $response = Http::get("https://emsifa.github.io/api-wilayah-indonesia/api/villages/{$districtId}.json");
    return response()->json($response->json());
}

/*supayan di database yang disimpan hanya nama wilayahnya saja, bukan id|nama, 
maka dibuat fungsi untuk mengambil nama wilayahnya saja*/

private function ambilNamaWilayah($value)
{
    if (!$value) {
        return null;
    }

    $parts = explode('|', $value);

    return $parts[1] ?? $value;
}
}
