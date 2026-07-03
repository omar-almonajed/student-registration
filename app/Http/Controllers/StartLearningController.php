<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class StartLearningController extends Controller
{
    /**
     * Store intended destination and redirect to login (or courses if authenticated).
     */
    public function handle(Request $request): RedirectResponse
    {
        if (auth()->check()) {
            return redirect()->route('courses.index');
        }

        // Ensure Laravel's intended redirect goes to courses index after login
        $request->session()->put('url.intended', route('courses.index'));

        return redirect()->route('login');
    }
}
