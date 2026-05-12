<?php

namespace Tests\Unit;

use App\Helpers\UserReferenceParser;
use PHPUnit\Framework\TestCase;

class UserReferenceParserTest extends TestCase
{
    public function test_it_extracts_tenant_and_user_ids(): void
    {
        $this->assertSame(5, UserReferenceParser::extractTenantId('tenant_5_user_12'));
        $this->assertSame(12, UserReferenceParser::extractUserId('tenant_5_user_12'));
    }

    public function test_it_handles_tenant_only_reference(): void
    {
        $this->assertSame(7, UserReferenceParser::extractTenantId('tenant_7'));
        $this->assertNull(UserReferenceParser::extractUserId('tenant_7'));
    }

    public function test_it_returns_null_for_invalid_reference(): void
    {
        $this->assertNull(UserReferenceParser::extractTenantId('invalid'));
        $this->assertNull(UserReferenceParser::extractUserId('tenant_a_user_1'));
        $this->assertNull(UserReferenceParser::extractTenantId(''));
    }
}

