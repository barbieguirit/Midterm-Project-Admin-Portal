<?php

namespace App\Controller;

use App\Entity\Customer;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/customer')]
class CustomerController extends AbstractController
{
    #[Route('/', name: 'app_customer_index', methods: ['GET'])]
    public function index(EntityManagerInterface $entityManager): Response
    {
        $customers = $entityManager->getRepository(Customer::class)->findAll();
        
        // Calculate statistics
        $totalCustomers = count($customers);
        $totalSpent = array_sum(array_map(fn($c) => $c->getTotalSpent(), $customers));
        $activeCustomers = count(array_filter($customers, fn($c) => $c->getStatus() === 'active'));
        
        return $this->render('customer/index.html.twig', [
            'customers' => $customers,
            'stats' => [
                'total' => $totalCustomers,
                'active' => $activeCustomers,
                'totalSpent' => $totalSpent,
            ]
        ]);
    }

    #[Route('/{id}', name: 'app_customer_show', methods: ['GET'])]
    public function show(Customer $customer): Response
    {
        return $this->render('customer/show.html.twig', [
            'customer' => $customer
        ]);
    }
}
