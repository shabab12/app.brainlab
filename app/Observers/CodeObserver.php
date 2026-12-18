<?php

namespace App\Observers;

use App\Models\Code;
use Illuminate\Support\Facades\Auth;

class CodeObserver
{
    public function created(Code $code)
    {
        if (Auth::user()->role == 'counselor') {
            $code->counselor_id = Auth::user()->id;
            $code->save();
        }
    }
}
