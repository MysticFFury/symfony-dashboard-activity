<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/orders')]
final class OrderController extends AbstractController
{
    #[Route('', name: 'app_order_index', methods: ['GET'])]
    public function index(): Response
    {
        // Example orders list
        $orders = [
            ['id' => 123, 'customer' => 'John Ralf', 'status' => 'Pending', 'total' => '₱15,000', 'date' => 'Oct 10, 2025'],
            ['id' => 124, 'customer' => 'John Paul', 'status' => 'Completed', 'total' => '₱8,500', 'date' => 'Oct 9, 2025'],
        ];

        return $this->render('order/index.html.twig', [
            'orders' => $orders,
        ]);
    }

    #[Route('/{id}', name: 'app_order_view', methods: ['GET'])]
    public function view(int $id): Response
    {
        // Example data — normally this would come from your database
        $order = [
            'id' => $id,
            'customer' => 'John Ralf',
            'status' => 'Pending',
            'total' => '₱15,000',
            'date' => 'Oct 10, 2025',
            'items' => [
                ['name' => 'Gaming Motherboard', 'price' => '₱7,000'],
                ['name' => 'Intel Core i7 Processor', 'price' => '₱5,000'],
                ['name' => '16GB DDR4 RAM', 'price' => '₱3,000'],
            ]
        ];

        return $this->render('order/view.html.twig', [
            'order' => $order,
        ]);
    }
}
