<?php

namespace App\Tests\Functional\Controller;

use App\Entity\Author;
use App\Entity\Book;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\HttpFoundation\Response;

class AuthorControllerTest extends WebTestCase
{
    private $client;
    private EntityManagerInterface $entityManager;

    protected function setUp(): void
    {
        $this->client = static::createClient();
        $this->entityManager = static::getContainer()->get('doctrine')->getManager();
        
        // Nettoyer la base de données avant chaque test
        $this->cleanDatabase();
    }

    protected function tearDown(): void
    {
        parent::tearDown();
        $this->entityManager->close();
        $this->entityManager = null;
    }

    private function cleanDatabase(): void
    {
        $this->entityManager->createQuery('DELETE FROM App\Entity\Book')->execute();
        $this->entityManager->createQuery('DELETE FROM App\Entity\Author')->execute();
    }

    /**
     * Test de récupération de la collection d'auteurs
     */
    public function testGetAuthorsCollection(): void
    {
        // Créer des auteurs de test
        $author1 = $this->createTestAuthor('Victor', 'Hugo', 'France');
        $author2 = $this->createTestAuthor('William', 'Shakespeare', 'Angleterre');

        // Requête GET sur la collection
        $this->client->request('GET', '/api/authors');

        $this->assertResponseIsSuccessful();
        $this->assertResponseHeaderSame('content-type', 'application/ld+json; charset=utf-8');

        $response = $this->client->getResponse();
        $data = json_decode($response->getContent(), true);

        $this->assertArrayHasKey('hydra:member', $data);
        $this->assertCount(2, $data['hydra:member']);
        
        // Vérifier que les auteurs sont présents
        $authorNames = array_map(function($author) {
            return $author['firstName'] . ' ' . $author['lastName'];
        }, $data['hydra:member']);
        
        $this->assertContains('Victor Hugo', $authorNames);
        $this->assertContains('William Shakespeare', $authorNames);
    }

    /**
     * Test de récupération d'un auteur spécifique
     */
    public function testGetAuthorItem(): void
    {
        $author = $this->createTestAuthor('George', 'Orwell', 'Royaume-Uni');

        $this->client->request('GET', '/api/authors/' . $author->getId());

        $this->assertResponseIsSuccessful();
        $this->assertResponseHeaderSame('content-type', 'application/ld+json; charset=utf-8');

        $response = $this->client->getResponse();
        $data = json_decode($response->getContent(), true);

        $this->assertEquals('George', $data['firstName']);
        $this->assertEquals('Orwell', $data['lastName']);
        $this->assertEquals('Royaume-Uni', $data['country']);
    }

    /**
     * Test de création d'un auteur
     */
    public function testCreateAuthor(): void
    {
        $authorData = [
            'firstName' => 'Jules',
            'lastName' => 'Verne',
            'country' => 'France'
        ];

        $this->client->request('POST', '/api/authors', [
            'headers' => ['Content-Type' => 'application/ld+json'],
            'json' => $authorData
        ]);

        $this->assertResponseStatusCodeSame(Response::HTTP_CREATED);
        $this->assertResponseHeaderSame('content-type', 'application/ld+json; charset=utf-8');

        $response = $this->client->getResponse();
        $data = json_decode($response->getContent(), true);

        $this->assertEquals('Jules', $data['firstName']);
        $this->assertEquals('Verne', $data['lastName']);
        $this->assertEquals('France', $data['country']);
        $this->assertNotNull($data['id']);

        // Vérifier en base de données
        $authorInDb = $this->entityManager->getRepository(Author::class)->find($data['id']);
        $this->assertNotNull($authorInDb);
        $this->assertEquals('Jules', $authorInDb->getFirstName());
    }

