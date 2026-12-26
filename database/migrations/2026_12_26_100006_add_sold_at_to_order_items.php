<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->timestamp('sold_at')->nullable()->after('subtotal');
        });

        // Existing sold products were marked sold at order time; treat those order items as confirmed.
        DB::table('order_items')
            ->join('products', 'products.id', '=', 'order_items.product_id')
            ->where('products.status', 'sold')
            ->update(['order_items.sold_at' => DB::raw('order_items.created_at')]);
    }

    public function down(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->dropColumn('sold_at');
        });
    }
};
