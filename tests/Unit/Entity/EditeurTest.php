<?php

namespace App\Tests\Unit\Entity;

use App\Entity\Editeur;
use App\Entity\Book;
use PHPUnit\Framework\TestCase;

class EditeurTest extends TestCase
{
    private Editeur $editeur;

    protected function setUp(): void
    {
        // Prépare un éditeur frais pour chaque test
        $this->editeur = new Editeur();
    }

    /**
     * Test de création basique d'un éditeur
     */
    public function testEditeurCreation(): void
    {
        $this->assertInstanceOf(Editeur::class, $this->editeur);
        $this->assertNull($this->editeur->getId());
    }

    /**
     * Test des setters et getters pour le nom
     */
    public function testSetAndGetNom(): void
    {
        $nom = 'Gallimard';
        $result = $this->editeur->setNom($nom);

        // Vérifier la fluent interface
        $this->assertInstanceOf(Editeur::class, $result);
        $this->assertEquals($nom, $this->editeur->getNom());
    }

    /**
     * Test des setters et getters pour le siège
     */
    public function testSetAndGetSiege(): void
    {
        $siege = 'Paris';
        $result = $this->editeur->setSiege($siege);

        $this->assertInstanceOf(Editeur::class, $result);
        $this->assertEquals($siege, $this->editeur->getSiege());
    }

    /**
     * Test des setters et getters pour la date de création
     */
    public function testSetAndGetDateCreation(): void
    {
        $dateCreation = new \DateTime('1911-01-01');
        $result = $this->editeur->setDateCreation($dateCreation);

        $this->assertInstanceOf(Editeur::class, $result);
        $this->assertEquals($dateCreation, $this->editeur->getDateCreation());
    }

    /**
     * Test de la collection de livres
     */
    public function testGetBooksCollection(): void
    {
        $books = $this->editeur->getBooks();
        
        $this->assertInstanceOf(\Doctrine\Common\Collections\Collection::class, $books);
        $this->assertCount(0, $books);
    }

    /**
     * Test d'ajout d'un livre à l'éditeur
     */
    public function testAddBook(): void
    {
        $book = new Book();
        $book->setTitle('Le Petit Prince');
        $book->setDescription('Un conte philosophique');
        $book->setPages(96);
        $book->setImage('petit-prince.jpg');
        
        $result = $this->editeur->addBook($book);
        
        $this->assertInstanceOf(Editeur::class, $result);
        $this->assertCount(1, $this->editeur->getBooks());
        $this->assertTrue($this->editeur->getBooks()->contains($book));
        $this->assertEquals($this->editeur, $book->getEditeur());
    }

    /**
     * Test de suppression d'un livre de l'éditeur
     */
    public function testRemoveBook(): void
    {
        $book = new Book();
        $book->setTitle('Le Petit Prince');
        $book->setDescription('Un conte philosophique');
        $book->setPages(96);
        $book->setImage('petit-prince.jpg');
        
        // Ajouter puis supprimer
        $this->editeur->addBook($book);
        $this->assertCount(1, $this->editeur->getBooks());
        
        $result = $this->editeur->removeBook($book);
        
        $this->assertInstanceOf(Editeur::class, $result);
        $this->assertCount(0, $this->editeur->getBooks());
        $this->assertFalse($this->editeur->getBooks()->contains($book));
        $this->assertNull($book->getEditeur());
    }

    /**
     * Test de la fluent interface
     */
    public function testFluentInterface(): void
    {
        $dateCreation = new \DateTime('1953-01-01');
        
        $result = $this->editeur
            ->setNom('Le Seuil')
            ->setSiege('Paris')
            ->setDateCreation($dateCreation);

        $this->assertSame($this->editeur, $result);
    }

    /**
     * Test avec des valeurs initiales nulles
     */
    public function testInitialNullValues(): void
    {
        $editeur = new Editeur();
        
        $this->assertNull($editeur->getNom());
        $this->assertNull($editeur->getSiege());
        $this->assertNull($editeur->getDateCreation());
        $this->assertCount(0, $editeur->getBooks());
    }

    /**
     * Test avec des noms d'éditeurs complexes
     */
    public function testComplexEditeurNames(): void
    {
        $nomComplexe = 'Éditions du Seuil';
        $this->editeur->setNom($nomComplexe);
        
        $this->assertEquals($nomComplexe, $this->editeur->getNom());
    }

    /**
     * Test avec des sièges internationaux
     */
    public function testInternationalSieges(): void
    {
        $sieges = [
            'New York',
            'Londres',
            'Montréal',
            'Bruxelles',
            'Genève'
        ];

        foreach ($sieges as $siege) {
            $this->editeur->setSiege($siege);
            $this->assertEquals($siege, $this->editeur->getSiege());
        }
    }

