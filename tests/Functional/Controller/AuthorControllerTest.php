<?php

namespace App\Tests\Functional\Controller;

use App\Entity\Author;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class AuthorControllerTest extends WebTestCase
{
    private function getEntityManager(): EntityManagerInterface
    {
        return static::getContainer()->get('doctrine')->getManager();
    }

    private function cleanDatabase(): void
    {
        $entityManager = $this->getEntityManager();
        $entityManager->createQuery('DELETE FROM App\Entity\Book')->execute();
        $entityManager->createQuery('DELETE FROM App\Entity\Author')->execute();
    }

    /**
     * Test de récupération de la liste des auteurs (GET /api/authors)
     */
    public function testGetAuthorsCollection(): void
    {
        $client = static::createClient();
        $this->cleanDatabase();
        $this->createTestAuthors();

        $client->request('GET', '/api/authors');

        $this->assertResponseIsSuccessful();
        $this->assertResponseHeaderSame('content-type', 'application/ld+json; charset=utf-8');

        $response = json_decode($client->getResponse()->getContent(), true);
        $this->assertIsArray($response);
    }

    /**
     * Test de récupération d'un auteur spécifique (GET /api/authors/{id})
     */
    public function testGetAuthorItem(): void
    {
        $client = static::createClient();
        $this->cleanDatabase();
        $author = $this->createTestAuthors()[0];

        $client->request('GET', '/api/authors/' . $author->getId());

        $this->assertResponseIsSuccessful();
        $response = json_decode($client->getResponse()->getContent(), true);
        $this->assertEquals('Antoine', $response['firstName']);
        $this->assertEquals('de Saint-Exupéry', $response['lastName']);
    }

    /**
     * Test de création d'un auteur (POST /api/authors)
     */
    public function testCreateAuthor(): void
    {
        $client = static::createClient();
        $this->cleanDatabase();

        $authorData = [
            'firstName' => 'Victor',
            'lastName' => 'Hugo',
            'country' => 'France'
        ];

        $client->request('POST', '/api/authors', [], [], [
            'CONTENT_TYPE' => 'application/ld+json',
        ], json_encode($authorData));

        $this->assertResponseStatusCodeSame(201);
        $response = json_decode($client->getResponse()->getContent(), true);
        $this->assertEquals('Victor', $response['firstName']);
        $this->assertEquals('Hugo', $response['lastName']);
    }

    /**
     * Test de mise à jour d'un auteur (PUT /api/authors/{id})
     */
    public function testUpdateAuthor(): void
    {
        $client = static::createClient();
        $this->cleanDatabase();
        $author = $this->createTestAuthors()[0];

        $updatedData = [
            'firstName' => 'Antoine',
            'lastName' => 'de Saint-Exupéry',
            'country' => 'France (mise à jour)'
        ];

        $client->request('PUT', '/api/authors/' . $author->getId(), [], [], [
            'CONTENT_TYPE' => 'application/ld+json',
        ], json_encode($updatedData));

        $this->assertResponseIsSuccessful();
        $response = json_decode($client->getResponse()->getContent(), true);
        $this->assertEquals('France (mise à jour)', $response['country']);
    }

    /**
     * Test de suppression d'un auteur (DELETE /api/authors/{id})
     */
    public function testDeleteAuthor(): void
    {
        $client = static::createClient();
        $this->cleanDatabase();
        $author = $this->createTestAuthors()[0];
        $authorId = $author->getId();

        $client->request('DELETE', '/api/authors/' . $authorId);

        $this->assertResponseStatusCodeSame(204);

        // Vérifier que l'auteur a été supprimé
        $client->request('GET', '/api/authors/' . $authorId);
        $this->assertResponseStatusCodeSame(404);
    }

    /**
     * Méthode utilitaire pour créer des auteurs de test
     */
    private function createTestAuthors(): array
    {
        $author1 = new Author();
        $author1->setFirstName('Antoine');
        $author1->setLastName('de Saint-Exupéry');
        $author1->setCountry('France');
        // SUPPRIMÉ : $author1->setAge(44);

        $author2 = new Author();
        $author2->setFirstName('Albert');
        $author2->setLastName('Camus');
        $author2->setCountry('France');
        // SUPPRIMÉ : $author2->setAge(46);

        $entityManager = $this->getEntityManager();
        $entityManager->persist($author1);
        $entityManager->persist($author2);
        $entityManager->flush();

        return [$author1, $author2];
    }
}