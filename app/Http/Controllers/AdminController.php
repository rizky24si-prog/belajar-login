<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data ['dokumen'] = 10;
        $data ['riwayat'] = 10;

        return view('main', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return redirect('/')->with('success', 'Data berhasil ditambah!');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request)
    {
        $dokumen = [
            ['dokumen' => 'Peraturan Desa', 'kategori_dokumen' => 'Peraturan', 'dokumen_hukum' => 'UU Desa No.6 Tahun 2014', 'perubahan' => '2022-01-10'],
            ['dokumen' => 'Peraturan Bupati', 'kategori_dokumen' => 'Peraturan', 'dokumen_hukum' => 'UU Pemda No.23 Tahun 2014', 'perubahan' => '2022-02-15'],
            ['dokumen' => 'Keputusan Kepala Desa', 'kategori_dokumen' => 'Keputusan', 'dokumen_hukum' => 'PP No.43 Tahun 2014', 'perubahan' => '2022-03-20'],
            ['dokumen' => 'Surat Edaran Desa', 'kategori_dokumen' => 'Surat Edaran', 'dokumen_hukum' => 'Permendagri No.111 Tahun 2014', 'perubahan' => '2022-04-01'],
            ['dokumen' => 'Peraturan Daerah', 'kategori_dokumen' => 'Peraturan', 'dokumen_hukum' => 'UU No.12 Tahun 2011', 'perubahan' => '2022-05-12'],
            ['dokumen' => 'Peraturan Menteri', 'kategori_dokumen' => 'Peraturan', 'dokumen_hukum' => 'Permen No.1 Tahun 2020', 'perubahan' => '2022-06-18'],
            ['dokumen' => 'Instruksi Kepala Desa', 'kategori_dokumen' => 'Instruksi', 'dokumen_hukum' => 'Peraturan Desa No.5 Tahun 2018', 'perubahan' => '2022-07-05'],
            ['dokumen' => 'Rencana Pembangunan Desa', 'kategori_dokumen' => 'Perencanaan', 'dokumen_hukum' => 'UU No.25 Tahun 2004', 'perubahan' => '2022-08-22'],
            ['dokumen' => 'APB Desa', 'kategori_dokumen' => 'Anggaran', 'dokumen_hukum' => 'UU No.17 Tahun 2003', 'perubahan' => date('Y-m-d')],
            ['dokumen' => 'Laporan Pertanggungjawaban', 'kategori_dokumen' => 'Laporan', 'dokumen_hukum' => 'Permendagri No.20 Tahun 2018', 'perubahan' => date('Y-m-d')],
        ];

        $riwayat = [
        ['riwayat_id'=>1, 'dokumen_id'=>101, 'tanggal'=>'2025-01-15', 'uraian_perubahan'=>'Revisi pasal mengenai jam kerja', 'versi'=>'v1.1'],
        ['riwayat_id'=>2, 'dokumen_id'=>101, 'tanggal'=>'2025-02-10', 'uraian_perubahan'=>'Penambahan ketentuan cuti tahunan', 'versi'=>'v1.2'],
        ['riwayat_id'=>3, 'dokumen_id'=>102, 'tanggal'=>'2025-03-01', 'uraian_perubahan'=>'Perubahan redaksi pasal perjanjian', 'versi'=>'v2.0'],
        ['riwayat_id'=>4, 'dokumen_id'=>103, 'tanggal'=>'2025-03-20', 'uraian_perubahan'=>'Penyesuaian aturan sesuai UU terbaru', 'versi'=>'v1.0'],
        ['riwayat_id'=>5, 'dokumen_id'=>104, 'tanggal'=>'2025-04-05', 'uraian_perubahan'=>'Pembaruan format dokumen', 'versi'=>'v1.3'],
        ['riwayat_id'=>6, 'dokumen_id'=>105, 'tanggal'=>'2025-04-12', 'uraian_perubahan'=>'Revisi tanda tangan digital', 'versi'=>'v2.1'],
        ['riwayat_id'=>7, 'dokumen_id'=>106, 'tanggal'=>'2025-05-01', 'uraian_perubahan'=>'Penyesuaian format header dokumen', 'versi'=>'v1.4'],
        ['riwayat_id'=>8, 'dokumen_id'=>107, 'tanggal'=>'2025-05-18', 'uraian_perubahan'=>'Penghapusan pasal ganda', 'versi'=>'v2.2'],
        ['riwayat_id'=>9, 'dokumen_id'=>108, 'tanggal'=>date('Y-m-d'), 'uraian_perubahan'=>'Penambahan pasal keamanan data', 'versi'=>'v1.5'],
        ['riwayat_id'=>10, 'dokumen_id'=>109, 'tanggal'=>date('Y-m-d'), 'uraian_perubahan'=>'Update metadata dokumen', 'versi'=>'v3.0'],
    ];

        $param = $request->segment(1);

        if ($param == 'dokumen') {
            $data['dokdes'] = $dokumen;
            return view('dokumen', $data);
        } else {
            $data['dokdes'] = $riwayat;
            return view('riwayat', $data);
        }
        
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update()
    {
        return redirect('/')->with('success', 'Data berhasil diedit!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy()
    {
        return redirect('/')->with('success', 'Data berhasil didelete!');
    }
}