    /**
     * Test avec des dates historiques
     */
    public function testHistoricalDates(): void
    {
        // Test avec une date très ancienne
        $ancienneDate = new \DateTime('1850-01-01');
        $this->editeur->setDateCreation($ancienneDate);
        $this->assertEquals($ancienneDate, $this->editeur->getDateCreation());

        // Test avec une date récente
        $dateRecente = new \DateTime('2020-01-01');
        $this->editeur->setDateCreation($dateRecente);
        $this->assertEquals($dateRecente, $this->editeur->getDateCreation());
    }

    /**
     * Test complet : créer un éditeur avec toutes ses propriétés
     */
    public function testCompleteEditeurSetup(): void
    {
        $dateCreation = new \DateTime('1911-01-01');
        
        $this->editeur
            ->setNom('Gallimard')
            ->setSiege('Paris')
            ->setDateCreation($dateCreation);

        $this->assertEquals('Gallimard', $this->editeur->getNom());
        $this->assertEquals('Paris', $this->editeur->getSiege());
        $this->assertEquals($dateCreation, $this->editeur->getDateCreation());
    }

    /**
     * Test avec des éditeurs célèbres
     */
    public function testFamousPublishers(): void
    {
        $editeursCelebres = [
            ['nom' => 'Hachette', 'siege' => 'Paris', 'annee' => 1826],
            ['nom' => 'Flammarion', 'siege' => 'Paris', 'annee' => 1875],
            ['nom' => 'Albin Michel', 'siege' => 'Paris', 'annee' => 1902],
            ['nom' => 'Le Livre de Poche', 'siege' => 'Paris', 'annee' => 1953]
        ];

        foreach ($editeursCelebres as $data) {
            $editeur = new Editeur();
            $date = new \DateTime($data['annee'] . '-01-01');
            
            $editeur
                ->setNom($data['nom'])
                ->setSiege($data['siege'])
                ->setDateCreation($date);

            $this->assertEquals($data['nom'], $editeur->getNom());
            $this->assertEquals($data['siege'], $editeur->getSiege());
            $this->assertEquals($data['annee'], (int)$editeur->getDateCreation()->format('Y'));
        }
    }

    /**
     * Test avec des caractères spéciaux dans le nom
     */
    public function testSpecialCharactersInName(): void
    {
        $nomAvecAccents = 'Éditions de l\'Éclat';
        $this->editeur->setNom($nomAvecAccents);
        
        $this->assertEquals($nomAvecAccents, $this->editeur->getNom());
    }

    /**
     * Test de validation de format de date
     */
    public function testDateValidation(): void
    {
        $today = new \DateTime();
        $this->editeur->setDateCreation($today);
        
        $this->assertInstanceOf(\DateTime::class, $this->editeur->getDateCreation());
        $this->assertEquals($today->format('Y-m-d'), $this->editeur->getDateCreation()->format('Y-m-d'));
    }

    /**
     * Test d'ajout de plusieurs livres
     */
    public function testAddMultipleBooks(): void
    {
        $book1 = new Book();
        $book1->setTitle('L\'Étranger');
        $book1->setDescription('Roman existentialiste');
        $book1->setPages(159);
        $book1->setImage('etranger.jpg');
        
        $book2 = new Book();
        $book2->setTitle('La Peste');
        $book2->setDescription('Roman sur une épidémie');
        $book2->setPages(279);
        $book2->setImage('peste.jpg');

        $this->editeur->addBook($book1);
        $this->editeur->addBook($book2);

        $this->assertCount(2, $this->editeur->getBooks());
        $this->assertTrue($this->editeur->getBooks()->contains($book1));
        $this->assertTrue($this->editeur->getBooks()->contains($book2));
    }

    /**
     * Test d'ajout du même livre deux fois (ne doit pas dupliquer)
     */
    public function testAddSameBookTwice(): void
    {
        $book = new Book();
        $book->setTitle('Le Petit Prince');
        $book->setDescription('Un conte philosophique');
        $book->setPages(96);
        $book->setImage('petit-prince.jpg');
        
        $this->editeur->addBook($book);
        $this->editeur->addBook($book); // Ajout du même livre
        
        $this->assertCount(1, $this->editeur->getBooks());
    }

    /**
     * Test avec différents formats de dates
     */
    public function testDifferentDateFormats(): void
    {
        $dates = [
            new \DateTime('1800-12-25'),
            new \DateTime('1950-06-15'),
            new \DateTime('2000-01-01'),
            new \DateTime('2023-12-31')
        ];

        foreach ($dates as $date) {
            $this->editeur->setDateCreation($date);
            $this->assertEquals($date, $this->editeur->getDateCreation());
        }
    }
}