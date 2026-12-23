<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\QueryException;

class RecordDeletionService
{
    public function delete(Model $record): bool
    {
        try {
            return (bool) $record->delete();
        } catch (QueryException $exception) {
            if ($this->isForeignKeyViolation($exception)) {
                return false;
            }

            throw $exception;
        }
    }

    private function isForeignKeyViolation(QueryException $exception): bool
    {
        $sqlState = (string) ($exception->errorInfo[0] ?? '');
        $driverCode = (int) ($exception->errorInfo[1] ?? 0);
        $message = strtolower($exception->getMessage());

        return $sqlState === '23503'
            || ($sqlState === '23000' && (
                $driverCode === 1451
                || $driverCode === 547
                || str_contains($message, 'foreign key constraint failed')
                || str_contains($message, 'a foreign key constraint fails')
                || str_contains($message, 'reference constraint')
            ));
    }
}
