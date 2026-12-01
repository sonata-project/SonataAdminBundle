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

namespace Sonata\AdminBundle\ArgumentResolver;

use Sonata\AdminBundle\Admin\AdminInterface;
use Sonata\AdminBundle\Request\AdminFetcherInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\ControllerMetadata\ArgumentMetadata;

final class AdminValueResolver implements CompatibleValueResolverInterface
{
    public function __construct(
        private AdminFetcherInterface $adminFetcher,
    ) {
    }

    // TODO: Deprecate this method when dropping support of Symfony < 6.2
    public function supports(Request $request, ArgumentMetadata $argument): bool
    {
        $type = $argument->getType();

        if (null === $type) {
            return false;
        }

        if (AdminInterface::class !== $type && !is_subclass_of($type, AdminInterface::class)) {
            return false;
        }

        if (!$this->hasAdminCodeAttribute($request)) {
            return false;
        }

        try {
            $admin = $this->adminFetcher->get($request);
        } catch (\InvalidArgumentException) {
            return false;
        }

        return is_a($admin, $type);
    }

    /**
     * @return iterable<AdminInterface<object>>
     */
    public function resolve(Request $request, ArgumentMetadata $argument): iterable
    {
        $type = $argument->getType();

        if (null === $type) {
            return [];
        }

        if (AdminInterface::class !== $type && !is_subclass_of($type, AdminInterface::class)) {
            return [];
        }

        if (!$this->hasAdminCodeAttribute($request)) {
            return [];
        }

        try {
            $admin = $this->adminFetcher->get($request);
        } catch (\InvalidArgumentException) {
            return [];
        }

        return is_a($admin, $type) ? [$admin] : [];
    }

    /**
     * The admin code has to come from the route defaults (or the attributes of a rendered controller).
     * The admin fetcher also reads it from the query string and the request body, which the helper
     * routes need, but here it would let the request choose the admin passed to any controller.
     */
    private function hasAdminCodeAttribute(Request $request): bool
    {
        return \is_string($request->attributes->get('_sonata_admin'));
    }
}
