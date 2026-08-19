<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        return view('pages.home');
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function services(): View
    {
        return view('pages.services');
    }

    public function portfolio(): View
    {
        return view('pages.portfolio');
    }

    public function training(): View
    {
        return view('pages.training');
    }

    public function blog(): View
    {
        return view('pages.blog');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function submitContact(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email'],
            'phone' => ['nullable', 'string', 'max:255'],
            'company' => ['nullable', 'string', 'max:255'],
            'message' => ['required', 'string', 'min:10'],
        ]);

        // In a real app this would queue an email or store the inquiry.
        logger()->info('Contact form submitted', $validated);

        return Redirect::route('contact')->with('status', 'Thanks for reaching out. We will contact you shortly.');
    }
}
