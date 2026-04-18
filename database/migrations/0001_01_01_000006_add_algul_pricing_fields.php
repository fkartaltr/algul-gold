<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $existingProducts = DB::table('products')->get(['id', 'slug', 'buy_price', 'sell_price']);

        Schema::create('market_bases', function (Blueprint $table) {
            $table->id();
            $table->decimal('gold_buy', 14, 4);
            $table->decimal('gold_sell', 14, 4);
            $table->decimal('silver_buy', 14, 4);
            $table->decimal('silver_sell', 14, 4);
            $table->timestamps();
        });

        $goldBuy = 6843.77;
        $goldSell = 7030.76;
        $silverBuy = 88.13;
        $silverSell = 91.46;

        DB::table('market_bases')->insert([
            'gold_buy' => $goldBuy,
            'gold_sell' => $goldSell,
            'silver_buy' => $silverBuy,
            'silver_sell' => $silverSell,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        Schema::table('products', function (Blueprint $table) {
            $table->string('base', 8)->default('gold')->after('slug');
            $table->decimal('milyem_buy', 16, 6)->default(1000)->after('sell_price');
            $table->decimal('milyem_sell', 16, 6)->default(1000)->after('milyem_buy');
            $table->decimal('cost_buy', 16, 6)->default(0)->after('milyem_sell');
            $table->decimal('cost_sell', 16, 6)->default(0)->after('cost_buy');
        });

        foreach ($existingProducts as $p) {
            $base = $p->slug === 'gumus-gram' ? 'silver' : 'gold';
            $bBuy = $base === 'gold' ? $goldBuy : $silverBuy;
            $bSell = $base === 'gold' ? $goldSell : $silverSell;
            $mBuy = $bBuy > 0 ? ((float) $p->buy_price / $bBuy) * 1000 : 1000;
            $mSell = $bSell > 0 ? ((float) $p->sell_price / $bSell) * 1000 : 1000;

            DB::table('products')->where('id', $p->id)->update([
                'base' => $base,
                'milyem_buy' => round($mBuy, 6),
                'milyem_sell' => round($mSell, 6),
                'cost_buy' => 0,
                'cost_sell' => 0,
            ]);
        }
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['base', 'milyem_buy', 'milyem_sell', 'cost_buy', 'cost_sell']);
        });

        Schema::dropIfExists('market_bases');
    }
};
