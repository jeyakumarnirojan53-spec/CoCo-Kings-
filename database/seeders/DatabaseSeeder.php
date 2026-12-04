<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\{User,Category,Product,Customer,Setting};
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(['email' => 'admin@textilepalace.lk'], ['name' => 'Nirujan', 'password' => 'admin123', 'role' => 'admin']);
        User::firstOrCreate(['email' => 'cashier@textilepalace.lk'], ['name' => 'Cashier', 'password' => 'cashier123', 'role' => 'cashier']);
        $c = collect(['Sarees', "Men's Wear", "Women's Wear", 'Kids Wear', 'Home Textiles', 'Fabrics', 'Accessories'])
            ->mapWithKeys(fn($n) => [$n => Category::firstOrCreate(['name' => $n])->id]);
        $items = [
            ['KS001', 'Kanjivaram Saree', 'Sarees', 4500, 6500, 25, '🥻'], ['CS002', 'Cotton Saree', 'Sarees', 1800, 2350, 40, '🥻'],
            ['SS003', 'Silk Saree', 'Sarees', 3500, 4850, 18, '🥻'], ['MS004', "Men's Shirt", "Men's Wear", 1200, 1750, 60, '👔'],
            ['JN005', 'Jeans', "Men's Wear", 1800, 2800, 45, '👖'], ['TS006', 'T-Shirt', "Men's Wear", 850, 1250, 80, '👕'],
            ['KT007', 'Kurti', "Women's Wear", 1100, 1650, 35, '👗'], ['KD008', 'Kids Dress', 'Kids Wear', 900, 1350, 50, '👧'],
            ['TW009', 'Towel', 'Home Textiles', 300, 450, 70, '🛁'], ['BS010', 'Bed Sheet', 'Home Textiles', 1500, 2250, 30, '🛏️'],
        ];
        foreach ($items as [$code, $name, $cat, $buy, $sell, $stock, $e])
            Product::firstOrCreate(['code' => $code], ['name' => $name, 'category_id' => $c[$cat], 'purchase_price' => $buy, 'selling_price' => $sell, 'stock' => $stock, 'reorder_level' => 15, 'emoji' => $e]);
        foreach ([['Perera Store', '0771234567', '987654321V'], ['Nimal Silva', '0769876543', '875432109V'], ['Sandhya Kumar', '0784567890', '765432198V']] as [$n, $p, $nic])
            Customer::firstOrCreate(['name' => $n], ['phone' => $p, 'nic' => $nic]);
        foreach (['shop_name' => 'Textile Palace', 'address' => 'No. 37, Kachcheri Road, Jaffna', 'phone' => '021 222 3252', 'email' => 'info@textilepalace.lk',
                  'currency' => 'Rs.', 'tax_pct' => '0', 'receipt_footer' => 'Thank you! Come again.'] as $k => $v)
            Setting::firstOrCreate(['key' => $k], ['value' => $v]);
    }
}
