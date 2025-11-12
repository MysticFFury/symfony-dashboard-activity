<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class DashboardController extends AbstractController
{
    #[Route('/dashboard', name: 'app_dashboard')]
    #[IsGranted('ROLE_USER')] 
    public function index(): Response
    {
        $user = $this->getUser();

        if (!$user) {
            return new Response('<h2>Access Denied</h2>', 403);
        }

        $roles = $user->getRoles();

        if (in_array('ROLE_ADMIN', $roles)) {
            $message = 'You are logged in as Admin. You have full access.';
        } elseif (in_array('ROLE_USER', $roles)) {
            $message = 'You are logged in as Regular User. Limited access granted.';
        } else {
            $message = 'Unknown role.';
        }

        return $this->render('dashboard/index.html.twig', [
            'username' => $user->getUserIdentifier(),
            'message' => $message,
        ]);
    }

   
}
