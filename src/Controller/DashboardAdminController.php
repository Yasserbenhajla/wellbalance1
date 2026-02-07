<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class DashboardAdminController extends AbstractController
{
    #[Route('/admin_dashboard', name: 'admin_dashboard')]
    public function index(): Response
    {
        return $this->render('backend/admin/dashboardadmin.html.twig');
    }

    #[Route('/myprofile', name: 'admin_profile')]
    public function profile(): Response
    {
        return $this->render('backend/admin/profile.html.twig');
    }

    #[Route('/seconnecter', name: 'app_login')]
    public function login(): Response
    {
        return $this->render('backend/admin/login.html.twig');
    }

    #[Route('/sedeconnecter', name: 'app_logout_admin')]
    public function logout(): Response
    {
        return $this->render('backend/admin/logout.html.twig');
    }
}