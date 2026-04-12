<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Services\TechPackService;
use Illuminate\Http\Request;

class TechPackController extends Controller
{
    public function __construct(
        private TechPackService $techPackService
    ) {}

    public function show(string $id)
    {
        $data = $this->techPackService->getDetailsForVendor($id);

        return view('vendor.tech-packs.show', $data);
    }
}