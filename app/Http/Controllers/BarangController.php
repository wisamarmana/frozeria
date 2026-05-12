<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class BarangController extends Controller
{
    public function index()
    {
        $breadcrumb = (object)[
            'title' => 'Barang',
            'list' => ['Home', 'Barang']
        ];

        $page = (object)[
            'title' => 'Data Barang'
        ];

        $activeMenu = 'barangs';

        // STATISTIK DASHBOARD
        $totalBarangs = Barang::count();
        $kategoris = Kategori::all();
        $totalKategoris = Kategori::count();
        $lowStock = Barang::where('barang_stok', '<', 20)
            ->where('barang_stok', '>', 0)
            ->count();

        $outOfStock = Barang::where('barang_stok', 0)->count();

        return view('barangs.index', compact('breadcrumb', 'page', 'activeMenu', 'totalBarangs', 'totalKategoris', 'lowStock', 'outOfStock', 'kategoris'));
    }

    public function list(Request $request)
    {
        $data = Barang::with('kategori')
            ->select(
                'id',
                'barang_nama',
                'barang_satuan',
                'barang_harga_jual',
                'barang_stok',
                'barang_stok_minimum',
                'kategori_id'
            );

        if ($request->kategori_id != '') {
            $data->where('kategori_id', $request->kategori_id);
        }

        // stok menipis
        if ($request->stock_filter == 'low') {
            $data->where('barang_stok', '<', 20)
                ->where('barang_stok', '>', 0);
        }

        // stok habis
        if ($request->stock_filter == 'out') {
            $data->where('barang_stok', 0);
        }

        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('kategori', function ($row) {
                return $row->kategori->kategori_nama ?? '-';
            })
            ->editColumn('barang_harga_jual', function ($row) {
                return 'Rp ' . number_format($row->barang_harga_jual, 0, ',', '.');
            })
            ->addColumn('aksi', function ($row) {
                $btn = '<button onclick="modalAction(\'' . url('/barangs/' . $row->id . '/show') . '\')" class="btn btn-outline-dark btn-sm">Detail</button> ';
                $btn .= '<button onclick="modalAction(\'' . url('/barangs/' . $row->id . '/edit') . '\')" class="btn btn-outline-primary btn-sm">Edit</button> ';
                $btn .= '<button onclick="modalAction(\'' . url('/barangs/' . $row->id . '/confirm') . '\')" class="btn btn-outline-danger btn-sm">Hapus</button> ';
                return $btn;
            })
            ->rawColumns(['aksi'])
            ->toJson();
    }

    public function create()
    {
        $kategoris = Kategori::all();
        return view('barangs.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'barang_nama' => 'required|string|max:255',
            'barang_satuan' => 'required|string|max:50',
            'barang_harga_beli' => 'nullable|numeric|min:0',
            'barang_harga_jual' => 'nullable|numeric|min:0',
            'barang_stok' => 'required|integer|min:0',
            'barang_stok_minimum' => 'nullable|integer|min:0',
            'barang_lokasi_simpan' => 'nullable|string|max:255',
            'barang_berat_atau_ukuran' => 'nullable|string|max:50',
            'barang_deskripsi' => 'nullable|string',
            'barang_gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'kategori_id' => 'required|exists:kategoris,id'
        ]);

        $data = $request->except('barang_gambar');

        $data['barang_harga_beli'] =
            $request->barang_harga_beli ?: 0;

        $data['barang_harga_jual'] =
            $request->barang_harga_jual ?: 0;

        $data['barang_stok_minimum'] =
            $request->barang_stok_minimum ?: 0;

        // upload gambar
        if ($request->hasFile('barang_gambar')) {

            $path = $request->file('barang_gambar')
                ->store('barangs', 'public');

            $data['barang_gambar'] = $path;
        }

        Barang::create($data);

        return response()->json([
            'message' => 'Data berhasil disimpan.'
        ]);
    }

    public function show(String $id)
    {
        $barang = Barang::with('kategori')->find($id);
        return view('barangs.show', ['barang' => $barang]);
    }

    public function edit(string $id)
    {
        $barang = Barang::find($id);
        $kategoris = Kategori::all();

        if (!$barang) {
            abort(404, 'Data tidak ditemukan.');
        }

        return view('barangs.edit', [
            'barang' => $barang,
            'kategoris' => $kategoris
        ]);
    }


    public function update(Request $request, $id)
    {
        if ($request->ajax() || $request->wantsJson()) {
            $rules = [];

            $validator = Validator::make($request->all(), $rules);

            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => 'Validasi gagal.',
                    'msgField' => $validator->errors()
                ]);
            }

            $barang = Barang::find($id);

            if ($barang) {
                $barang->update($request->only([
                    'barang_nama',
                    'barang_satuan',
                    'barang_harga_beli',
                    'barang_harga_jual',
                    'barang_stok',
                    'barang_stok_minimum',
                    'barang_lokasi_simpan',
                    'barang_berat_atau_ukuran',
                    'barang_deskripsi',
                    'kategori_id'
                ]));

                if ($request->hasFile('barang_gambar')) {
                    // hapus gambar lama
                    if (
                        $barang->barang_gambar &&
                        Storage::disk('public')->exists($barang->barang_gambar)
                    ) {
                        Storage::disk('public')->delete($barang->barang_gambar);
                    }
                    // upload gambar baru
                    $path = $request->file('barang_gambar')
                        ->store('barangs', 'public');

                    $barang->update([
                        'barang_gambar' => $path
                    ]);
                }

                return response()->json([
                    'status' => true,
                    'message' => 'Data Barang berhasil diupdate.'
                ]);
            } else {
                return response()->json([
                    'status' => false,
                    'message' => 'Data tidak ditemukan.'
                ]);
            }
        }

        return redirect('/');
    }


    public function delete(Request $request, $id)
    {
        if ($request->ajax() || $request->wantsJson()) {
            try {
                $barang = Barang::find($id);
                if ($barang) {

                    // hapus gambar dari storage
                    if (
                        $barang->barang_gambar &&
                        Storage::disk('public')->exists($barang->barang_gambar)
                    ) {

                        Storage::disk('public')
                            ->delete($barang->barang_gambar);
                    }

                    // hapus data barang
                    $barang->delete();

                    return response()->json([
                        'status' => true,
                        'message' => 'Data Barang berhasil dihapus.'
                    ]);
                } else {

                    return response()->json([
                        'status' => false,
                        'message' => 'Data tidak ditemukan.'
                    ]);
                }
            } catch (QueryException $e) {

                return response()->json([
                    'status' => false,
                    'message' => 'Data tidak dapat dihapus karena masih terkait dengan data lain.'
                ]);
            } catch (\Exception $e) {

                return response()->json([
                    'status' => false,
                    'message' => 'Terjadi kesalahan: ' . $e->getMessage()
                ]);
            }
        }

        return redirect()->route('barangs.index');
    }

    public function confirm(string $id)
    {
        $barang = Barang::find($id);

        return view('barangs.confirm', ['barang' => $barang]);
    }
}
