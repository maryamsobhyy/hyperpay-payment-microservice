<?php

namespace App\Helpers;

class UserReferenceParser
{
    public static function extractTenantId(string $reference): ?int
    {
        $reference = trim($reference);
        if ($reference === '' || strlen($reference) > 191) {
            return null;
        }

        if (preg_match('/^tenant_(\d+)(?:_user_\d+)?$/', $reference, $matches) !== 1) {
            return null;
        }

        return (int) $matches[1];
    }

    public static function extractUserId(string $reference): ?int
    {
        $reference = trim($reference);
        if ($reference === '' || strlen($reference) > 191) {
            return null;
        }

        if (preg_match('/^tenant_\d+_user_(\d+)$/', $reference, $matches) !== 1) {
            return null;
        }

        return (int) $matches[1];
    }

    public static function fromTenant(int $tenantId): string
    {
        return 'tenant_' . $tenantId;
    }

    public static function fromTenantAndUser(int $tenantId, int $userId): string
    {
        return 'tenant_' . $tenantId . '_user_' . $userId;
    }
}

