<?php

namespace App\Http\Controllers;

use App\Models\Kerjasama;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class KerjasamaController extends Controller
{
    // public function __construct()
    // {
    //     $this->middleware('auth')->except(['index']);
    // }

    // ==============================
    // INDEX
    // ==============================
    public function index(Request $request)
    {
        $query = Kerjasama::query();

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('lembaga_mitra', 'like', "%{$search}%")
                  ->orWhere('judul_kegiatan', 'like', "%{$search}%");
            });
        }

        // Filter tingkat
        if ($request->filled('tingkat')) {
            if ($request->tingkat == 'internasional') {
                $query->where('tingkat_internasional', 1);
            } elseif ($request->tingkat == 'nasional') {
                $query->where('tingkat_nasional', 1);
            } elseif ($request->tingkat == 'lokal') {
                $query->where('tingkat_lokal', 1);
            }
        }

        $kerjasama = $query->latest()->paginate(10);

        return view('kerjasama.index', compact('kerjasama'));
    }

    // ==============================
    // CREATE
    // ==============================
    public function create()
    {
        return view('kerjasama.create');
    }

    // ==============================
    // STORE
    // ==============================
    public function store(Request $request)
    {
        $validated = $request->validate([
            'lembaga_mitra' => 'required|string|max:150',
            'judul_kegiatan' => 'required|string',
            'manfaat' => 'nullable|string',
            'waktu_durasi' => 'nullable|string|max:100',
            'bukti_kerjasama' => 'nullable|file|mimes:pdf,doc,docx|max:5120'
        ]);

        // Checkbox
        $validated['tingkat_internasional'] = $request->has('tingkat_internasional');
        $validated['tingkat_nasional'] = $request->has('tingkat_nasional');
        $validated['tingkat_lokal'] = $request->has('tingkat_lokal');

        // Upload file
        if ($request->hasFile('bukti_kerjasama')) {
            $file = $request->file('bukti_kerjasama');
            $filename = time() . '_' . $file->getClientOriginalName();
            $validated['bukti_kerjasama'] = $file->storeAs('uploads/mou', $filename, 'public');
        }

        Kerjasama::create($validated);

        return redirect()->route('kerjasama.index')
            ->with('success', 'Data berhasil ditambahkan!');
    }

    // ==============================
    // EDIT
    // ==============================
    public function edit($id)
    {
        $kerjasama = Kerjasama::findOrFail($id);
        return view('kerjasama.edit', compact('kerjasama'));
    }

    // ==============================
    // UPDATE
    // ==============================
    public function update(Request $request, $id)
    {
        $kerjasama = Kerjasama::findOrFail($id);

        $validated = $request->validate([
            'lembaga_mitra' => 'required|string|max:150',
            'judul_kegiatan' => 'required|string',
            'manfaat' => 'nullable|string',
            'waktu_durasi' => 'nullable|string|max:100',
            'bukti_kerjasama' => 'nullable|file|mimes:pdf,doc,docx|max:5120'
        ]);

        // Checkbox
        $validated['tingkat_internasional'] = $request->has('tingkat_internasional');
        $validated['tingkat_nasional'] = $request->has('tingkat_nasional');
        $validated['tingkat_lokal'] = $request->has('tingkat_lokal');

        // Upload file baru
        if ($request->hasFile('bukti_kerjasama')) {

            // Hapus file lama
            if ($kerjasama->bukti_kerjasama && Storage::disk('public')->exists($kerjasama->bukti_kerjasama)) {
                Storage::disk('public')->delete($kerjasama->bukti_kerjasama);
            }

            $file = $request->file('bukti_kerjasama');
            $filename = time() . '_' . $file->getClientOriginalName();
            $validated['bukti_kerjasama'] = $file->storeAs('uploads/mou', $filename, 'public');
        }

        $kerjasama->update($validated);

        return redirect()->route('kerjasama.index')
            ->with('success', 'Data berhasil diperbarui!');
    }

    // ==============================
    // DELETE
    // ==============================
    public function destroy($id)
    {
        $kerjasama = Kerjasama::findOrFail($id);

        if ($kerjasama->bukti_kerjasama && Storage::disk('public')->exists($kerjasama->bukti_kerjasama)) {
            Storage::disk('public')->delete($kerjasama->bukti_kerjasama);
        }

        $kerjasama->delete();

        return redirect()->route('kerjasama.index')
            ->with('success', 'Data berhasil dihapus!');
    }

    // ==============================
    // EXPORT WORD
    // ==============================
    public function exportWord()
    {
        $kerjasama = Kerjasama::all();

        $phpWord = new PhpWord();
        $section = $phpWord->addSection();

        $section->addText('DAFTAR KERJASAMA', ['bold' => true, 'size' => 16], ['alignment' => 'center']);
        $section->addTextBreak(1);

        $table = $section->addTable(['borderSize' => 6]);

        // Header
        $headers = ['No', 'Lembaga Mitra', 'Tingkat', 'Judul', 'Manfaat', 'Durasi'];
        $table->addRow();
        foreach ($headers as $header) {
            $table->addCell(2000)->addText($header, ['bold' => true]);
        }

        $no = 1;
        foreach ($kerjasama as $item) {

            $tingkat = $item->tingkat_internasional ? 'Internasional' :
                       ($item->tingkat_nasional ? 'Nasional' :
                       ($item->tingkat_lokal ? 'Lokal' : '-'));

            $table->addRow();
            $table->addCell()->addText($no++);
            $table->addCell()->addText($item->lembaga_mitra);
            $table->addCell()->addText($tingkat);
            $table->addCell()->addText($item->judul_kegiatan);
            $table->addCell()->addText($item->manfaat ?? '-');
            $table->addCell()->addText($item->waktu_durasi ?? '-');
        }

        $filename = 'Daftar_Kerjasama_' . date('Y-m-d') . '.docx';
        $path = storage_path('app/public/' . $filename);

        IOFactory::createWriter($phpWord, 'Word2007')->save($path);

        return response()->download($path)->deleteFileAfterSend(true);
    }

    // ==============================
    // EXPORT EXCEL
    // ==============================
    public function exportExcel()
    {
        $kerjasama = Kerjasama::all();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $headers = ['No', 'Lembaga Mitra', 'Internasional', 'Nasional', 'Lokal', 'Judul', 'Manfaat', 'Durasi'];

        $col = 'A';
        foreach ($headers as $header) {
            $sheet->setCellValue($col . '1', $header);
            $col++;
        }

        $sheet->getStyle('A1:H1')->getFont()->setBold(true);

        $row = 2;
        $no = 1;

        foreach ($kerjasama as $item) {
            $sheet->setCellValue('A'.$row, $no++);
            $sheet->setCellValue('B'.$row, $item->lembaga_mitra);
            $sheet->setCellValue('C'.$row, $item->tingkat_internasional ? 'Ya' : 'Tidak');
            $sheet->setCellValue('D'.$row, $item->tingkat_nasional ? 'Ya' : 'Tidak');
            $sheet->setCellValue('E'.$row, $item->tingkat_lokal ? 'Ya' : 'Tidak');
            $sheet->setCellValue('F'.$row, $item->judul_kegiatan);
            $sheet->setCellValue('G'.$row, $item->manfaat ?? '-');
            $sheet->setCellValue('H'.$row, $item->waktu_durasi ?? '-');
            $row++;
        }

        $filename = 'Daftar_Kerjasama_' . date('Y-m-d') . '.xlsx';
        $path = storage_path('app/public/' . $filename);

        $writer = new Xlsx($spreadsheet);
        $writer->save($path);

        return response()->download($path)->deleteFileAfterSend(true);
    }

    // ==============================
    // DOWNLOAD FILE
    // ==============================
    public function downloadFile($id)
    {
        $kerjasama = Kerjasama::findOrFail($id);

        if (!$kerjasama->bukti_kerjasama ||
            !Storage::disk('public')->exists($kerjasama->bukti_kerjasama)) {
            return back()->with('error', 'File tidak ditemukan!');
        }

        return Storage::disk('public')->download($kerjasama->bukti_kerjasama);
    }
}