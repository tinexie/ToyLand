<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Status;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    private const CATALOG = [
        ['Конструктор «Замок рыцаря», 520 деталей', 'Конструкторы', 2490],
        ['Конструктор «Пожарная станция», 310 деталей', 'Конструкторы', 1790],
        ['Кукла «Алиса» с набором одежды', 'Куклы', 1350],
        ['Плюшевый медведь, 40 см', 'Мягкие игрушки', 990],
        ['Плюшевый заяц, 25 см', 'Мягкие игрушки', 650],
        ['Настольная игра «Весёлая ферма»', 'Настольные игры', 1120],
        ['Гоночная машинка на радиоуправлении', 'Машинки', 2150],
        ['Набор машинок «Спецтехника», 6 шт.', 'Машинки', 780],
    ];

    public function run(): void
    {
        foreach (Status::TITLES as $title) {
            Status::firstOrCreate(['title' => $title]);
        }

        foreach (self::CATALOG as [$title, $category, $price]) {
            Product::updateOrCreate(['title' => $title], ['category' => $category, 'price' => $price]);
        }

        $admin = User::firstOrNew(['login' => 'administrator']);
        $admin->forceFill([
            'lastname' => 'Администратор',
            'firstname' => 'ToyLand',
            'middlename' => null,
            'tel' => '+79000000000',
            'email' => 'administrator@example.com',
            'password' => Hash::make('administrator'),
            'role' => 'admin',
        ])->save();
    }
}
