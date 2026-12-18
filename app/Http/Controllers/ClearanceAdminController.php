<?php

namespace App\Http\Controllers;

use App\Models\ClearanceRequest;
use App\Services\ClearanceService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ClearanceAdminController extends Controller
{
    public function index(Request $request)
    {
        $clearances = ClearanceRequest::query()
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('q'), function ($q) use ($request) {
                $k = $request->q;
                $q->where(fn ($w) => $w->where('nim', 'like', "%{$k}%")
                    ->orWhere('student_name', 'like', "%{$k}%")
                    ->orWhere('request_code', 'like', "%{$k}%")
                    ->orWhere('letter_number', 'like', "%{$k}%"));
            })
            ->orderByRaw("CASE WHEN status = 'pending' THEN 0 ELSE 1 END")
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('clearances.admin.index', compact('clearances'));
    }

    public function show(ClearanceRequest $clearanceRequest, ClearanceService $service)
    {
        $check = $service->check($clearanceRequest->nim);

        return view('clearances.admin.show', [
            'clearance' => $clearanceRequest,
            'check'     => $check,
        ]);
    }

    public function issue(ClearanceRequest $clearanceRequest, ClearanceService $service)
    {
        try {
            DB::transaction(function () use ($clearanceRequest, $service) {
                $req = ClearanceRequest::whereKey($clearanceRequest->id)->lockForUpdate()->firstOrFail();

                if ($req->status !== 'pending') {
                    throw new \DomainException('Permohonan ini sudah diproses sebelumnya.');
                }

                // cek ulang saat diterbitkan, kondisi bisa berubah sejak permohonan dikirim
                if (! $service->check($req->nim)['eligible']) {
                    throw new \DomainException('Mahasiswa ini masih memiliki kewajiban peminjaman. Surat tidak dapat diterbitkan.');
                }

                $year = now()->year;
                $sequence = (int) ClearanceRequest::whereYear('issued_at', $year)->max('sequence') + 1;
                $roman = ['', 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'][now()->month];

                $req->update([
                    'status'            => 'issued',
                    'sequence'          => $sequence,
                    'letter_number'     => sprintf('%03d/%s/%s/%d', $sequence, config('lab.letter_code'), $roman, $year),
                    'verification_code' => strtoupper(Str::random(12)),
                    'issued_at'         => now(),
                    'issued_by'         => auth()->id(),
                    'signer_name'       => config('lab.signer_name'),
                    'signer_nip'        => config('lab.signer_nip'),
                ]);
            });
        } catch (\DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('admin.clearances.show', $clearanceRequest)
            ->with('success', 'Surat berhasil diterbitkan.');
    }

    public function reject(Request $request, ClearanceRequest $clearanceRequest)
    {
        $data = $request->validate([
            'rejection_reason' => ['required', 'string', 'max:1000'],
        ], ['rejection_reason.required' => 'Alasan penolakan wajib diisi.']);

        if ($clearanceRequest->status !== 'pending') {
            return back()->with('error', 'Permohonan ini sudah diproses sebelumnya.');
        }

        $clearanceRequest->update(['status' => 'rejected'] + $data);

        return redirect()->route('admin.clearances.show', $clearanceRequest)
            ->with('success', 'Permohonan ditolak.');
    }
}