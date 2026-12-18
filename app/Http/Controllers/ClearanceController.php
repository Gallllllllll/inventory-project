<?php

namespace App\Http\Controllers;

use App\Models\ClearanceRequest;
use App\Services\ClearanceService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ClearanceController extends Controller
{
    // landing: pilih layanan
    public function index()
    {
        return view('clearances.index');
    }

    // form pengajuan (sebelumnya di /surat-bebas-lab)
    public function create()
    {
        return view('clearances.create');
    }

    // form input kode permohonan
    public function trackForm()
    {
        return view('clearances.track');
    }

    public function trackSubmit(Request $request)
    {
        $data = $request->validate([
            'request_code' => ['required', 'string', 'max:20'],
        ], ['request_code.required' => 'Kode permohonan wajib diisi.']);

        $code = strtoupper(trim($data['request_code']));

        $clearance = ClearanceRequest::where('request_code', $code)->first();

        if (! $clearance) {
            return back()->withInput()->with('error', 'Kode permohonan tidak ditemukan. Periksa kembali kode Anda.');
        }

        return redirect()->route('clearances.status', $clearance);
    }

    // form input kode verifikasi surat
    public function verifyForm()
    {
        return view('clearances.verify-form');
    }

    public function verifySubmit(Request $request)
    {
        $data = $request->validate([
            'verification_code' => ['required', 'string', 'max:30'],
        ], ['verification_code.required' => 'Kode verifikasi wajib diisi.']);

        return redirect()->route('clearances.verify', strtoupper(trim($data['verification_code'])));
    }

    public function store(Request $request, ClearanceService $service)
    {
        $data = $request->validate([
            'nim'           => ['required', 'string', 'max:30'],
            'student_name'  => ['required', 'string', 'max:255'],
            'study_program' => ['required', 'string', 'max:255'],
            'phone'         => ['required', 'regex:/^(\+62|62|0)[0-9]{8,13}$/'],
            'email'         => ['required', 'email', 'max:255'],
        ], [
            'nim.required'           => 'NIM wajib diisi.',
            'student_name.required'  => 'Nama wajib diisi.',
            'study_program.required' => 'Program studi wajib diisi.',
            'phone.required'         => 'No. HP wajib diisi.',
            'phone.regex'            => 'Format No. HP tidak valid. Contoh: 081234567890.',
            'email.required'         => 'Email wajib diisi.',
            'email.email'            => 'Format email tidak valid.',
        ]);

        $data['nim'] = strtoupper(trim($data['nim']));

        // pesan umum saja, tanpa membuka data transaksi milik NIM tersebut
        if (ClearanceRequest::where('nim', $data['nim'])->where('status', 'pending')->exists()) {
            return back()->withInput()->with('error',
                'Sudah ada permohonan yang sedang diproses untuk NIM ini. '
                . 'Gunakan kode permohonan Anda atau hubungi petugas laboratorium.');
        }

        if (! $service->check($data['nim'])['eligible']) {
            return back()->withInput()->with('error',
                'Permohonan belum dapat diproses karena masih ada kewajiban peminjaman yang belum selesai. '
                . 'Silakan hubungi petugas laboratorium.');
        }

        $clearance = ClearanceRequest::create($data + [
            'request_code' => $this->generateCode(),
            'status'       => 'pending',
        ]);

        return redirect()->route('clearances.status', $clearance)
            ->with('success', 'Permohonan terkirim. Simpan kode permohonan Anda.');
    }

    public function status(ClearanceRequest $clearanceRequest)
    {
        return view('clearances.status', ['clearance' => $clearanceRequest]);
    }

    public function download(ClearanceRequest $clearanceRequest)
    {
        abort_unless($clearanceRequest->status === 'issued', 404);

        $pdf = Pdf::loadView('clearances.letter', [
            'c'         => $clearanceRequest,
            'verifyUrl' => route('clearances.verify', $clearanceRequest->verification_code),
        ])->setPaper('a4');

        return $pdf->stream("Surat-Bebas-Lab-{$clearanceRequest->nim}.pdf");
    }

    public function verify(string $code)
    {
        $clearance = ClearanceRequest::where('verification_code', $code)
            ->where('status', 'issued')
            ->first();

        return view('clearances.verify', compact('clearance'));
    }

    private function generateCode(): string
    {
        do {
            $code = strtoupper(Str::random(10));
        } while (ClearanceRequest::where('request_code', $code)->exists());

        return $code;
    }
}