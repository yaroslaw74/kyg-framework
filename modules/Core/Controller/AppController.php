<?php

/**
 * KYG Framework for Business.
 *
 * @category   Controller
 *
 * @version    1.0.0
 *
 * @copyright  Copyright (c) Kataev Yaroslav
 * @license    GNU General Public License version 3 or later, see LICENSE
 */
declare(strict_types=1);

namespace App\Modules\Core\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class AppController extends AbstractController
{
    #[Route(path: '/app', name: 'app', methods: ['GET'])]
    public function index(): RedirectResponse
    {
        return $this->redirectToRoute('app_home');
    }

    #[Route(path: '/app/home', name: 'app_home', methods: ['GET'])]
    public function home(): Response
    {
        return $this->render('@Core/app/home.html.twig', []);
    }
}
