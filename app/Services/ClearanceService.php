<?php

namespace App\Services;

use App\Models\Loan;

class ClearanceService
{
    public function check(string $nim): array
    {
        $nim = trim($nim);

        $loans = Loan::where('nim', $nim)
            ->with('loanItems.inventory')
            ->latest()
            ->get();

        $issues = [];

        foreach ($loans as $loan) {
            if ($loan->status === 'pending') {
                $issues[] = "Pengajuan {$loan->transaction_code} masih menunggu keputusan.";
            }

            if ($loan->status === 'approved') {
                foreach ($loan->loanItems as $item) {
                    if ($item->outstanding > 0) {
                        $issues[] = "{$item->inventory->name} ({$item->outstanding} unit) pada "
                                  . "{$loan->transaction_code} belum dikembalikan.";
                    }
                }
            }
        }

        return [
            'eligible'    => empty($issues),
            'issues'      => $issues,
            'loans'       => $loans,
            'latest_loan' => $loans->first(),
            'student'     => $loans->first(), // sumber nama dan prodi
            'has_history' => $loans->isNotEmpty(),
        ];
    }
}