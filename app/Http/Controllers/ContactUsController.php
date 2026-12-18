<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactUsRequest;
use App\Models\ContactUs;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ContactUsController extends Controller
{
    public function index(): \Inertia\Response
    {
        return Inertia::render('ContactUs');
    }

    public function store(ContactUsRequest $request)
    {
        $data = $request->validated();

        ContactUs::create($data);

        return redirect()->route('dashboard');
    }
}
