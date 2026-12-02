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

namespace Sonata\AdminBundle\Tests\Functional\Controller;

use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * A child that belongs to another parent is answered like a child that doesn't exist.
 */
final class ParentMismatchNotFoundTest extends WebTestCase
{
    protected function tearDown(): void
    {
        restore_exception_handler();

        parent::tearDown();
    }

    #[DataProvider('provideChildOfAnotherParentIsNotFoundCases')]
    public function testChildOfAnotherParentIsNotFound(string $url): void
    {
        $client = static::createClient();
        $client->request(Request::METHOD_GET, $url);

        static::assertSame(Response::HTTP_NOT_FOUND, $client->getResponse()->getStatusCode());
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function provideChildOfAnotherParentIsNotFoundCases(): iterable
    {
        yield 'show of a child of another parent' => ['/admin/tests/app/foo/test_id/bar/orphan/show'];
        yield 'edit of a child of another parent' => ['/admin/tests/app/foo/test_id/bar/orphan/edit'];
        yield 'show of a child that does not exist' => ['/admin/tests/app/foo/test_id/bar/does-not-exist/show'];
    }
}
