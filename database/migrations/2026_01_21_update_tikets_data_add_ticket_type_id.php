<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Tiket;
use App\Models\TicketType;

return new class extends Migration
{
    public function up(): void
    {
        
        $regularType = TicketType::where('name', 'Regular')->first();
        $premiumType = TicketType::where('name', 'Premium')->first();

        if ($regularType) {
            Tiket::where('tipe', 'reguler')
                ->update(['ticket_type_id' => $regularType->id]);
        }

        if ($premiumType) {
            Tiket::where('tipe', 'premium')
                ->update(['ticket_type_id' => $premiumType->id]);
        }
    }

    public function down(): void
    {
        Tiket::update(['ticket_type_id' => null]);
    }
};
