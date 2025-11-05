<?php

namespace App\Entity;

use App\Repository\CustomerRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: CustomerRepository::class)]
class Customer
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private string $fullName = '';

    #[ORM\Column(length: 255, unique: true)]
    private string $email = '';

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $phoneNumber = null;

    #[ORM\Column]
    private \DateTimeImmutable $registeredDate;

    #[ORM\Column]
    private int $totalOrders = 0;

    #[ORM\Column]
    private float $totalSpent = 0.0;

    #[ORM\Column(length: 50)]
    private string $status = 'active';

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $shippingAddress = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $billingAddress = null;

    #[ORM\Column(length: 1000, nullable: true)]
    private ?string $notes = null;

    public function __construct()
    {
        $this->registeredDate = new \DateTimeImmutable();
    }

    // Add getters and setters
}
