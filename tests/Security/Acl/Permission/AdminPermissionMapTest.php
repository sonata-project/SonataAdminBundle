<?php

declare(strict_types=1);

/*
 * This file is part of the Sonata Project package.
 *
 * (c) Thomas Rabaix <thomas.rabaix@sonata-project.org>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Sonata\AdminBundle\Tests\Security\Acl\Permission;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Sonata\AdminBundle\Security\Acl\Permission\AdminPermissionMap;
use Sonata\AdminBundle\Security\Acl\Permission\MaskBuilder;

final class AdminPermissionMapTest extends TestCase
{
    private AdminPermissionMap $permissionMap;

    protected function setUp(): void
    {
        $this->permissionMap = new AdminPermissionMap();
    }

    public function testGetMaskReturnsAnArrayOfMasks(): void
    {
        $reflection = new \ReflectionClass(AdminPermissionMap::class);
        foreach ($reflection->getConstants() as $permission) {
            static::assertIsString($permission);

            $masks = $this->permissionMap->getMasks(
                $permission,
                new \stdClass()
            );

            static::assertIsArray($masks);

            foreach ($masks as $mask) {
                static::assertIsString(MaskBuilder::getCode($mask));
            }
        }
    }

    public function testGetMaskReturnsTheMasksThatGrantThePermission(): void
    {
        static::assertSame([
            MaskBuilder::MASK_EDIT,
            MaskBuilder::MASK_OPERATOR,
            MaskBuilder::MASK_MASTER,
            MaskBuilder::MASK_OWNER,
        ], $this->permissionMap->getMasks(AdminPermissionMap::PERMISSION_EDIT, new \stdClass()));

        static::assertSame([
            MaskBuilder::MASK_OWNER,
        ], $this->permissionMap->getMasks(AdminPermissionMap::PERMISSION_OWNER, new \stdClass()));
    }

    public function testGetMaskReturnsNullIfPermissionIsNotSupported(): void
    {
        static::assertNull($this->permissionMap->getMasks(
            'unknown permission',
            new \stdClass()
        ));
    }

    /**
     * @phpstan-return iterable<array{bool, string}>
     */
    public static function provideContainsReturnsABooleanCases(): iterable
    {
        yield [true, AdminPermissionMap::PERMISSION_VIEW];
        yield [true, AdminPermissionMap::PERMISSION_EDIT];
        yield [true, AdminPermissionMap::PERMISSION_HISTORY];
        yield [true, AdminPermissionMap::PERMISSION_CREATE];
        yield [true, AdminPermissionMap::PERMISSION_DELETE];
        yield [true, AdminPermissionMap::PERMISSION_UNDELETE];
        yield [true, AdminPermissionMap::PERMISSION_LIST];
        yield [true, AdminPermissionMap::PERMISSION_EXPORT];
        yield [true, AdminPermissionMap::PERMISSION_OPERATOR];
        yield [true, AdminPermissionMap::PERMISSION_MASTER];
        yield [true, AdminPermissionMap::PERMISSION_OWNER];
        yield [false, 'unknown permission'];
    }

    #[DataProvider('provideContainsReturnsABooleanCases')]
    public function testContainsReturnsABoolean(bool $expectedResult, string $permission): void
    {
        static::assertSame($expectedResult, $this->permissionMap->contains($permission));
    }
}
