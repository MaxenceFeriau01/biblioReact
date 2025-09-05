<?php

namespace App\Tests\Functional\Controller;

use App\Entity\Editeur;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class EditeurControllerTest extends WebTestCase
{
    private function getEntityManager(): EntityManagerInterface
    {
        return static::getContainer()->get('doctrine')->getManager();
    }

    private function cleanDatabase(): void
    {
        $entityManager = $this->getEntityManager();
        $entityManager->createQuery('DELETE FROM App\Entity\Book')->execute();
        $entityManager->createQuery('DELETE FROM App\Entity\Editeur')->execute();
    }

    /**
     * Test de récupération de la liste des éditeurs (GET /api/editeurs)
     */
    public function testGetEditeursCollection(): void
    {
        $client = static::createClient();
        $this->cleanDatabase();
        $this->createTestEditeurs();

        $client->request('GET', '/api/editeurs');

        $this->assertResponseIsSuccessful();
        $this->assertResponseHeaderSame('content-type', 'application/ld+json; charset=utf-8');

        $response = json_decode($client->getResponse()->getContent(), true);
        $this->assertIsArray($response);
    }

    /**
     * Test de récupération d'un éditeur spécifique (GET /api/editeurs/{id})
     */
    public function testGetEditeurItem(): void
    {
        $client = static::createClient();
        $this->cleanDatabase();
        $editeur = $this->createTestEditeurs()[0];

        $client->request('GET', '/api/editeurs/' . $editeur->getId());

        $this->assertResponseIsSuccessful();
        $response = json_decode($client->getResponse()->getContent(), true);
        $this->assertEquals('Gallimard', $response['nom']);
        $this->assertEquals('Paris', $response['siege']);
    }

    /**
     * Test de création d'un éditeur (POST /api/editeurs)
     */
    public function testCreateEditeur(): void
    {
        $client = static::createClient();
        $this->cleanDatabase();

        $editeurData = [
            'nom' => 'Pocket',
            'siege' => 'Paris',
            'dateCreation' => '1962-01-01T00:00:00+00:00'
        ];

        $client->request('POST', '/api/editeurs', [], [], [
            'CONTENT_TYPE' => 'application/ld+json',
        ], json_encode($editeurData));

        $this->assertResponseStatusCodeSame(201);
        $response = json_decode($client->getResponse()->getContent(), true);
        $this->assertEquals('Pocket', $response['nom']);
        $this->assertEquals('Paris', $response['siege']);
    }

    /**
     * Test de mise à jour d'un éditeur (PUT /api/editeurs/{id})
     */
    public function testUpdateEditeur(): void
    {
        $client = static::createClient();
        $this->cleanDatabase();
        $editeur = $this->createTestEditeurs()[0];

        $updatedData = [
            'nom' => 'Gallimard - Edition Collector',
            'siege' => 'Lyon',
            'dateCreation' => '1911-01-01T00:00:00+00:00'
        ];

        $client->request('PUT', '/api/editeurs/' . $editeur->getId(), [], [], [
            'CONTENT_TYPE' => 'application/ld+json',
        ], json_encode($updatedData));

        $this->assertResponseIsSuccessful();
        $response = json_decode($client->getResponse()->getContent(), true);
        $this->assertEquals('Gallimard - Edition Collector', $response['nom']);
        $this->assertEquals('Lyon', $response['siege']);
    }

    /**
     * Test de suppression d'un éditeur (DELETE /api/editeurs/{id})
     */
    public function testDeleteEditeur(): void
    {
        $client = static::createClient();
        $this->cleanDatabase();
        $editeur = $this->createTestEditeurs()[0];
        $editeurId = $editeur->getId();

        $client->request('DELETE', '/api/editeurs/' . $editeurId);

        $this->assertResponseStatusCodeSame(204);

        // Vérifier que l'éditeur a été supprimé
        $client->request('GET', '/api/editeurs/' . $editeurId);
        $this->assertResponseStatusCodeSame(404);
    }

    /**
     * Test d'erreur 404 pour un éditeur inexistant
     */
    public function testGetNonExistentEditeur(): void
    {
        $client = static::createClient();

        $client->request('GET', '/api/editeurs/999');

        $this->assertResponseStatusCodeSame(404);
    }

    /**
     * Test avec des données manquantes
     */
    public function testCreateEditeurWithInvalidData(): void
    {
        $client = static::createClient();
        $this->cleanDatabase();

        // Test avec données complètement manquantes
        $invalidEditeurData = [];

        $client->request('POST', '/api/editeurs', [], [], [
            'CONTENT_TYPE' => 'application/ld+json',
        ], json_encode($invalidEditeurData));

        // Doit retourner une erreur (400, 422 ou 500)
        $this->assertGreaterThanOrEqual(400, $client->getResponse()->getStatusCode());
    }

    /**
     * Test de validation des dates
     */
    public function testCreateEditeurWithInvalidDate(): void
    {
        $client = static::createClient();
        $this->cleanDatabase();

        $invalidEditeurData = [
            'nom' => 'Test Editeur',
            'siege' => 'Paris',
            'dateCreation' => 'date-invalide'
        ];

        $client->request('POST', '/api/editeurs', [], [], [
            'CONTENT_TYPE' => 'application/ld+json',
        ], json_encode($invalidEditeurData));

        // Doit retourner une erreur de validation
        $this->assertGreaterThanOrEqual(400, $client->getResponse()->getStatusCode());
    }

    /**
     * Méthode utilitaire pour créer des éditeurs de test
     */
    private function createTestEditeurs(): array
    {
        $editeur1 = new Editeur();
        $editeur1->setNom('Gallimard');
        $editeur1->setSiege('Paris');
        $editeur1->setDateCreation(new \DateTime('1911-01-01'));

        $editeur2 = new Editeur();
        $editeur2->setNom('Le Seuil');
        $editeur2->setSiege('Paris');
        $editeur2->setDateCreation(new \DateTime('1953-01-01'));

        $entityManager = $this->getEntityManager();
        $entityManager->persist($editeur1);
        $entityManager->persist($editeur2);
        $entityManager->flush();

        return [$editeur1, $editeur2];
    }
}