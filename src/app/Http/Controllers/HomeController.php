<?php

namespace App\Http\Controllers;

use App\Models\FranchiseInquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $flavors = [
            [
                'id' => 'flavor',
                'title' => 'Cotton Candy.',
                'subtitle' => "It's Finally Here",
                'cta' => 'Shop',
                'href' => '#dealer',
                'image' => 'storage/images/long1.jpg',
                'align' => 'left',
            ],
            [
                'id' => null,
                'title' => 'crunchy malt.',
                'subtitle' => 'I Want Ice Cream, Now',
                'cta' => 'GO',
                'href' => '#gallery',
                'image' => 'storage/images/long2-1.jpg',
                'align' => 'right',
            ],
            [
                'id' => null,
                'title' => 'Cookie monster.',
                'subtitle' => 'Local + Pickup',
                'cta' => 'GO',
                'href' => '#about',
                'image' => 'storage/images/long3.jpg',
                'align' => 'left',
            ],
            [
                'id' => null,
                'title' => 'lotus biscoff.',
                'subtitle' => 'Drip For All',
                'cta' => 'Shop',
                'href' => '#dealer',
                'image' => 'storage/images/long4.jpg',
                'align' => 'right',
            ],
        ];

        $quotes = [
            [
                'text' => 'Ice cream is my religion',
                'image' => 'storage/images/long1.jpg',
                'color' => '#833ca3',
            ],
            [
                'text' => 'less talk, more ice cream',
                'image' => 'storage/images/long4.jpg',
                'color' => '#4054b2',
            ],
            [
                'text' => 'Hello ice cream, goodbye diet',
                'image' => 'storage/images/long3.jpg',
                'color' => '#1abc9c',
            ],
        ];

        $gallery = [
            ['src' => 'storage/images/photo1650941053.jpeg', 'thumb' => 'storage/images/photo1650941053-768x1152.jpeg', 'alt' => 'Truffle Ice Cream gallery photo 1'],
            ['src' => 'storage/images/photo1650941051.jpeg', 'thumb' => 'storage/images/photo1650941051-768x1152.jpeg', 'alt' => 'Truffle Ice Cream gallery photo 2'],
            ['src' => 'storage/images/photo1650941051-7.jpeg', 'thumb' => 'storage/images/photo1650941051-7-768x1152.jpeg', 'alt' => 'Truffle Ice Cream gallery photo 3'],
            ['src' => 'storage/images/photo1650941051-6.jpeg', 'thumb' => 'storage/images/photo1650941051-6-768x1152.jpeg', 'alt' => 'Truffle Ice Cream gallery photo 4'],
            ['src' => 'storage/images/photo1650941051-4.jpeg', 'thumb' => 'storage/images/photo1650941051-4-768x1152.jpeg', 'alt' => 'Truffle Ice Cream gallery photo 5'],
            ['src' => 'storage/images/photo1650941051-3.jpeg', 'thumb' => 'storage/images/photo1650941051-3-768x1152.jpeg', 'alt' => 'Truffle Ice Cream gallery photo 6'],
            ['src' => 'storage/images/photo1650941051-2.jpeg', 'thumb' => 'storage/images/photo1650941051-2-768x1152.jpeg', 'alt' => 'Truffle Ice Cream gallery photo 7'],
            ['src' => 'storage/images/photo1650941051-1.jpeg', 'thumb' => 'storage/images/photo1650941051-1-768x1152.jpeg', 'alt' => 'Truffle Ice Cream gallery photo 8'],
            ['src' => 'storage/images/gal.jpg', 'thumb' => 'storage/images/gal-768x1152.jpg', 'alt' => 'Truffle Ice Cream gallery photo 9'],
        ];

        return view('home', compact('flavors', 'quotes', 'gallery'));
    }

    public function submitFranchise(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['nullable', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'message' => ['nullable', 'string', 'max:5000'],
            'g-recaptcha-response' => ['required', 'string'],
        ], [
            'g-recaptcha-response.required' => 'Please complete the Google reCAPTCHA verification.',
        ]);

        $secretKey = config('services.recaptcha.secret_key');
        if (blank($secretKey)) {
            return redirect()->to(route('home') . '#dealer')
                ->withErrors(['g-recaptcha-response' => 'Google reCAPTCHA is not configured. Please set RECAPTCHA_SITE_KEY and RECAPTCHA_SECRET_KEY in .env.'])
                ->withInput($request->except('g-recaptcha-response'));
        }

        $verifyResponse = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
            'secret' => $secretKey,
            'response' => $validated['g-recaptcha-response'],
            'remoteip' => $request->ip(),
        ]);

        if (! $verifyResponse->successful() || ! $verifyResponse->json('success')) {
            return redirect()->to(route('home') . '#dealer')
                ->withErrors(['g-recaptcha-response' => 'Google reCAPTCHA verification failed. Please try again.'])
                ->withInput($request->except('g-recaptcha-response'));
        }

        $inquiryData = [
            'name' => $validated['name'] ?? null,
            'email' => $validated['email'],
            'message' => $validated['message'] ?? null,
        ];

        FranchiseInquiry::create($inquiryData);

        Log::info('Franchise inquiry received', $inquiryData);

        return redirect()->to(route('home') . '#dealer')
            ->with('franchise_success', 'Thank you! Your franchise inquiry has been received. We will get back to you soon.');
    }

    public function inquiries(): View
    {
        $inquiries = FranchiseInquiry::latest()->get();

        return view('inquiries', compact('inquiries'));
    }
}
