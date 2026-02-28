<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\UserAiKey;
use App\Models\Setting;

class ReplicateApiKeySeeder extends Seeder
{
    /**
     * Replicate API token'ı .env'den alıp veritabanına yazar:
     * - Setting (replicate_api_token) sistem geneli kullanım için
     * - UserAiKey: "onur akkal" kullanıcısına otomatik atanır (provider_name: replicate)
     *
     * Kullanım: .env içine REPLICATE_API_TOKEN=r8_xxx ekleyin, sonra:
     *   php artisan db:seed --class=ReplicateApiKeySeeder
     */
    public function run()
    {
        $token = env('REPLICATE_API_TOKEN', '');
        $token = is_string($token) ? trim($token) : '';

        if ($token === '') {
            $this->command->warn('REPLICATE_API_TOKEN .env içinde tanımlı değil. Atlanıyor.');
            return;
        }

        // Sistem ayarı (opsiyonel: admin/sistem tarafında Replicate kullanımı için)
        Setting::updateOrCreate(
            ['key' => 'replicate_api_token'],
            ['value' => $token, 'group' => 'ai']
        );
        $this->command->info('Setting: replicate_api_token güncellendi.');

        // Onur Akkal kullanıcısını bul (isim veya e-posta ile)
        $user = User::whereRaw('LOWER(name) LIKE ?', ['%onur%'])
            ->whereRaw('LOWER(name) LIKE ?', ['%akkal%'])
            ->first();

        if (!$user) {
            $user = User::whereRaw('LOWER(email) LIKE ?', ['%onur%'])->first();
        }
        if (!$user) {
            $user = User::whereRaw('LOWER(email) LIKE ?', ['%akkal%'])->first();
        }

        if ($user) {
            UserAiKey::updateOrCreate(
                [
                    'user_id'       => $user->id,
                    'provider_name' => 'replicate',
                ],
                [
                    'api_key'   => $token,
                    'is_active' => true,
                    'label'     => 'Replicate (nano-banana-pro / imagen-3)',
                ]
            );
            $this->command->info("Replicate API anahtarı kullanıcıya atandı: {$user->name} ({$user->email}).");
        } else {
            $this->command->warn('"onur akkal" kullanıcısı bulunamadı. Replicate anahtarı sadece sistem ayarına yazıldı.');
        }
    }
}
