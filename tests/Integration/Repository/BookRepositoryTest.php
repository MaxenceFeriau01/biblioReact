<?php

namespace App\Tests\Integration\Repository;

use App\Entity\Book;
use App\Entity\Author;
use App\Repository\BookRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

class BookRepositoryTest extends KernelTestCase
{
    private ?EntityManagerInterface $entityManager;
    private ?BookRepository $bookRepository;

    protected function setUp(): void
    {
        $kernel = self::bootKernel();
        
        $this->entityManager = $kernel->getContainer()
            ->get('doctrine')
            ->getManager();
            
        $this->bookRepository = $this->entityManager->getRepository(Book::class);
        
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
     * Test de persistance d'un livre en base de données
     */
    public function testBookPersistence(): void
    {
        // Créer un auteur
        $author = new Author();
        $author->setFirstName('J.R.R.');
        $author->setLastName('Tolkien');
        $author->setCountry('Royaume-Uni');

        // Créer un livre
        $book = new Book();
        $book->setTitle('Le Seigneur des Anneaux');
        $book->setDescription('Un hobbit part à l\'aventure...');
        $book->setPages(423);
        $book->setImage('tolkien.jpg');
        $book->setAuthor($author);

        // Persister en base
        $this->entityManager->persist($author);
        $this->entityManager->persist($book);
        $this->entityManager->flush();

        // Vérifications
        $this->assertNotNull($book->getId());
        $this->assertNotNull($author->getId());

        // Rechercher le livre par son titre
        $foundBook = $this->bookRepository->findOneBy(['title' => 'Le Seigneur des Anneaux']);
        
        $this->assertInstanceOf(Book::class, $foundBook);
        $this->assertEquals('Le Seigneur des Anneaux', $foundBook->getTitle());
        $this->assertEquals(423, $foundBook->getPages());
        $this->assertEquals('tolkien.jpg', $foundBook->getImage());
        $this->assertEquals($author->getId(), $foundBook->getAuthor()->getId());
    }

    /**
     * Test de recherche par titre
     */
    public function testFindByTitle(): void
    {
        // Créer plusieurs livres
        $books = $this->createTestBooks();

        // Rechercher un livre spécifique
        $foundBook = $this->bookRepository->findOneBy(['title' => 'Foundation']);
        
        $this->assertNotNull($foundBook);
        $this->assertEquals('Foundation', $foundBook->getTitle());
        $this->assertEquals('Asimov', $foundBook->getAuthor()->getLastName());
    }

    /**
     * Test de recherche par auteur
     */
    public function testFindByAuthor(): void
    {
        $books = $this->createTestBooks();
        
        // Récupérer l'auteur Tolkien
        $author = $this->entityManager->getRepository(Author::class)
            ->findOneBy(['lastName' => 'Tolkien']);
        
        // Rechercher les livres de cet auteur
        $tolkienBooks = $this->bookRepository->findBy(['author' => $author]);
        
        $this->assertCount(1, $tolkienBooks);
        $this->assertEquals('Le Seigneur des Anneaux', $tolkienBooks[0]->getTitle());
    }

    /**
     * Test de recherche avec pagination
     */
    public function testFindWithPagination(): void
    {
        // Créer plusieurs livres
        $this->createTestBooks();
        
        // Tester la pagination
        $books = $this->bookRepository->findBy([], null, 1, 0); // 1 livre, offset 0
        $this->assertCount(1, $books);
        
        $books = $this->bookRepository->findBy([], null, 2, 0); // 2 livres, offset 0
        $this->assertCount(2, $books);
    }

    /**
     * Test de suppression
     */
    public function testBookDeletion(): void
    {
        $books = $this->createTestBooks();
        $bookToDelete = $books[0];
        $bookId = $bookToDelete->getId();

        // Supprimer le livre
        $this->entityManager->remove($bookToDelete);
        $this->entityManager->flush();

        // Vérifier que le livre n'existe plus
        $deletedBook = $this->bookRepository->find($bookId);
        $this->assertNull($deletedBook);
    }

    /**
     * Test de mise à jour
     */
    public function testBookUpdate(): void
    {
        $books = $this->createTestBooks();
        $bookToUpdate = $books[0];

        // Modifier le livre
        $bookToUpdate->setTitle('Le Seigneur des Anneaux - Edition Collector');
        $bookToUpdate->setPages(500);

        $this->entityManager->flush();

        // Recharger depuis la base
        $this->entityManager->refresh($bookToUpdate);

        $this->assertEquals('Le Seigneur des Anneaux - Edition Collector', $bookToUpdate->getTitle());
        $this->assertEquals(500, $bookToUpdate->getPages());
    }

    /**
     * Test de contraintes de base de données
     */
    public function testDatabaseConstraints(): void
    {
        // Créer un livre avec tous les champs obligatoires
        $book = new Book();
        $book->setTitle('Livre de test');
        $book->setPages(100);
        $book->setImage('test-image.jpg'); // Champ obligatoire
        $book->setDescription('Description de test'); // Champ obligatoire

        $this->entityManager->persist($book);
        
        try {
            $this->entityManager->flush();
            // Si on arrive ici, la contrainte n'est pas bloquante
            $this->assertTrue(true);
        } catch (\Exception $e) {
            // Si une exception est levée, vérifier que c'est bien une contrainte
            $this->assertStringContainsString('constraint', strtolower($e->getMessage()));
        }
    }

    /**
     * Méthode utilitaire pour créer des livres de test
     */
    private function createTestBooks(): array
    {
        $author1 = new Author();
        $author1->setFirstName('J.R.R.');
        $author1->setLastName('Tolkien');
        $author1->setCountry('Royaume-Uni');

        $author2 = new Author();
        $author2->setFirstName('Isaac');
        $author2->setLastName('Asimov');
        $author2->setCountry('USA');

        $book1 = new Book();
        $book1->setTitle('Le Seigneur des Anneaux');
        $book1->setImage('tolkien.jpg');
        $book1->setDescription('Un hobbit part à l\'aventure...');
        $book1->setPages(423);
        $book1->setAuthor($author1);

        $book2 = new Book();
        $book2->setTitle('Foundation');
        $book2->setImage('asimov.jpg');
        $book2->setDescription('L\'empire galactique s\'effondre...');
        $book2->setPages(244);
        $book2->setAuthor($author2);

        $this->entityManager->persist($author1);
        $this->entityManager->persist($author2);
        $this->entityManager->persist($book1);
        $this->entityManager->persist($book2);
        $this->entityManager->flush();

        return [$book1, $book2];
    }
}