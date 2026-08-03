<?php

namespace App\Services;

use App\Models\Business;
use App\Models\QrCode;
use Endroid\QrCode\QrCode as EndroidQrCode;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\Writer\SvgWriter;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode as QrGenerator;

class QrCodeService
{
    /**
     * Generate a new QR code record for a business.
     */
    public function createQrCode(Business $business, string $name, ?int $branchId = null, string $type = 'check_in'): QrCode
    {
        $code = $this->generateUniqueCode();
        $url  = url('/scan/' . $code);

        return QrCode::create([
            'business_id' => $business->id,
            'branch_id'   => $branchId,
            'name'        => $name,
            'code'        => $code,
            'url'         => $url,
            'type'        => $type,
            'is_active'   => true,
        ]);
    }

    /**
     * Generate SVG QR code image for a given URL.
     */
    public function generateSvg(string $url, int $size = 300, string $color = '#000000'): string
    {
        try {
            // Convert hex color to RGB array
            $rgb = $this->hexToRgb($color);

            return QrGenerator::format('svg')
                ->size($size)
                ->color($rgb[0], $rgb[1], $rgb[2])
                ->margin(1)
                ->generate($url);
        } catch (\Exception $e) {
            \Log::error('QR Code SVG Generation Error: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Generate PNG QR code as binary string using endroid/qr-code.
     */
    public function generatePngBase64(string $url, int $size = 400, string $color = '#000000'): string
    {
        try {
            // Convert hex color to RGB
            $rgb = $this->hexToRgb($color);
            
            // Create QR code using endroid library
            $qrCode = new EndroidQrCode($url);
            
            // Use PNG writer to generate PNG
            $writer = new PngWriter();
            
            // Set size in pixels (endroid uses logical size, multiply by pixel size)
            $result = $writer->write($qrCode);
            
            // Get the PNG data and encode as base64
            $pngData = $result->getString();
            return base64_encode($pngData);
        } catch (\Exception $e) {
            \Log::error('QR Code PNG Generation Error: ' . $e->getMessage());
            // Fallback to SVG
            return base64_encode($this->generateSvg($url, $size, $color));
        }
    }

    /**
     * Generate a unique scan code.
     */
    private function generateUniqueCode(): string
    {
        do {
            $code = strtoupper(Str::random(8));
        } while (QrCode::where('code', $code)->exists());

        return $code;
    }

    private function hexToRgb(string $hex): array
    {
        $hex = ltrim($hex, '#');
        if (strlen($hex) === 3) {
            $hex = $hex[0].$hex[0].$hex[1].$hex[1].$hex[2].$hex[2];
        }
        return [hexdec(substr($hex, 0, 2)), hexdec(substr($hex, 2, 2)), hexdec(substr($hex, 4, 2))];
    }
}

