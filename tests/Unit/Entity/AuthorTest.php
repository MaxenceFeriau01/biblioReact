<?php

namespace App\Tests\Unit\Entity;

use App\Entity\Author;
use App\Entity\Book;
use PHPUnit\Framework\TestCase;

class AuthorTest extends TestCase
{
    private Author $author;

    protected function setUp(): void
    {
        // Prépare un auteur frais pour chaque test
        $this->author = new Author();
    }

    /**
     * Test de création basique d'un auteur
     */
    public function testAuthorCreation(): void
    {
        $this->assertInstanceOf(Author::class, $this->author);
        $this->assertNull($this->author->getId());
    }

    /**
     * Test des setters et getters pour le prénom
     */
    public function testSetAndGetFirstName(): void
    {
        $firstName = 'Antoine';
        $result = $this->author->setFirstName($firstName);

        // Vérifier la fluent interface
        $this->assertInstanceOf(Author::class, $result);
        $this->assertEquals($firstName, $this->author->getFirstName());
    }

    /**
     * Test des setters et getters pour le nom
     */
    public function testSetAndGetLastName(): void
    {
        $lastName = 'de Saint-Exupéry';
        $result = $this->author->setLastName($lastName);

        $this->assertInstanceOf(Author::class, $result);
        $this->assertEquals($lastName, $this->author->getLastName());
    }

    /**
     * Test des setters et getters pour le pays
     */
    public function testSetAndGetCountry(): void
    {
        $country = 'France';
        $result = $this->author->setCountry($country);

        $this->assertInstanceOf(Author::class, $result);
        $this->assertEquals($country, $this->author->getCountry());
    }

    /**
     * Test de la collection de livres
     */
    public function testGetBookCollection(): void
    {
        $books = $this->author->getBook();
        
        $this->assertInstanceOf(\Doctrine\Common\Collections\Collection::class, $books);
        $this->assertCount(0, $books);
    }

    /**
     * Test d'ajout d'un livre à l'auteur
     */
    public function testAddBook(): void
    {
        $book = new Book();
        $book->setTitle('Le Petit Prince');
        
        $result = $this->author->addBook($book);
        
        $this->assertInstanceOf(Author::class, $result);
        $this->assertCount(1, $this->author->getBook());
        $this->assertTrue($this->author->getBook()->contains($book));
        $this->assertEquals($this->author, $book->getAuthor());
    }

    /**
     * Test de suppression d'un livre de l'auteur
     */
    public function testRemoveBook(): void
    {
        $book = new Book();
        $book->setTitle('Le Petit Prince');
        
        // Ajouter puis supprimer
        $this->author->addBook($book);
        $this->assertCount(1, $this->author->getBook());
        
        $result = $this->author->removeBook($book);
        
        $this->assertInstanceOf(Author::class, $result);
        $this->assertCount(0, $this->author->getBook());
        $this->assertFalse($this->author->getBook()->contains($book));
        $this->assertNull($book->getAuthor());
    }

    /**
     * Test de la fluent interface
     */
    public function testFluentInterface(): void
    {
        $result = $this->author
            ->setFirstName('George')
            ->setLastName('Orwell')
            ->setCountry('Royaume-Uni');

        $this->assertSame($this->author, $result);
    }

    /**
     * Test avec des valeurs initiales nulles
     */
    public function testInitialNullValues(): void
    {
        $author = new Author();
        
        $this->assertNull($author->getFirstName());
        $this->assertNull($author->getLastName());
        $this->assertNull($author->getCountry());
        $this->assertCount(0, $author->getBook());
    }

    /**
     * Test avec des noms composés
     */
    public function testCompositeNames(): void
    {
        $this->author
            ->setFirstName('Jean-Baptiste')
            ->setLastName('Poquelin dit Molière');

        $this->assertEquals('Jean-Baptiste', $this->author->getFirstName());
        $this->assertEquals('Poquelin dit Molière', $this->author->getLastName());
    }

    /**
     * Test avec des caractères spéciaux dans les noms
     */
    public function testSpecialCharactersInNames(): void
    {
        $this->author
            ->setFirstName('José')
            ->setLastName('Bové')
            ->setCountry('Côte d\'Ivoire');

        $this->assertEquals('José', $this->author->getFirstName());
        $this->assertEquals('Bové', $this->author->getLastName());
        $this->assertEquals('Côte d\'Ivoire', $this->author->getCountry());
    }

    /**
     * Test complet : créer un auteur avec toutes ses propriétés
     */
    public function testCompleteAuthorSetup(): void
    {
        $this->author
            ->setFirstName('Albert')
            ->setLastName('Camus')
            ->setCountry('France');

        $this->assertEquals('Albert', $this->author->getFirstName());
        $this->assertEquals('Camus', $this->author->getLastName());
        $this->assertEquals('France', $this->author->getCountry());
    }

    /**
     * Test d'ajout de plusieurs livres
     */
    public function testAddMultipleBooks(): void
    {
        $book1 = new Book();
        $book1->setTitle('L\'Étranger');
        
        $book2 = new Book();
        $book2->setTitle('La Peste');

        $this->author->addBook($book1);
        $this->author->addBook($book2);

        $this->assertCount(2, $this->author->getBook());
        $this->assertTrue($this->author->getBook()->contains($book1));
        $this->assertTrue($this->author->getBook()->contains($book2));
    }

    /**
     * Test d'ajout du même livre deux fois (ne doit pas dupliquer)
     */
    public function testAddSameBookTwice(): void
    {
        $book = new Book();
        $book->setTitle('Le Petit Prince');
        
        $this->author->addBook($book);
        $this->author->addBook($book); // Ajout du même livre
        
        $this->assertCount(1, $this->author->getBook());
    }

    /**
     * Test avec des pays différents
     */
    public function testDifferentCountries(): void
    {
        $countries = ['France', 'Royaume-Uni', 'USA', 'Canada', 'Allemagne'];
        
        foreach ($countries as $country) {
            $this->author->setCountry($country);
            $this->assertEquals($country, $this->author->getCountry());
        }
    }
}