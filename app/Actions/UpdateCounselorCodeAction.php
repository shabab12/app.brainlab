<?php

namespace App\Actions;

use App\Models\Code;
use App\Models\User;

class UpdateCounselorCodeAction
{


    public function __invoke(User $user)
    {
        $codes = Code::where('counselor_email' , $user->email)->get();
        foreach ($codes as $code) {
            $code->update([
                'counselor_id' => $user->id
            ]);
        }
    }
}
