<?php

namespace App\Http\Controllers\Scan;

use App\Http\Controllers\Controller;
use App\Models\Business;
use App\Models\QrCode;
use App\Models\QrScan;
use App\Models\User;
use App\Services\LoyaltyService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class QrScanController extends Controller
{
    public function __construct(private LoyaltyService $loyaltyService) {}

    /**
     * When a customer scans a QR code.
     * Route: GET /scan/{code}
     */
    public function scan(Request $request, string $code): View|\Illuminate\Http\RedirectResponse
    {
        // Try QR code first, then fall back to business code
        $qrCode  = QrCode::where('code', $code)->where('is_active', true)->with('business')->first();
        $business = null;

        if ($qrCode) {
            $business = $qrCode->business;
        } else {
            $business = Business::where('code', $code)->where('status', '!=', 'suspended')->with('loyaltyProgram')->first();
        }

        if (! $business) {
            abort(404, 'This QR code is not valid or has been deactivated.');
        }

        // Record the scan (anonymous at this point)
        $sessionToken = $request->session()->get('scan_token_' . $code, \Illuminate\Support\Str::uuid()->toString());
        $request->session()->put('scan_token_' . $code, $sessionToken);

        QrScan::create([
            'qr_code_id'    => $qrCode?->id,
            'business_id'   => $business->id,
            'user_id'       => auth()->id(),
            'ip_address'    => $request->ip(),
            'user_agent'    => $request->userAgent(),
            'device_type'   => $this->detectDevice($request->userAgent()),
            'session_token' => $sessionToken,
        ]);

        // Increment total_scans counter on the qr_code
        if ($qrCode) {
            $qrCode->increment('total_scans');
        }

        // If customer already authenticated with this business, go to loyalty card
        if (auth()->check() && auth()->user()->isCustomer()) {
            $customerBiz = $this->loyaltyService->getOrCreateCustomerBusiness($business, auth()->user());
            return redirect()->route('customer.loyalty-card', ['businessCode' => $business->code]);
        }

        // Store scan context for after identification
        $request->session()->put('pending_scan', [
            'business_id' => $business->id,
            'qr_code_id'  => $qrCode?->id,
            'code'        => $code,
        ]);

        return view('scan.landing', [
            'business'   => $business,
            'qrCode'     => $qrCode,
            'scanCode'   => $code,
        ]);
    }

    /**
     * Customer submits their phone number to identify themselves.
     * Route: POST /scan/{code}/identify
     */
    public function identify(Request $request, string $code): JsonResponse
    {
        $request->validate([
            'phone' => 'required|string|min:10|max:15',
            'name'  => 'nullable|string|max:255',
        ]);

        $business = Business::where('code', $code)->firstOrFail();
        $phone    = preg_replace('/[^0-9+]/', '', $request->phone);

        // Find or create customer
        $customer = User::where('phone', $phone)->where('user_type', 'customer')->first();

        if (! $customer) {
            // Create a new customer account
            $customer = User::create([
                'name'      => $request->name ?? 'Customer',
                'phone'     => $phone,
                'user_type' => 'customer',
                'is_active' => true,
            ]);
        } elseif ($request->name && $customer->name === 'Customer') {
            $customer->update(['name' => $request->name]);
        }

        // Ensure they have a loyalty record for this business
        $customerBiz = $this->loyaltyService->getOrCreateCustomerBusiness($business, $customer);

        // Log the customer into the session (stateful web auth)
        auth()->login($customer);
        $request->session()->regenerate();

        // Clear pending scan
        $request->session()->forget('pending_scan');

        return response()->json([
            'success'       => true,
            'is_new'        => $customerBiz->wasRecentlyCreated,
            'customer_name' => $customer->name,
            'redirect'      => route('customer.loyalty-card', ['businessCode' => $business->code]),
        ]);
    }

    private function detectDevice(?string $ua): string
    {
        if (! $ua) return 'unknown';
        if (preg_match('/mobile|android|iphone/i', $ua)) return 'mobile';
        if (preg_match('/tablet|ipad/i', $ua)) return 'tablet';
        return 'desktop';
    }
}
