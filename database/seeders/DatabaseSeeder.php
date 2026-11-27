<?php
 
namespace Database\Seeders;
 
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
 
class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admins = [
            [
                "id_user"  => "UA001",
                "nama"     => "Administrator",
                "email"    => "admin@gmail.com",
                "password" => bcrypt("admin123"),
                "role"     => "1",
                "status"   => 1,
                "hp"       => "0812345678901",
            ],
            [
                "nama"     => "Akbar Achmad Budiman",
                "email"    => "akbar.19230934@admin.com",
                "password" => bcrypt("19230934"),
                "role"     => "0",
                "status"   => 1,
                "hp"       => "089513506825",
            ],
            [
                "nama"     => "Rindiani Lutfia Romil",
                "email"    => "rindiani.19231074@admin.com",
                "password" => bcrypt("19231074"),
                "role"     => "0",
                "status"   => 1,
                "hp"       => "0895600781495",
            ],
            [
                "nama"     => "Elinda Auliya Rahmawati",
                "email"    => "elinda.19231077@admin.com",
                "password" => bcrypt("19231077"),
                "role"     => "0",
                "status"   => 1,
                "hp"       => "081776960532",
            ],
            [
                "nama"     => "Anggi Calvin Hutagalung",
                "email"    => "anggi.19231100@admin.com",
                "password" => bcrypt("19231100"),
                "role"     => "0",
                "status"   => 1,
                "hp"       => "081381805027",
            ],
            [
                "nama"     => "Muhammad Riza Sukmirat",
                "email"    => "riza.19230894@admin.com",
                "password" => bcrypt("19230894"),
                "role"     => "0",
                "status"   => 1,
                "hp"       => "081389820178",
            ],
        ];

        foreach ($admins as $admin) {
            User::updateOrCreate(
                ["email" => $admin["email"]],
                $admin
            );
        }

        // Seeder Akun Customer
        $customers = [
            [
                'user' => [
                    'nama'     => 'Customer SIMORA',
                    'email'    => 'customer@gmail.com',
                    'password' => bcrypt('customer123'),
                    'role'     => '2',
                    'status'   => 1,
                    'hp'       => '081234567890',
                ],
                'detail' => [
                    'alamat'   => 'Jl. Menteng Raya No. 45, Menteng, Jakarta Pusat',
                    'kode_pos' => '10310',
                ],
            ],
            [
                'user' => [
                    'nama'     => 'Costumer Menteng',
                    'email'    => 'costumer321@gmail.com',
                    'password' => bcrypt('costumer321'),
                    'role'     => '2',
                    'status'   => 1,
                    'hp'       => '081389820178',
                ],
                'detail' => [
                    'alamat'   => 'Jl. Percetakan Negara No. 10, Jakarta Pusat',
                    'kode_pos' => '10570',
                ],
            ],
        ];

        foreach ($customers as $c) {
            $user = User::updateOrCreate(
                ['email' => $c['user']['email']],
                $c['user']
            );

            $custRecord = \App\Models\Customer::where('id_user', $user->id_user)->first();
            if (!$custRecord) {
                $firstName = explode(' ', $user->nama)[0];
                \App\Models\Customer::create([
                    'id_customer' => \App\Models\Customer::generateCustomerId($firstName),
                    'id_user'     => $user->id_user,
                    'alamat'      => $c['detail']['alamat'],
                    'kode_pos'    => $c['detail']['kode_pos'],
                ]);
            } else {
                $custRecord->update([
                    'alamat'   => $c['detail']['alamat'],
                    'kode_pos' => $c['detail']['kode_pos'],
                ]);
            }
        }
    }
}