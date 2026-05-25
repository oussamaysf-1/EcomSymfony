<?php

declare(strict_types=1);

namespace App\Tests\Controller;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class RegistrationControllerTest extends WebTestCase
{
    public function testRegistrationPageIsSuccessful(): void
    {
        $client = static::createClient();
        $client->request('GET', '/register');

        $this->assertResponseIsSuccessful();
        $this->assertSelectorTextContains('h1', 'Inscription');
    }

    public function testRegistrationSuccessfullyCreatesUser(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/register');

        $email = 'newuser_' . uniqid() . '@example.com';
        $form = $crawler->selectButton('S\'inscrire')->form([
            'registration_form[email]' => $email,
            'registration_form[plainPassword][first]' => 'newpassword123',
            'registration_form[plainPassword][second]' => 'newpassword123',
        ]);

        $client->submit($form);

        // Should redirect to login page (/security)
        $this->assertResponseRedirects('/security');

        // Check that user was created in the test database
        $entityManager = static::getContainer()->get(EntityManagerInterface::class);
        $user = $entityManager->getRepository(User::class)->findOneBy(['email' => $email]);

        $this->assertNotNull($user);
        $this->assertSame($email, $user->getEmail());
    }
}
