<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Update any QR code URLs that use old localhost/127.0.0.1 URLs
        $appUrl = config('app.url');
        
        $oldUrls = DB::table('qr_codes')
            ->where('url', 'like', '%127.0.0.1%')
            ->orWhere('url', 'like', '%localhost%')
            ->get();
        
        foreach ($oldUrls as $qrCode) {
            // Extract the code from the URL
            preg_match('/\/scan\/([A-Z0-9]+)/', $qrCode->url, $matches);
            if (isset($matches[1])) {
                $newUrl = $appUrl . '/scan/' . $matches[1];
                DB::table('qr_codes')
                    ->where('id', $qrCode->id)
                    ->update(['url' => $newUrl]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No need to reverse - we're just updating URLs to the correct format
    }
};
