<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\ExchangeRate;
use App\Models\MarketBase;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Yönetici: kullanıcı adı "fatih" (e-posta fatih@algul.local), şifre .env üretiminde değiştirin.
        $admin = User::query()->firstOrNew(['email' => 'fatih@algul.local']);
        $admin->fill([
            'name' => 'Fatih',
            'password' => '30865703204',
        ]);
        $admin->is_admin = true;
        $admin->save();

        $products = [
            ['slug' => 'gram-altin', 'name' => 'Gram Altın', 'buy_price' => 6843.77, 'sell_price' => 7030.76, 'sort_order' => 1],
            ['slug' => '22-ayar', 'name' => '22 Ayar', 'buy_price' => 6285.51, 'sell_price' => 6617.18, 'sort_order' => 2],
            ['slug' => 'ceyrek-altin', 'name' => 'Çeyrek Altın', 'buy_price' => 11302.90, 'sell_price' => 11580.07, 'sort_order' => 3],
            ['slug' => 'yarim-altin', 'name' => 'Yarım Altın', 'buy_price' => 22536.87, 'sell_price' => 23435.86, 'sort_order' => 4],
            ['slug' => 'tam-altin', 'name' => 'Tam Altın', 'buy_price' => 44660.22, 'sell_price' => 46527.08, 'sort_order' => 5],
            ['slug' => 'ata-lira', 'name' => 'Ata Lira', 'buy_price' => 46245.39, 'sell_price' => 47423.15, 'sort_order' => 6],
            ['slug' => 'ata-besli', 'name' => 'Ata Beşli', 'buy_price' => 232100.43, 'sell_price' => 238220.18, 'sort_order' => 7],
            ['slug' => 'gramse-altin', 'name' => 'Gramse Altın', 'buy_price' => 112793.17, 'sell_price' => 116490.04, 'sort_order' => 8],
            ['slug' => '14-ayar', 'name' => '14 Ayar', 'buy_price' => 3818.31, 'sell_price' => 4091.22, 'sort_order' => 9],
            ['slug' => 'eski-ceyrek', 'name' => 'Eski Çeyrek', 'buy_price' => 11158.00, 'sell_price' => 11308.00, 'sort_order' => 10],
            ['slug' => 'gumus-gram', 'name' => 'Gümüş Gram', 'buy_price' => 88.13, 'sell_price' => 91.46, 'sort_order' => 11],
        ];

        if (! MarketBase::query()->exists()) {
            MarketBase::query()->create([
                'gold_buy' => 6843.77,
                'gold_sell' => 7030.76,
                'silver_buy' => 88.13,
                'silver_sell' => 91.46,
            ]);
        }

        $seeds = config('algul_v3.seed_prices', []);
        $gGold = $seeds['gram-altin'] ?? ['buy' => 6843.77, 'sell' => 7030.76];
        $gSilver = $seeds['gumus-gram'] ?? ['buy' => 88.13, 'sell' => 91.46];

        foreach ($products as $row) {
            $slug = $row['slug'];
            $base = $slug === 'gumus-gram' ? 'silver' : 'gold';
            $seed = $seeds[$slug] ?? ['buy' => $row['buy_price'], 'sell' => $row['sell_price']];
            $baseBuy = $base === 'silver' ? $gSilver['buy'] : $gGold['buy'];
            $baseSell = $base === 'silver' ? $gSilver['sell'] : $gGold['sell'];
            $payload = array_merge($row, [
                'base' => $base,
                'milyem_buy' => round(($seed['buy'] / $baseBuy) * 1000, 6),
                'milyem_sell' => round(($seed['sell'] / $baseSell) * 1000, 6),
                'cost_buy' => 0,
                'cost_sell' => 0,
            ]);
            Product::query()->updateOrCreate(['slug' => $slug], $payload);
        }

        $rates = [
            ['code' => 'USD', 'buy' => 44.6600, 'sell' => 44.8310, 'sort_order' => 1],
            ['code' => 'EUR', 'buy' => 52.4420, 'sell' => 52.7810, 'sort_order' => 2],
            ['code' => 'GBP', 'buy' => 60.1460, 'sell' => 60.9410, 'sort_order' => 3],
            ['code' => 'CHF', 'buy' => 56.4400, 'sell' => 57.2070, 'sort_order' => 4],
            ['code' => 'CAD', 'buy' => 32.2680, 'sell' => 32.7610, 'sort_order' => 5],
        ];

        foreach ($rates as $row) {
            ExchangeRate::query()->updateOrCreate(['code' => $row['code']], $row);
        }

        $branches = [
            [
                'name' => 'MSK ALGÜL KUYUMCULUK',
                'address' => 'Balıkçı apartmanı, Mesudiye, Mehmet Akif Ersoy Sk No:14, 33050 Akdeniz/Mersin',
                'phone' => '05325614733',
                'maps_url' => 'https://www.google.com/maps/place/Mersin+MSK+Alg%C3%BCl+Kuyumculuk/@36.8040625,34.6296305,21z/data=!4m6!3m5!1s0x1527f38be8e8e691:0x84b62f7389a372b9!8m2!3d36.8040515!4d34.6296823!16s%2Fg%2F11z5_h63jh?entry=ttu&g_ep=EgoyMDI2MDQxMy4wIKXMDSoASAFQAw%3D%3D',
                'instagram_url' => 'https://www.instagram.com/algulkuyumcu/',
                'whatsapp_url' => 'https://wa.me/905323923304',
                'highlighted' => false,
                'sort_order' => 1,
            ],
            [
                'name' => 'Öz ALGÜL KUYUMCULUK',
                'address' => 'Mesudiye, Çakmak Cd. 51A, 33060 Akdeniz/Mersin',
                'phone' => '05323923303',
                'maps_url' => 'https://www.google.com/maps/place/ALG%C3%9CL+KUYUMCULUK/@36.8044291,34.6200413,15z/data=!4m6!3m5!1s0x1527f343ed625c3f:0x18295901d2555010!8m2!3d36.8056265!4d34.6295057!16s%2Fg%2F11n4nxhzrp?entry=ttu&g_ep=EgoyMDI2MDQxNC4wIKXMDSoASAFQAw%3D%3D',
                'instagram_url' => 'https://www.instagram.com/algulkuyumcu/',
                'whatsapp_url' => 'https://wa.me/905323923303',
                'highlighted' => false,
                'sort_order' => 2,
            ],
            [
                'name' => 'MERKEZ ALGÜL KUYUMCULUK',
                'address' => 'Mesudiye, Mehmet Akif Ersoy Sk 32/A, 33060 Akdeniz/Mersin',
                'phone' => '03242376674',
                'maps_url' => 'https://www.google.com/maps/place/Alg%C3%BCl+Kuyumculuk/@36.8044291,34.6200413,15z/data=!4m6!3m5!1s0x1527f3a5dc292fc7:0x86f4410d7ddfeef9!8m2!3d36.8053441!4d34.6287433!16s%2Fg%2F11b7p_gls6?entry=ttu&g_ep=EgoyMDI2MDQxNC4wIKXMDSoASAFQAw%3D%3D',
                'instagram_url' => 'https://www.instagram.com/algulkuyumcu/',
                'whatsapp_url' => 'https://wa.me/905356676007',
                'highlighted' => false,
                'sort_order' => 3,
            ],
            [
                'name' => 'MERSİN ALGÜL KUYUMCULUK',
                'address' => 'Pozcu, 33140 Yenişehir/Mersin',
                'phone' => '05322534735',
                'maps_url' => 'https://www.google.com/maps/place/Mersin+alg%C3%BCl+kuyumcu/@36.7842657,34.5963444,18.25z/data=!4m6!3m5!1s0x1527f3782d8341b3:0x5fff49595a59987d!8m2!3d36.7841536!4d34.5970761!16s%2Fg%2F11f6nkm0cr?entry=ttu&g_ep=EgoyMDI2MDQxNC4wIKXMDSoASAFQAw%3D%3D',
                'instagram_url' => 'https://www.instagram.com/algulmucevherat/',
                'whatsapp_url' => 'https://wa.me/905320682847',
                'highlighted' => false,
                'sort_order' => 4,
            ],
            [
                'name' => 'POZCU ALGÜL KUYUMCULUK',
                'address' => 'Güvenevler mah.Gazi Mustafa Kemal Bulvarı Akbayrak No:350/C, 33110 Yenişehir/Mersin',
                'phone' => '03249997147',
                'maps_url' => 'https://www.google.com/maps/place/POZCU+ALG%C3%9CL+KUYUMCULUK/@36.7832454,34.5858347,15z/data=!4m6!3m5!1s0x1527f5aa0381bb95:0xc5e6c03abfc0ce4!8m2!3d36.7832454!4d34.5945894!16s%2Fg%2F11r7p_rqcn?entry=ttu&g_ep=EgoyMDI2MDQxNC4wIKXMDSoASAFQAw%3D%3D',
                'instagram_url' => 'https://www.instagram.com/algulkuyumcu/',
                'whatsapp_url' => 'https://wa.me/905339674775',
                'highlighted' => false,
                'sort_order' => 5,
            ],
            [
                'name' => 'MEZİTLİ ALGÜL KUYUMCULUK',
                'address' => 'kuyuluk konutları, Merkez, Fındıkpınarı Cd. 11 /A, 33200 Mezitli/Mersin',
                'phone' => '03243571433',
                'maps_url' => 'https://www.google.com/maps/place/MEZ%C4%B0TL%C4%B0+ALG%C3%9CL+KUYUMCULUK/@36.7483774,34.516859,15z/data=!4m6!3m5!1s0x15278b2ebbe7cc25:0xd07b0128368af6b0!8m2!3d36.7483774!4d34.5256137!16s%2Fg%2F11jz8brlzn?entry=ttu&g_ep=EgoyMDI2MDQxNC4wIKXMDSoASAFQAw%3D%3D',
                'instagram_url' => 'https://www.instagram.com/algulkuyumcu/',
                'whatsapp_url' => 'https://wa.me/905323558247',
                'highlighted' => false,
                'sort_order' => 6,
            ],
        ];

        foreach ($branches as $row) {
            Branch::query()->updateOrCreate(
                ['name' => $row['name']],
                $row
            );
        }
    }
}