    /**
     * Test de mise à jour d'un auteur
     */
    public function testUpdateAuthor(): void
    {
        $author = $this->createTestAuthor('Alexandre', 'Dumas', 'France');

        $updatedData = [
            'firstName' => 'Alexandre',
            'lastName' => 'Dumas',
            'country' => 'France (XIXe siècle)'
        ];

        $this->client->request('PUT', '/api/authors/' . $author->getId(), [
            'headers' => ['Content-Type' => 'application/ld+json'],
            'json' => $updatedData
        ]);

        $this->assertResponseIsSuccessful();

        $response = $this->client->getResponse();
        $data = json_decode($response->getContent(), true);

        $this->assertEquals('France (XIXe siècle)', $data['country']);

        // Vérifier en base de données
        $this->entityManager->refresh($author);
        $this->assertEquals('France (XIXe siècle)', $author->getCountry());
    }

    /**
     * Test de suppression d'un auteur
     */
    public function testDeleteAuthor(): void
    {
        $author = $this->createTestAuthor('Émile', 'Zola', 'France');
        $authorId = $author->getId();

        $this->client->request('DELETE', '/api/authors/' . $authorId);

        $this->assertResponseStatusCodeSame(Response::HTTP_NO_CONTENT);

        // Vérifier que l'auteur n'existe plus en base
        $deletedAuthor = $this->entityManager->getRepository(Author::class)->find($authorId);
        $this->assertNull($deletedAuthor);
    }

    /**
     * Test de récupération d'un auteur inexistant
     */
    public function testGetNonExistentAuthor(): void
    {
        $this->client->request('GET', '/api/authors/999');

        $this->assertResponseStatusCodeSame(Response::HTTP_NOT_FOUND);
    }

    /**
     * Test de création d'un auteur avec des données invalides
     */
    public function testCreateAuthorWithInvalidData(): void
    {
        $invalidData = [
            'firstName' => '', // Champ vide
            'lastName' => 'Test',
            'country' => 'France'
        ];

        $this->client->request('POST', '/api/authors', [
            'headers' => ['Content-Type' => 'application/ld+json'],
            'json' => $invalidData
        ]);

        $this->assertResponseStatusCodeSame(Response::HTTP_UNPROCESSABLE_ENTITY);
    }

    /**
     * Test de création d'un auteur avec des champs manquants
     */
    public function testCreateAuthorWithMissingFields(): void
    {
        $incompleteData = [
            'firstName' => 'Marcel'
            // lastName et country manquants
        ];

        $this->client->request('POST', '/api/authors', [
            'headers' => ['Content-Type' => 'application/ld+json'],
            'json' => $incompleteData
        ]);

        $this->assertResponseStatusCodeSame(Response::HTTP_BAD_REQUEST);
    }

    /**
     * Test d'un auteur avec des livres associés
     */
    public function testAuthorWithBooks(): void
    {
        // Créer un auteur
        $author = $this->createTestAuthor('Antoine', 'de Saint-Exupéry', 'France');

        // Créer un livre associé
        $book = new Book();
        $book->setTitle('Le Petit Prince');
        $book->setDescription('Un conte philosophique...');
        $book->setPages(96);
        $book->setImage('petit-prince.jpg');
        $book->setAuthor($author);

        $this->entityManager->persist($book);
        $this->entityManager->flush();

        // Récupérer l'auteur via l'API
        $this->client->request('GET', '/api/authors/' . $author->getId());

        $this->assertResponseIsSuccessful();

        $response = $this->client->getResponse();
        $data = json_decode($response->getContent(), true);

        $this->assertEquals('Antoine', $data['firstName']);
        $this->assertEquals('de Saint-Exupéry', $data['lastName']);
        $this->assertArrayHasKey('book', $data);
    }

    /**
     * Méthode utilitaire pour créer un auteur de test
     */
    private function createTestAuthor(string $firstName, string $lastName, string $country): Author
    {
        $author = new Author();
        $author->setFirstName($firstName);
        $author->setLastName($lastName);
        $author->setCountry($country);

        $this->entityManager->persist($author);
        $this->entityManager->flush();

        return $author;
    }
}