<?php

namespace App\Tests\Integration\Repository;

use App\Entity\Editeur;
use App\Entity\Book;
use App\Repository\EditeurRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

class EditeurRepositoryTest extends KernelTestCase
{
    private ?EntityManagerInterface $entityManager;
    private ?EditeurRepository $editeurRepository;

    protected function setUp(): void
    {
        $kernel = self::bootKernel();
        
        $this->entityManager = $kernel->getContainer()
            ->get('doctrine')
            ->getManager();
            
        $this->editeurRepository = $this->entityManager->getRepository(Editeur::class);
        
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
        $this->entityManager->createQuery('DELETE FROM App\Entity\Editeur')->execute();
    }

    /**
     * Test de persistance d'un éditeur en base de données
     */
    public function testEditeurPersistence(): void
    {
        $editeur = new Editeur();
        $editeur->setNom('Gallimard');
        $editeur->setSiege('Paris');
        $editeur->setDateCreation(new \DateTime('1911-01-01'));

        $this->entityManager->persist($editeur);
        $this->entityManager->flush();

        $this->assertNotNull($editeur->getId());

        // Rechercher l'éditeur par son nom
        $foundEditeur = $this->editeurRepository->findOneBy(['nom' => 'Gallimard']);
        
        $this->assertInstanceOf(Editeur::class, $foundEditeur);
        $this->assertEquals('Gallimard', $foundEditeur->getNom());
        $this->assertEquals('Paris', $foundEditeur->getSiege());
        $this->assertEquals('1911-01-01', $foundEditeur->getDateCreation()->format('Y-m-d'));
    }

    /**
     * Test de recherche par siège
     */
    public function testFindBySiege(): void
    {
        $this->createTestEditeurs();

        $parisEditeurs = $this->editeurRepository->findBy(['siege' => 'Paris']);
        
        $this->assertCount(3, $parisEditeurs); // Gallimard, Le Seuil, Flammarion
        
        foreach ($parisEditeurs as $editeur) {
            $this->assertEquals('Paris', $editeur->getSiege());
        }
    }

    /**
     * Test de recherche par nom
     */
    public function testFindByNom(): void
    {
        $this->createTestEditeurs();

        $editeur = $this->editeurRepository->findOneBy(['nom' => 'Le Seuil']);
        
        $this->assertNotNull($editeur);
        $this->assertEquals('Le Seuil', $editeur->getNom());
        $this->assertEquals('Paris', $editeur->getSiege());
    }

    /**
     * Test de tri par date de création
     */
    public function testOrderByDateCreation(): void
    {
        $this->createTestEditeurs();

        $editeurs = $this->editeurRepository->findBy([], ['dateCreation' => 'ASC']);
        
        $this->assertCount(4, $editeurs);
        $this->assertEquals('Flammarion', $editeurs[0]->getNom()); // 1875
        $this->assertEquals('Gallimard', $editeurs[1]->getNom()); // 1911
        $this->assertEquals('Le Seuil', $editeurs[2]->getNom()); // 1953
        $this->assertEquals('Actes Sud', $editeurs[3]->getNom()); // 1978
    }

    /**
     * Test de mise à jour d'un éditeur
     */
    public function testEditeurUpdate(): void
    {
        $editeurs = $this->createTestEditeurs();
        $editeurToUpdate = $editeurs[0];

        // Modifier l'éditeur
        $editeurToUpdate->setNom('Gallimard - Nouvelle Edition');
        $editeurToUpdate->setSiege('Lyon');

        $this->entityManager->flush();

        // Recharger depuis la base
        $this->entityManager->refresh($editeurToUpdate);

        $this->assertEquals('Gallimard - Nouvelle Edition', $editeurToUpdate->getNom());
        $this->assertEquals('Lyon', $editeurToUpdate->getSiege());
    }

    /**
     * Test de suppression d'un éditeur
     */
    public function testEditeurDeletion(): void
    {
        $editeurs = $this->createTestEditeurs();
        $editeurToDelete = $editeurs[0];
        $editeurId = $editeurToDelete->getId();

        // Supprimer l'éditeur
        $this->entityManager->remove($editeurToDelete);
        $this->entityManager->flush();

        // Vérifier que l'éditeur n'existe plus
        $deletedEditeur = $this->editeurRepository->find($editeurId);
        $this->assertNull($deletedEditeur);
    }

    /**
     * Test avec des livres associés
     */
    public function testEditeurWithBooks(): void
    {
        // Créer un éditeur
        $editeur = new Editeur();
        $editeur->setNom('Test Editeur');
        $editeur->setSiege('Paris');
        $editeur->setDateCreation(new \DateTime('2000-01-01'));

        // Créer un livre avec auteur requis
        $author = new \App\Entity\Author();
        $author->setFirstName('Test');
        $author->setLastName('Author');
        $author->setCountry('France');

        $book = new Book();
        $book->setTitle('Livre Test');
        $book->setDescription('Description test');
        $book->setPages(200);
        $book->setImage('test.jpg');
        $book->setAuthor($author);
        $book->setEditeur($editeur);

        // Ajouter le livre à la collection de l'éditeur (relation bidirectionnelle)
        $editeur->addBook($book);

        $this->entityManager->persist($author);
        $this->entityManager->persist($editeur);
        $this->entityManager->persist($book);
        $this->entityManager->flush();

        // Vérifier que l'éditeur a bien le livre
        $foundEditeur = $this->editeurRepository->find($editeur->getId());
        $this->assertCount(1, $foundEditeur->getBooks());
        $this->assertEquals('Livre Test', $foundEditeur->getBooks()->first()->getTitle());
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

        $editeur3 = new Editeur();
        $editeur3->setNom('Flammarion');
        $editeur3->setSiege('Paris');
        $editeur3->setDateCreation(new \DateTime('1875-01-01'));

        $editeur4 = new Editeur();
        $editeur4->setNom('Actes Sud');
        $editeur4->setSiege('Arles');
        $editeur4->setDateCreation(new \DateTime('1978-01-01'));

        $this->entityManager->persist($editeur1);
        $this->entityManager->persist($editeur2);
        $this->entityManager->persist($editeur3);
        $this->entityManager->persist($editeur4);
        $this->entityManager->flush();

        return [$editeur1, $editeur2, $editeur3, $editeur4];
    }
}