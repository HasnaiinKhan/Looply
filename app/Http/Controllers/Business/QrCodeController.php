<?php

namespace App\Http\Controllers\Business;

use App\Http\Controllers\Controller;
use App\Models\QrCode;
use App\Services\QrCodeService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class QrCodeController extends Controller
{
    public function __construct(private QrCodeService $qrCodeService) {}

    public function index(Request $request): View
    {
        $business = app('currentBusiness');
        $qrCodes  = $business->qrCodes()
            ->withCount('scans')
            ->with('branch')
            ->latest()
            ->get();

        return view('business.qr-codes.index', compact('business', 'qrCodes'));
    }

    public function store(Request $request): RedirectResponse
    {
        $business = app('currentBusiness');

        $request->validate([
            'name'      => 'required|string|max:100',
            'branch_id' => 'nullable|exists:business_branches,id',
            'type'      => 'required|in:check_in,reward_redeem,profile',
        ]);

        // Check plan QR limit
        $plan    = $business->plan;
        $current = $business->qrCodes()->count();
        if ($plan && $current >= $plan->max_qr_codes) {
            return back()->withErrors(['limit' => "Your plan allows a maximum of {$plan->max_qr_codes} QR codes. Please upgrade."]);
        }

        $qr = $this->qrCodeService->createQrCode(
            $business,
            $request->name,
            $request->branch_id,
            $request->type
        );

        return redirect()->route('business.qr-codes.index')
            ->with('success', "QR code \"{$qr->name}\" created successfully.");
    }

    public function destroy(int $id): RedirectResponse
    {
        $business = app('currentBusiness');
        $qr       = QrCode::where('business_id', $business->id)->findOrFail($id);
        $qr->delete();

        return redirect()->route('business.qr-codes.index')
            ->with('success', 'QR code deleted.');
    }

    /**
     * Return SVG or PNG QR image for download.
     */
    public function download(Request $request, int $id): \Illuminate\Http\Response
    {
        $business = app('currentBusiness');
        $qr       = QrCode::where('business_id', $business->id)->findOrFail($id);

        $format = $request->query('format', 'svg');
        $color  = $business->primary_color ?? '#000000';
        $url    = $qr->scan_url;
        
        // Sanitize filename - remove special characters
        $filename = preg_replace('/[^a-zA-Z0-9_-]/', '', str_replace(' ', '_', $qr->name));

        if ($format === 'png') {
            $png = $this->qrCodeService->generatePngBase64($url, 400, $color);
            $content = base64_decode($png);
            
            return response($content, 200, [
                'Content-Type'        => 'image/png',
                'Content-Disposition' => "attachment; filename=\"{$filename}-qr.png\"",
                'Cache-Control'       => 'no-cache, no-store, must-revalidate',
                'Pragma'              => 'no-cache',
                'Expires'             => '0',
            ]);
        }

        // SVG format
        $svg = $this->qrCodeService->generateSvg($url, 400, $color);
        return response($svg, 200, [
            'Content-Type'        => 'image/svg+xml',
            'Content-Disposition' => "attachment; filename=\"{$filename}-qr.svg\"",
            'Cache-Control'       => 'no-cache, no-store, must-revalidate',
            'Pragma'              => 'no-cache',
            'Expires'             => '0',
        ]);
    }

    /**
     * Return QR SVG inline (for display in the page).
     */
    public function svg(int $id): JsonResponse
    {
        $business = app('currentBusiness');
        $qr       = QrCode::where('business_id', $business->id)->findOrFail($id);
        $color    = $business->primary_color ?? '#000000';
        $svg      = $this->qrCodeService->generateSvg($qr->scan_url, 300, $color);

        return response()->json(['svg' => $svg]);
    }
}
