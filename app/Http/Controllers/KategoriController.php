<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class KategoriController extends Controller
{
    public function index()
    {
        $breadcrumb = (object)[
            'title' => 'Kategori',
            'list' => ['Home', 'Kategori']
        ];

        $page = (object)[
            'title' => 'Data Kategori'
        ];

        $activeMenu = 'kategoris';

        return view('kategoris.index', compact('breadcrumb', 'page', 'activeMenu'));
    }

    public function list(Request $request)
    {
        $data = Kategori::all();

        return DataTables::of($data)
            ->addIndexColumn()
            ->editColumn('created_at', function ($row) {
                return Carbon::parse($row->created_at)
                    ->locale('id')
                    ->translatedFormat('j F Y');
            })
            ->addColumn('aksi', function ($row) {
                $btn = '<button onclick="modalAction(\'' . url('/kategoris/' . $row->id . '/edit') . '\')" class="btn btn-outline-primary btn-sm">Edit</button> ';
                $btn .= '<button onclick="modalAction(\'' . url('/kategoris/' . $row->id . '/confirm') . '\')" class="btn btn-outline-danger btn-sm">Hapus</button> ';
                return $btn;
            })
            ->rawColumns(['aksi'])
            ->toJson();
    }

    public function create()
    {
        return view('kategoris.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kategori_nama' => 'required|string|max:255',
            'kategori_deskripsi' => 'nullable|string'
        ]);

        Kategori::create($request->all());

        return response()->json(['message' => 'Data berhasil disimpan.']);
    }

    public function edit(string $id)
    {
        $kategori = Kategori::find($id);

        if (!$kategori) {
            abort(404, 'Data tidak ditemukan.');
        }

        return view('kategoris.edit', ['kategori' => $kategori]);
    }

    public function update(Request $request, $id)
    {
        if ($request->ajax() || $request->wantsJson()) {
            $rules = [
                'kategori_nama' => 'required|string|max:255',
                'kategori_deskripsi' => 'nullable|string'
            ];

            $validator = Validator::make($request->all(), $rules);

            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => 'Validasi gagal.',
                    'msgField' => $validator->errors()
                ]);
            }

            $kategori = Kategori::find($id);

            if ($kategori) {
                $kategori->update($request->only([
                    'kategori_nama',
                    'kategori_deskripsi'
                ]));

                return response()->json([
                    'status' => true,
                    'message' => 'Data Kategori berhasil diupdate.'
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
        // Cek apakah request berasal dari AJAX
        if ($request->ajax() || $request->wantsJson()) {
            try {
                // Cari data berdasarkan primary key 'id_pendidikan'
                $kategori = Kategori::find($id);

                if ($kategori) {
                    // Hapus data
                    $kategori->delete();

                    return response()->json([
                        'status' => true,
                        'message' => 'Data Kategori berhasil dihapus.'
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

        // Jika bukan AJAX, redirect ke halaman daftar riwayat pendidikan
        return redirect()->route('kategoris.index');
    }

    public function confirm(string $id)
    {
        $kategori = Kategori::find($id);

        return view('kategoris.confirm', ['kategori' => $kategori]);
    }
}
