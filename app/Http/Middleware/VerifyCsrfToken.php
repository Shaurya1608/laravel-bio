<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

class VerifyCsrfToken extends Middleware
{
    /**
     * The URIs that should be excluded from CSRF verification.
     *
     * @var array<int, string>
     */
    protected $except = [
        'ckeditor-image-upload', 
        'admin/service-edit/{id}',// Ensure this route is not excluded,
        'razorpay-webhook'
    ];
    
}
