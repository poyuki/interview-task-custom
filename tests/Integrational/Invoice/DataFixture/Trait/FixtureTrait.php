<?php

declare(strict_types=1);

namespace App\Tests\Integrational\Invoice\DataFixture\Trait;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\Executor\ORMExecutor;
use Doctrine\Common\DataFixtures\Loader;
use Doctrine\Common\DataFixtures\Purger\ORMPurger;
use Doctrine\ORM\EntityManagerInterface;

trait FixtureTrait
{
    private EntityManagerInterface $entityManager;

    private function loadFixtures(array $fixtures): void
    {
        $loader = new Loader();
        foreach ($fixtures as $fixtureClass) {
            if (is_object($fixtureClass) && is_subclass_of($fixtureClass, Fixture::class)) {
                $loader->addFixture($fixtureClass);
            } else {
                $loader->addFixture(new $fixtureClass());
            }
        }

        $purger = new ORMPurger($this->entityManager);
        $executor = new ORMExecutor($this->entityManager, $purger);

        $executor->purge(); // Clean the DB
        $executor->execute($loader->getFixtures(), true); // Load the fixtures
    }

    private function getFixtureUuid(string $customerName): string
    {
        $result = $this->entityManager->getConnection()->createQueryBuilder()
            ->select('id')
            ->from('invoices')
            ->where('customer_name = :customerName')
            ->setParameter('customerName', $customerName)
            ->executeQuery();
        return $result->fetchAssociative()['id'];
    }
}
