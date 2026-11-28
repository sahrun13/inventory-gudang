<?php

namespace App\Http\Controllers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;

abstract class Controller
{
    /**
     * Hapus model jika belum memiliki relasi transaksi dan tangani pelanggaran ON DELETE RESTRICT.
     */
    protected function deleteWithTransactionGuard(
        Model $model,
        bool $hasTransactions,
        string $redirectRoute,
        string $usedMessage,
        string $successMessage,
    ): RedirectResponse {
        if ($hasTransactions) {
            return redirect()->route($redirectRoute)->with('error', $usedMessage);
        }

        try {
            $model->delete();
        } catch (QueryException $exception) {
            $sqlState = $exception->errorInfo[0] ?? $exception->getCode();

            if ((string) $sqlState === '23000') {
                return redirect()->route($redirectRoute)->with('error', $usedMessage);
            }

            throw $exception;
        }

        return redirect()->route($redirectRoute)->with('success', $successMessage);
    }
}
