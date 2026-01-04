<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EshopMockSeeder extends Seeder
{
    public function run(): void
    {
        // 取前三位使用者
        $userIds = DB::table('users')->orderBy('id')->limit(3)->pluck('id')->all();
        if (count($userIds) < 3) {
            // 沒滿 3 位就直接停止，避免做出不符合規定的資料
            // （你回去 /register 補齊 3 位再跑）
            return;
        }

        // 先清空舊資料（可重複跑）
        DB::table('order_items')->delete();
        DB::table('orders')->delete();
        DB::table('cart_items')->delete();
        DB::table('products')->delete();
        DB::table('categories')->delete();

        // 1) 5 種商品類別，每類 5 種商品（共 25）:contentReference[oaicite:3]{index=3}
        $categoryNames = ['飲料', '零食', '日用品', '3C', '其他'];
        $categoryIds = [];

        foreach ($categoryNames as $name) {
            $categoryIds[] = DB::table('categories')->insertGetId([
                'name' => $name,
            ]);
        }

        $productIds = [];
        foreach ($categoryIds as $idx => $cid) {
            for ($i = 1; $i <= 5; $i++) {
                $productIds[] = DB::table('products')->insertGetId([
                    'name' => $categoryNames[$idx] . '商品' . $i,
                    'category_id' => $cid,
                    'price' => 20 + ($idx * 10) + ($i * 5),
                ]);
            }
        }

        // 2) 每位使用者 3 張訂單，每張 3 個不同 order_items（3 人=9 訂單=27 明細）:contentReference[oaicite:4]{index=4}
        $pCount = count($productIds);
        $pIndex = 0;

        foreach ($userIds as $uid) {
            for ($o = 1; $o <= 3; $o++) {
                $orderId = DB::table('orders')->insertGetId([
                    'user_id' => $uid,
                ]);

                // 三個不同商品
                $picked = [];
                while (count($picked) < 3) {
                    $pid = $productIds[$pIndex % $pCount];
                    $pIndex++;
                    if (!in_array($pid, $picked, true)) $picked[] = $pid;
                }

                DB::table('order_items')->insert([
                    ['order_id' => $orderId, 'product_id' => $picked[0], 'quantity' => 1],
                    ['order_id' => $orderId, 'product_id' => $picked[1], 'quantity' => 2],
                    ['order_id' => $orderId, 'product_id' => $picked[2], 'quantity' => 3],
                ]);
            }

            // 3) 每位使用者 3 個 cart_items（共 9）:contentReference[oaicite:5]{index=5}
            $cartPicked = [];
            while (count($cartPicked) < 3) {
                $pid = $productIds[$pIndex % $pCount];
                $pIndex++;
                if (!in_array($pid, $cartPicked, true)) $cartPicked[] = $pid;
            }

            DB::table('cart_items')->insert([
                ['user_id' => $uid, 'product_id' => $cartPicked[0]],
                ['user_id' => $uid, 'product_id' => $cartPicked[1]],
                ['user_id' => $uid, 'product_id' => $cartPicked[2]],
            ]);
        }
    }
}
