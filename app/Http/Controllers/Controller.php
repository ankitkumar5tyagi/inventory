<?php

namespace App\Http\Controllers;

use App\Services\RecordDeletionService;
use Illuminate\Database\Eloquent\Model;

abstract class Controller
{
    protected function deleteUnlessReferenced(Model $record): bool
    {
        return app(RecordDeletionService::class)->delete($record);
    }
}
