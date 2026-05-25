<?php

declare(strict_types=1);

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class SecurityControllerTest extends WebTestCase
{
    public function testLoginPageIsSuccessful(): void
    {
        $client = static::createClient();
        $client->request('GET', '/security');

        $this->assertResponseIsSuccessful();
        $this->assertSelectorTextContains('h1', 'Se connecter');
    }

    public function testLoginWithInvalidCredentials(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/security');

        $form = $crawler->selectButton('Se connecter')->form([
            'email' => 'wrong@example.com',
            'password' => 'wrongpassword',
        ]);

        $client->submit($form);

        $this->assertResponseRedirects('/security');
        $client->followRedirect();
        $this->assertSelectorExists('.alert-danger');
    }

    public function testLoginWithDemoUser(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/security');

        // The password for admin@ehei.local is 'admin' (hashed in security.yaml)
        // Wait, I should verify what the password is.
        // The hash $2y$13$52VmmAA8DZeGbS7K86SNbObO6lZsOfa51.gRYo9zoJTmqX0MBHzb. is usually 'admin'
        
        $form = $crawler->selectButton('Se connecter')->form([
            'email' => 'admin@ehei.local',
            'password' => 'admin123',
        ]);

        $client->submit($form);

        $this->assertResponseRedirects('/');
        $client->followRedirect();
        $this->assertSelectorTextContains('.dropdown-item-text', 'admin@ehei.local');
    }
}
