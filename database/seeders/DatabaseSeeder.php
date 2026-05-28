<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\MenuItem; // Jangan lupa tambahkan ini
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // Data menu Amor de Koffie
        $menus = [
            // === SIGNATURE MENU ===
            ['name' => 'Amor Espresso', 'description' => 'Ekstraksi kopi murni yang pekat, intens, dan kaya rasa khas biji kopi pilihan terbaik.', 'price' => 25000, 'image' => 'espresso.jpg', 'is_signature' => true, 'is_active' => true],
            ['name' => 'Café de Koffie', 'description' => 'Perpaduan espresso lembut dengan susu segar bertekstur beludru ala barista Eropa.', 'price' => 32000, 'image' => 'latte.jpg', 'is_signature' => true, 'is_active' => true],
            ['name' => 'Crème Caramel Latte', 'description' => 'Sentuhan manis sirup karamel premium bergaya Prancis yang menyatu dengan kehangatan susu.', 'price' => 35000, 'image' => 'caramel.jpg', 'is_signature' => true, 'is_active' => true],
            
            // === REGULAR MENU ===
            ['name' => 'Classic Croissant', 'description' => 'Pastry Prancis berlapis yang renyah di luar dan lembut di dalam dengan aroma mentega murni.', 'price' => 28000, 'image' => 'classic.jpg', 'is_signature' => false, 'is_active' => true],
            ['name' => 'Amor de Toast', 'description' => 'Roti panggang tebal dengan toping lelehan mentega gurih dan madu alami.', 'price' => 30000, 'image' => 'toast.jpg', 'is_signature' => false, 'is_active' => true],
            ['name' => 'Bistro Poffertjes', 'description' => 'Kue dadar mini tradisional khas Belanda yang lembut, ditaburi gula halus premium.', 'price' => 27000, 'image' => 'kuwuk.jpg', 'is_signature' => false, 'is_active' => true],
            ['name' => 'V60 Pour Over', 'description' => 'Metode seduh manual ala heritasi kopi untuk rasa yang jernih dan kaya karakter aroma.', 'price' => 30000, 'image' => 'v60.jpg', 'is_signature' => false, 'is_active' => true],
            ['name' => 'French Press Blend', 'description' => 'Ekstraksi kopi tradisional yang menghasilkan tekstur tebal dan minyak alami biji kopi.', 'price' => 28000, 'image' => 'press.jpg', 'is_signature' => false, 'is_active' => true],
            ['name' => 'Classic Macchiato', 'description' => 'Espresso pekat yang diberi tanda berupa sesendok kecil busa susu beludru di atasnya.', 'price' => 26000, 'image' => 'ato.jpg', 'is_signature' => false, 'is_active' => true],
            ['name' => 'Affogato al Caffè', 'description' => 'Satu sekop gelato vanila lembut premium yang diguyur dengan espresso panas yang pahit-manis.', 'price' => 33000, 'image' => 'gelato.jpg', 'is_signature' => false, 'is_active' => true],
            ['name' => 'Earl Grey Royal', 'description' => 'Teh hitam bangsawan Inggris beraroma minyak bergamot yang elegan, disajikan dengan madu.', 'price' => 25000, 'image' => 'tea.jpg', 'is_signature' => false, 'is_active' => true],
            ['name' => 'Pain au Chocolat', 'description' => 'Pastry khas Prancis dengan isian batang cokelat hitam premium yang lumer saat dipanggang.', 'price' => 30000, 'image' => 'coklat.jpg', 'is_signature' => false, 'is_active' => true],
            ['name' => 'Velvet Chocolate Tart', 'description' => 'Kue tart renyah mini dengan isian krim cokelat ganache belgia yang padat dan manis.', 'price' => 35000, 'image' => 'pie.jpg', 'is_signature' => false, 'is_active' => true],
            ['name' => 'Almond Croissant', 'description' => 'Croissant mentega klasik yang diisi pasta badam manis dan taburan kacang almond renyah.', 'price' => 34000, 'image' => 'kacang.jpg', 'is_signature' => false, 'is_active' => true],
            ['name' => 'Classic Churros', 'description' => 'Donat garing khas Madrid bertabur bubuk kayu manis, disajikan dengan saus cokelat pekat.', 'price' => 28000, 'image' => 'curos.jpg', 'is_signature' => false, 'is_active' => true],
            ['name' => 'Garlic Butter Baguette', 'description' => 'Potongan roti baguette panggang dengan olesan mentega bawang putih rumahan yang wangi.', 'price' => 26000, 'image' => 'garlik.jpg', 'is_signature' => false, 'is_active' => true],
            ['name' => 'Strawberry Pavlova', 'description' => 'Kue busu ringan yang renyah di luar, diberi topping krim kocok segar dan buah stroberi ranum.', 'price' => 32000, 'image' => 'cake.jpg', 'is_signature' => false, 'is_active' => true],
            ['name' => 'Cold Irish Cream', 'description' => 'Seduhan kopi dingin dengan sirup krim Irlandia botani yang legit.', 'price' => 36000, 'image' => 'iris (2).jpg', 'is_signature' => false, 'is_active' => true],
            ['name' => 'Lemon Madeleine', 'description' => 'Kue bolu mini berbentuk kerang khas Prancis dengan aroma parutan kulit lemon segar.', 'price' => 24000, 'image' => 'dadar.jpg', 'is_signature' => false, 'is_active' => true],
            ['name' => 'Matcha Crème Latte', 'description' => 'Teh hijau Uji Jepang murni kualitas upacara diseduh bersama susu segar manis.', 'price' => 34000, 'image' => 'maca.jpg', 'is_signature' => false, 'is_active' => true],
        ];

        // Masukkan data ke database satu per satu menggunakan create()
        // Agar kolom created_at & updated_at terisi otomatis
        foreach ($menus as $menu) {
            MenuItem::create($menu);
        }
    }
}