<?php

namespace App\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use App\Entity\Author;
use App\Entity\Book;
use App\Entity\Editeur;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // Création des éditeurs
        $editeur1 = new Editeur();
        $editeur1->setNom('Éditions Gallimard');
        $editeur1->setDateCreation(new \DateTime('1911-01-01'));
        $editeur1->setSiege('Paris, France');
        $manager->persist($editeur1);

        $editeur2 = new Editeur();
        $editeur2->setNom('Éditions du Seuil');
        $editeur2->setDateCreation(new \DateTime('1935-01-01'));
        $editeur2->setSiege('Paris, France');
        $manager->persist($editeur2);

        $editeur3 = new Editeur();
        $editeur3->setNom('Flammarion');
        $editeur3->setDateCreation(new \DateTime('1875-01-01'));
        $editeur3->setSiege('Paris, France');
        $manager->persist($editeur3);

        $editeur4 = new Editeur();
        $editeur4->setNom('Albin Michel');
        $editeur4->setDateCreation(new \DateTime('1900-01-01'));
        $editeur4->setSiege('Paris, France');
        $manager->persist($editeur4);

        // Création des auteurs
        $author1 = new Author();
        $author1->setFirstName('Antoine');
        $author1->setLastName('de Saint Exupéry');
        $author1->setCountry('France');
        $manager->persist($author1);

        $author2 = new Author();
        $author2->setFirstName('George');
        $author2->setLastName('Orwell');
        $author2->setCountry('Royaume-Uni');
        $manager->persist($author2);

        $author3 = new Author();
        $author3->setFirstName('Joanne');
        $author3->setLastName('Rowling');
        $author3->setCountry('Royaume-Uni');
        $manager->persist($author3);

        // Création des livres avec auteurs ET éditeurs
        $book1 = new Book();
        $book1->setTitle('Le Petit Prince');
        $book1->setDescription('L\'histoire d\'un petit prince qui voyage de planète en planète.');
        $book1->setPages(96);
        $book1->setImage('https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSfLtRjalUT26tXdZ3RHH8VRMzD0S0pT-tFDg&s');
        $book1->setAuthor($author1);
        $book1->setEditeur($editeur1); // Gallimard
        $manager->persist($book1);

        $book2 = new Book();
        $book2->setTitle('1984');
        $book2->setDescription('Un roman dystopique sur la surveillance de masse.');
        $book2->setPages(368);
        $book2->setImage('https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSfLtRjalUT26tXdZ3RHH8VRMzD0S0pT-tFDg&s');
        $book2->setAuthor($author2);
        $book2->setEditeur($editeur1); // Gallimard
        $manager->persist($book2);

        $book3 = new Book();
        $book3->setTitle('Harry Potter à l\'école des sorciers');
        $book3->setDescription('Le début des aventures du célèbre sorcier.');
        $book3->setPages(320);
        $book3->setImage('https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSfLtRjalUT26tXdZ3RHH8VRMzD0S0pT-tFDg&s');
        $book3->setAuthor($author3);
        $book3->setEditeur($editeur1); // Gallimard
        $manager->persist($book3);

        // Ajoutons quelques livres supplémentaires pour les autres éditeurs
        $author4 = new Author();
        $author4->setFirstName('Albert');
        $author4->setLastName('Camus');
        $author4->setCountry('France');
        $manager->persist($author4);

        $book4 = new Book();
        $book4->setTitle('L\'Étranger');
        $book4->setDescription('Roman philosophique sur l\'absurdité de la condition humaine.');
        $book4->setPages(186);
        $book4->setImage('https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSfLtRjalUT26tXdZ3RHH8VRMzD0S0pT-tFDg&s');
        $book4->setAuthor($author4);
        $book4->setEditeur($editeur1); // Gallimard
        $manager->persist($book4);

        $author5 = new Author();
        $author5->setFirstName('Marguerite');
        $author5->setLastName('Duras');
        $author5->setCountry('France');
        $manager->persist($author5);

        $book5 = new Book();
        $book5->setTitle('L\'Amant');
        $book5->setDescription('Roman autobiographique de Marguerite Duras.');
        $book5->setPages(144);
        $book5->setImage('https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSfLtRjalUT26tXdZ3RHH8VRMzD0S0pT-tFDg&s');
        $book5->setAuthor($author5);
        $book5->setEditeur($editeur2); // Seuil
        $manager->persist($book5);

        $author6 = new Author();
        $author6->setFirstName('Amélie');
        $author6->setLastName('Nothomb');
        $author6->setCountry('Belgique');
        $manager->persist($author6);

        $book6 = new Book();
        $book6->setTitle('Stupeur et Tremblements');
        $book6->setDescription('Roman sur l\'expérience professionnelle au Japon.');
        $book6->setPages(187);
        $book6->setImage('https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSfLtRjalUT26tXdZ3RHH8VRMzD0S0pT-tFDg&s');
        $book6->setAuthor($author6);
        $book6->setEditeur($editeur4); // Albin Michel
        $manager->persist($book6);

        $manager->flush();
    }
}