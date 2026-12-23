<?php

/**
 * KYG Framework for Business.
 *
 * @category   Event Subscriber
 *
 * @version    1.0.0
 *
 * @copyright  Copyright (c) Kataev Yaroslav
 * @license    GNU General Public License version 3 or later, see LICENSE
 */
declare(strict_types=1);

namespace App\Modules\Users\EventSubscriber;

use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\Security\Http\Event\LoginSuccessEvent;

/**
 * Stores the locale of the user in the session after the
 * login. This can be used by the LocaleSubscriber afterwards.
 */
final readonly class UserLocaleEventSubscriber
{
    public function __construct(private RequestStack $requestStack)
    {
    }

    #[AsEventListener(event: LoginSuccessEvent::class)]
    public function onLoginSuccess(LoginSuccessEvent $event): void
    {
        $user = $event->getUser();

        if (null !== $user->getLocale()) { // @phpstan-ignore method.notFound
            $this->requestStack->getSession()->set('_locale', $user->getLocale()); // @phpstan-ignore method.notFound
        }
    }
}
