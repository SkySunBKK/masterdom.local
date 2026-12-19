<?php

namespace Database\Seeders;

use App\Models\Application;
use App\Models\Category;
use App\Models\Profile;
use App\Models\Role;
use App\Models\Service;
use App\Models\ServiceType;
use App\Models\Stage;
use App\Models\Status;
use App\Models\Subcategory;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [];
        foreach (['customer', 'executor', 'admin'] as $name) {
            $roles[$name] = Role::firstOrCreate(['name' => $name]);
        }

        $statuses = [
            'Открыта', 'Выбор исполнителя', 'В работе', 'На проверке', 'Завершена', 'Отменена',
        ];
        foreach ($statuses as $key => $name) {
            Status::firstOrCreate(['name' => $name], ['sort_order' => $key + 1]);
        }

        foreach (['Запланирован', 'В работе', 'На проверке', 'Выполнен', 'На доработке'] as $name) {
            Stage::firstOrCreate(['name' => $name]);
        }

        foreach (['На модерации', 'Одобрен', 'Отклонён', 'Заблокирован'] as $name) {
            \App\Models\CheckStatus::firstOrCreate(['name' => $name]);
        }

        $directory = [
            'Ремонт квартир' => [
                'Косметический ремонт' => ['Покраска стен', 'Поклейка обоев'],
                'Капитальный ремонт' => ['Комплексный ремонт квартиры'],
            ],
            'Сантехнические работы' => [
                'Монтаж сантехники' => ['Установка смесителя', 'Установка унитаза'],
                'Трубы и коммуникации' => ['Замена труб'],
            ],
            'Электромонтаж' => [
                'Электропроводка' => ['Замена проводки', 'Установка розеток'],
                'Освещение' => ['Монтаж освещения'],
            ],
            'Отделочные работы' => [
                'Плиточные работы' => ['Укладка плитки'],
                'Напольные покрытия' => ['Укладка ламината'],
            ],
        ];

        $firstCategory = null;
        $firstSubcategory = null;
        $firstServiceType = null;

        foreach ($directory as $categoryName => $subcategories) {
            $category = Category::firstOrCreate(['name' => $categoryName], [
                'description' => 'Услуги категории «' . $categoryName . '».',
                'is_active' => true,
            ]);
            $firstCategory ??= $category;

            foreach ($subcategories as $subcategoryName => $serviceTypes) {
                $subcategory = Subcategory::firstOrCreate([
                    'category_id' => $category->id,
                    'name' => $subcategoryName,
                ], ['description' => null, 'is_active' => true]);
                $firstSubcategory ??= $subcategory;

                foreach ($serviceTypes as $serviceName) {
                    $serviceType = ServiceType::firstOrCreate([
                        'subcategory_id' => $subcategory->id,
                        'name' => $serviceName,
                    ], ['description' => 'Услуга «' . $serviceName . '».', 'is_active' => true]);
                    $firstServiceType ??= $serviceType;
                }
            }
        }

        $admin = User::updateOrCreate(['login' => 'masterdom'], [
            'surname' => 'Администратор',
            'name' => 'МастерДом',
            'patronymic' => '',
            'email' => 'masterdom@example.com',
            'phone' => '79990000000',
            'password' => 'masterdom',
            'role_id' => $roles['admin']->id,
            'rules_accepted' => true,
            'is_blocked' => false,
            'category_id' => null,
        ]);

        $customer = User::updateOrCreate(['login' => 'customer'], [
            'surname' => 'Иванов',
            'name' => 'Иван',
            'patronymic' => 'Иванович',
            'email' => 'customer@example.com',
            'phone' => '79991112233',
            'password' => 'customer123',
            'role_id' => $roles['customer']->id,
            'rules_accepted' => true,
            'is_blocked' => false,
            'category_id' => null,
            'city' => 'Москва',
        ]);

        $executor = User::updateOrCreate(['login' => 'executor'], [
            'surname' => 'Петров',
            'name' => 'Пётр',
            'patronymic' => 'Сергеевич',
            'email' => 'executor@example.com',
            'phone' => '79994445566',
            'password' => 'executor123',
            'role_id' => $roles['executor']->id,
            'rules_accepted' => true,
            'is_blocked' => false,
            'organization_name' => 'Мастер Ремонт',
            'city' => 'Москва',
            'category_id' => $firstCategory?->id,
        ]);

        $profile = Profile::firstOrCreate(['user_id' => $executor->id], [
            'description' => 'Выполняем ремонтные и отделочные работы. Работаем аккуратно, соблюдаем сроки.',
            'moderation_status' => 'approved',
        ]);
        if (!$profile->description) {
            $profile->description = 'Выполняем ремонтные и отделочные работы.';
            $profile->moderation_status = 'approved';
            $profile->save();
        }

        if ($firstServiceType) {
            Service::firstOrCreate([
                'executor_id' => $executor->id,
                'service_type_id' => $firstServiceType->id,
            ], [
                'description' => 'Качественное выполнение работ с предварительной оценкой объёма.',
                'min_price' => 1500,
                'unit' => 'услуга',
                'is_active' => true,
                'moderation_status' => 'approved',
            ]);
        }

        $openStatus = Status::where('name', 'Открыта')->first();
        if ($firstCategory && $firstSubcategory && $openStatus) {
            Application::firstOrCreate([
                'customer_id' => $customer->id,
                'title' => 'Демонстрационная заявка на ремонт',
            ], [
                'category_id' => $firstCategory->id,
                'subcategory_id' => $firstSubcategory->id,
                'status_id' => $openStatus->id,
                'description' => 'Нужно оценить объём работ и предложить стоимость выполнения.',
                'city' => 'Москва',
                'address' => 'Адрес согласуем с исполнителем',
                'budget_min' => 10000,
                'budget_max' => 30000,
                'is_blocked' => false,
            ]);
        }
    }
}
