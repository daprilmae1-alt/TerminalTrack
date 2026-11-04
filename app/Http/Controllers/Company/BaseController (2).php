<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Models\Company;
use Illuminate\Database\Eloquent\Model;

/** Every company controller works only on the logged-in company's own data. */
abstract class BaseController extends Controller
{
    protected function company(): Company
    {
        return request()->user()->company;
    }

    /** 404 if the record belongs to another company. */
    protected function own(Model $model): Model
    {
        abort_unless($model->company_id === $this->company()->id, 404);

        return $model;
    }
}
