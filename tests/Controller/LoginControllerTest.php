<?php

/**
 * KYG Framework for Business.
 *
 * @category   Controller Test
 *
 * @version    1.0.0
 *
 * @copyright  Copyright (c) Kataev Yaroslav
 * @license    GNU General Public License version 3 or later, see LICENSE
 */
declare(strict_types=1);

namespace App\Tests\Controller;

use App\Modules\Users\Entity\User;
use App\Modules\Users\Repository\UserRepository;
use Doctrine\ORM\EntityManager;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

final class LoginControllerTest extends WebTestCase
{
    private KernelBrowser $client;

    private EntityManager $em;

    private UserPasswordHasherInterface $passwordHasher;

    private UserRepository $userRepository;

    #[\Override]
    protected function setUp(): void
    {
        $this->client = self::createClient();
        $container = self::getContainer();
        $this->em = $container->get('doctrine')->getManager();
        $this->userRepository = $container->get(UserRepository::class);

        // Remove any existing users from the test database
        foreach ($this->userRepository->findAll() as $user) {
            $this->em->remove($user);
        }

        $this->em->flush();

        // Create a User fixture
        $this->passwordHasher = $container->get('security.user_password_hasher');

        $user = new User();
        $user->setEmail('email@example.com');
        $user->setUsername('username');
        $user->setPassword($this->passwordHasher->hashPassword($user, 'password'));

        $this->em->persist($user);
        $this->em->flush();
    }

    public function testLogin(): void
    {
        // Denied - Can't login with invalid email address.
        $this->client->request('GET', '/app/login');
        self::assertResponseIsSuccessful();

        $this->client->submitForm('Sign in', [
            '_email' => 'doesNotExist@example.com',
            '_username' => 'doesNotExist@example.com',
            '_password' => 'password',
        ]);

        self::assertResponseRedirects('/app/login');
        $this->client->followRedirect();

        // Ensure we do not reveal if the user exists or not.
        self::assertSelectorTextContains('.alert-danger', 'Invalid credentials.');

        // Denied - Can't login with invalid password.
        $this->client->request('GET', '/app/login');
        self::assertResponseIsSuccessful();

        $this->client->submitForm('Sign in', [
            '_email' => 'email@example.com',
            '_username' => 'email@example.com',
            '_password' => 'bad-password',
        ]);

        self::assertResponseRedirects('/app/login');
        $this->client->followRedirect();

        // Ensure we do not reveal the user exists but the password is wrong.
        self::assertSelectorTextContains('.alert-danger', 'Invalid credentials.');

        // Success - Login with valid credentials is allowed.
        $this->client->submitForm('Sign in', [
            '_email' => 'email@example.com',
            '_username' => 'email@example.com',
            '_password' => 'password',
        ]);

        self::assertResponseRedirects('/app');
        $this->client->followRedirect();

        self::assertSelectorNotExists('.alert-danger');
    }
}
