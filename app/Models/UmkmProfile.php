<?php

namespace App\Models;

use App\Core\Database;

class UmkmProfile
{
    public static function findByUser(int $userId): ?array
    {
        $db = Database::getInstance();
        $profile = $db->fetch("SELECT * FROM umkm_profiles WHERE user_id = ?", [$userId]);

        if (!$profile) {
            $db->insert('umkm_profiles', [
                'user_id'    => $userId,
                'nama_usaha' => 'Warung Saya',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
            $profile = $db->fetch("SELECT * FROM umkm_profiles WHERE user_id = ?", [$userId]);
        }

        return $profile;
    }

    public static function update(int $userId, array $data): int
    {
        $db = Database::getInstance();
        $updateData = [];
        $allowed = ['nama_usaha', 'alamat', 'no_telepon', 'deskripsi', 'foto'];

        foreach ($allowed as $field) {
            if (array_key_exists($field, $data)) {
                $updateData[$field] = $data[$field];
            }
        }

        if (empty($updateData)) {
            return 0;
        }

        $updateData['updated_at'] = date('Y-m-d H:i:s');
        return $db->update('umkm_profiles', $updateData, 'user_id = ?', [$userId]);
    }

    public static function updateFoto(int $userId, ?string $filename): int
    {
        $db = Database::getInstance();
        return $db->update('umkm_profiles', [
            'foto'       => $filename,
            'updated_at' => date('Y-m-d H:i:s'),
        ], 'user_id = ?', [$userId]);
    }
}
