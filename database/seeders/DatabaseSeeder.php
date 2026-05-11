<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductTranslation;
use App\Models\Review;
use App\Models\Role;
use App\Models\Vendor;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(RoleSeeder::class);

        $adminRole = Role::where('name', 'admin')->first();
        $vendorRole = Role::where('name', 'vendor')->first();
        $customerRole = Role::where('name', 'customer')->first();

        $admin = User::updateOrCreate(
            ['email' => 'admin@example.com'],
            ['name' => 'Admin User', 'password' => Hash::make('password'), 'role_id' => $adminRole->id]
        );

        $vendorUser = User::updateOrCreate(
            ['email' => 'vendor@example.com'],
            ['name' => 'Amrit Local Foods', 'password' => Hash::make('password'), 'role_id' => $vendorRole->id]
        );

        $customer = User::updateOrCreate(
            ['email' => 'customer@example.com'],
            ['name' => 'Test Customer', 'password' => Hash::make('password'), 'role_id' => $customerRole->id]
        );

        $vendor = Vendor::updateOrCreate(
            ['user_id' => $vendorUser->id],
            [
                'store_name' => 'Amrit Local Foods',
                'region' => 'Punjab',
                'location_lat' => 30.9010,
                'location_lng' => 75.8573,
                'status' => 'approved',
                'bio' => 'Family-run store shipping authentic regional products.',
            ]
        );

        $foods = Category::updateOrCreate(['slug' => Str::slug('Local Foods')], ['name' => 'Local Foods']);
        $crafts = Category::updateOrCreate(['slug' => Str::slug('Handmade Crafts')], ['name' => 'Handmade Crafts']);
        $spices = Category::updateOrCreate(['slug' => Str::slug('Spices and Masalas')], ['name' => 'Spices and Masalas']);
        $wellness = Category::updateOrCreate(['slug' => Str::slug('Wellness')], ['name' => 'Wellness']);

        $products = [
            [$foods, 'Organic Jaggery Blocks', 'Artisanal jaggery made by small farms in Punjab.', 'जैविक गुड़', 'पंजाब के छोटे किसानों द्वारा बनाया गया प्राकृतिक गुड़।', 'ਜੈਵਿਕ ਗੁੜ', 'ਪੰਜਾਬ ਦੇ ਛੋਟੇ ਕਿਸਾਨਾਂ ਵੱਲੋਂ ਬਣਾਇਆ ਕੁਦਰਤੀ ਗੁੜ।', 180, 60, 'https://images.unsplash.com/photo-1606914501449-5a96b6ce24ca?q=80&w=900&auto=format&fit=crop'],
            [$foods, 'Punjabi Pickle Trio', 'Mango, lemon, and mixed vegetable pickles packed with regional spices.', 'पंजाबी अचार सेट', 'आम, नींबू और मिक्स सब्जियों का मसालेदार अचार।', 'ਪੰਜਾਬੀ ਅਚਾਰ ਸੈੱਟ', 'ਅੰਬ, ਨਿੰਬੂ ਅਤੇ ਮਿਲੀ-ਜੁਲੀ ਸਬਜ਼ੀਆਂ ਦਾ ਮਸਾਲੇਦਾਰ ਅਚਾਰ।', 249, 40, 'https://images.unsplash.com/photo-1589135233689-320aae6d75d5?q=80&w=900&auto=format&fit=crop'],
            [$crafts, 'Phulkari Dupatta', 'Hand-embroidered dupatta made by local artisans.', 'फुलकारी दुपट्टा', 'स्थानीय कारीगरों द्वारा हाथ से कढ़ाई किया दुपट्टा।', 'ਫੁਲਕਾਰੀ ਦੁਪੱਟਾ', 'ਸਥਾਨਕ ਕਾਰੀਗਰਾਂ ਵੱਲੋਂ ਹੱਥ ਨਾਲ ਕੱਢਾਈ ਕੀਤਾ ਦੁਪੱਟਾ।', 1499, 15, 'https://images.unsplash.com/photo-1610030469983-98e550d6193c?q=80&w=900&auto=format&fit=crop'],
            [$crafts, 'Terracotta Tea Cups', 'Reusable clay cups crafted in small village workshops.', 'टेराकोटा चाय कप', 'गांव के छोटे वर्कशॉप में बने दोबारा उपयोग योग्य मिट्टी के कप।', 'ਟੈਰਾਕੋਟਾ ਚਾਹ ਕੱਪ', 'ਪਿੰਡਾਂ ਦੀਆਂ ਛੋਟੀਆਂ ਵਰਕਸ਼ਾਪਾਂ ਵਿੱਚ ਬਣੇ ਮਿੱਟੀ ਦੇ ਕੱਪ।', 399, 75, 'https://images.unsplash.com/photo-1578749556568-bc2c40e68b61?q=80&w=900&auto=format&fit=crop'],
            [$spices, 'Stone Ground Garam Masala', 'Small-batch masala roasted and stone ground for deeper aroma.', 'पत्थर पिसा गरम मसाला', 'गहरी खुशबू के लिए भुना और पत्थर पर पिसा मसाला।', 'ਪੱਥਰ ਪਿਸਿਆ ਗਰਮ ਮਸਾਲਾ', 'ਵਧੀਆ ਖੁਸ਼ਬੂ ਲਈ ਭੁੰਨਿਆ ਤੇ ਪੱਥਰ ਉੱਤੇ ਪਿਸਿਆ ਮਸਾਲਾ।', 220, 90, 'https://images.unsplash.com/photo-1596040033229-a9821ebd058d?q=80&w=900&auto=format&fit=crop'],
            [$spices, 'Golden Turmeric Powder', 'Bright turmeric sourced from regional farms and packed fresh.', 'सुनहरी हल्दी पाउडर', 'स्थानीय खेतों से लाई गई ताज़ा पैक हल्दी।', 'ਸੁਨਹਿਰੀ ਹਲਦੀ ਪਾਊਡਰ', 'ਸਥਾਨਕ ਖੇਤਾਂ ਤੋਂ ਆਈ ਤਾਜ਼ਾ ਪੈਕ ਕੀਤੀ ਹਲਦੀ।', 160, 120, 'https://images.unsplash.com/photo-1615485290382-441e4d049cb5?q=80&w=900&auto=format&fit=crop'],
            [$foods, 'Farm Fresh Mustard Oil', 'Cold-pressed mustard oil with a bold traditional flavor.', 'खेतों का सरसों तेल', 'पारंपरिक स्वाद वाला कोल्ड-प्रेस्ड सरसों तेल।', 'ਖੇਤਾਂ ਦਾ ਸਰੋਂ ਤੇਲ', 'ਰਵਾਇਤੀ ਸੁਆਦ ਵਾਲਾ ਕੋਲਡ-ਪ੍ਰੈੱਸਡ ਸਰੋਂ ਦਾ ਤੇਲ।', 310, 55, 'https://images.unsplash.com/photo-1474979266404-7eaacbcd87c5?q=80&w=900&auto=format&fit=crop'],
            [$foods, 'Millet Flour Pack', 'Nutritious millet flour milled locally for everyday cooking.', 'बाजरा आटा पैक', 'रोज़ाना पकाने के लिए स्थानीय रूप से पिसा पौष्टिक बाजरा आटा।', 'ਬਾਜਰਾ ਆਟਾ ਪੈਕ', 'ਰੋਜ਼ਾਨਾ ਖਾਣੇ ਲਈ ਸਥਾਨਕ ਤੌਰ ਤੇ ਪਿਸਿਆ ਪੌਸ਼ਟਿਕ ਬਾਜਰਾ ਆਟਾ।', 145, 80, 'https://images.unsplash.com/photo-1608198093002-ad4e005484ec?q=80&w=900&auto=format&fit=crop'],
            [$crafts, 'Handwoven Jute Basket', 'Durable jute basket woven by village artisan groups.', 'हाथ से बुनी जूट टोकरी', 'गांव के कारीगर समूहों द्वारा बुनी टिकाऊ जूट टोकरी।', 'ਹੱਥ ਨਾਲ ਬੁਣੀ ਜੂਟ ਟੋਕਰੀ', 'ਪਿੰਡ ਦੇ ਕਾਰੀਗਰਾਂ ਵੱਲੋਂ ਬੁਣੀ ਮਜ਼ਬੂਤ ਜੂਟ ਟੋਕਰੀ।', 499, 32, 'https://images.unsplash.com/photo-1594040226829-7f251ab46d80?q=80&w=900&auto=format&fit=crop'],
            [$crafts, 'Block Print Table Runner', 'Cotton table runner with hand-block printed regional patterns.', 'ब्लॉक प्रिंट टेबल रनर', 'हाथ से ब्लॉक प्रिंट किए क्षेत्रीय पैटर्न वाला कॉटन रनर।', 'ਬਲਾਕ ਪ੍ਰਿੰਟ ਟੇਬਲ ਰਨਰ', 'ਹੱਥ ਨਾਲ ਬਲਾਕ ਪ੍ਰਿੰਟ ਕੀਤੇ ਸਥਾਨਕ ਨਕਸ਼ਿਆਂ ਵਾਲਾ ਕਪਾਹ ਰਨਰ।', 699, 22, 'https://images.unsplash.com/photo-1618220179428-22790b461013?q=80&w=900&auto=format&fit=crop'],
            [$wellness, 'Herbal Honey Jar', 'Raw honey infused with local herbs for soothing wellness routines.', 'हर्बल शहद जार', 'आरामदायक वेलनेस के लिए स्थानीय जड़ी-बूटियों वाला कच्चा शहद।', 'ਹਰਬਲ ਸ਼ਹਿਦ ਜਾਰ', 'ਸੁਖਦਾਈ ਸਿਹਤ ਰੁਟੀਨ ਲਈ ਸਥਾਨਕ ਜੜੀਆਂ ਵਾਲਾ ਕੱਚਾ ਸ਼ਹਿਦ।', 349, 45, 'https://images.unsplash.com/photo-1587049352846-4a222e784d38?q=80&w=900&auto=format&fit=crop'],
            [$wellness, 'Rose Water Mist', 'Steam-distilled rose water made in small batches.', 'गुलाब जल मिस्ट', 'छोटे बैच में बना स्टीम-डिस्टिल्ड गुलाब जल।', 'ਗੁਲਾਬ ਜਲ ਮਿਸਟ', 'ਛੋਟੇ ਬੈਚ ਵਿੱਚ ਬਣਿਆ ਸਟੀਮ-ਡਿਸਟਿਲਡ ਗੁਲਾਬ ਜਲ।', 199, 65, 'https://images.unsplash.com/photo-1608571423902-eed4a5ad8108?q=80&w=900&auto=format&fit=crop'],
        ];

        foreach ($products as $item) {
            [$category, $enName, $enDesc, $hiName, $hiDesc, $paName, $paDesc, $price, $stock, $image] = $item;

            $product = Product::updateOrCreate(
                ['slug' => Str::slug($enName)],
                [
                    'category_id' => $category->id,
                    'vendor_id' => $vendor->id,
                    'name' => $enName,
                    'description' => $enDesc,
                    'price' => $price,
                    'stock' => $stock,
                    'image' => $image,
                    'status' => 'approved',
                    'region' => 'Punjab',
                    'views_count' => random_int(20, 250),
                    'metadata' => ['seo_keywords' => ['local', 'punjab', 'handmade']],
                ]
            );

            foreach ([['en', $enName, $enDesc], ['hi', $hiName, $hiDesc], ['pa', $paName, $paDesc]] as [$locale, $name, $description]) {
                ProductTranslation::updateOrCreate(
                    ['product_id' => $product->id, 'locale' => $locale],
                    ['name' => $name, 'description' => $description]
                );
            }

            Review::updateOrCreate(
                ['user_id' => $customer->id, 'product_id' => $product->id],
                ['rating' => random_int(4, 5), 'comment' => 'Fresh, authentic, and delivered quickly.']
            );
        }
    }
}
