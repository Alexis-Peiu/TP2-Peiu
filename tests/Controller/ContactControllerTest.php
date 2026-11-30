<?php
namespace App\Tests\Controller;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
class ContactControllerTest extends WebTestCase
{
    public function testContactFormDisplay(): void
    {
        $client = static::createClient();
        $client->request('GET', '/');
        $this->assertResponseIsSuccessful();
        $this->assertSelectorTextContains('h1', 'Formulaire de contact');
    }
    public function testContactFormSubmission(): void
    {
        $client = static::createClient();
        $client->request('GET', '/');
        $client->submitForm('form_send', [
            'form[name]' => 'John Doe',
            'form[firstName]' => 'John',
            'form[message]' => 'Test message'
        ]);
        $this->assertResponseRedirects('/');
    }
}