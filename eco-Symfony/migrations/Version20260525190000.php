<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20260525190000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Create users and catalog courses with initial demo data';
    }

    public function up(Schema $schema): void
    {
        $platform = $this->connection->getDatabasePlatform();
        if ($platform instanceof \Doctrine\DBAL\Platforms\SqlitePlatform) {
            $this->addSql('CREATE TABLE app_user (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, email VARCHAR(180) NOT NULL, roles JSON NOT NULL, password VARCHAR(255) NOT NULL)');
            $this->addSql('CREATE UNIQUE INDEX uniq_app_user_email ON app_user (email)');

            $this->addSql('CREATE TABLE catalog_course (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, slug VARCHAR(180) NOT NULL, name VARCHAR(255) NOT NULL, price DOUBLE PRECISION NOT NULL, synopsis VARCHAR(255) NOT NULL, description TEXT NOT NULL, image VARCHAR(255) NOT NULL, author_name VARCHAR(120) NOT NULL, category_name VARCHAR(120) NOT NULL)');
            $this->addSql('CREATE UNIQUE INDEX uniq_catalog_course_slug ON catalog_course (slug)');
        } else {
            $this->addSql('CREATE TABLE app_user (id INT AUTO_INCREMENT NOT NULL, email VARCHAR(180) NOT NULL, roles JSON NOT NULL, password VARCHAR(255) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
            $this->addSql('CREATE UNIQUE INDEX uniq_app_user_email ON app_user (email)');

            $this->addSql('CREATE TABLE catalog_course (id INT AUTO_INCREMENT NOT NULL, slug VARCHAR(180) NOT NULL, name VARCHAR(255) NOT NULL, price DOUBLE PRECISION NOT NULL, synopsis VARCHAR(255) NOT NULL, description TEXT NOT NULL, image VARCHAR(255) NOT NULL, author_name VARCHAR(120) NOT NULL, category_name VARCHAR(120) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
            $this->addSql('CREATE UNIQUE INDEX uniq_catalog_course_slug ON catalog_course (slug)');
        }

        $this->addSql("INSERT INTO app_user (email, roles, password) VALUES ('admin@ehei.local', '[\"ROLE_ADMIN\"]', '\$2y\$13\$52VmmAA8DZeGbS7K86SNbObO6lZsOfa51.gRYo9zoJTmqX0MBHzb.')");

        $this->addSql("INSERT INTO catalog_course (slug, name, price, synopsis, description, image, author_name, category_name) VALUES
            ('introduction-a-la-programmation', 'Introduction à la programmation', 49.99, 'Apprenez les bases de la programmation avec Python.', 'Ce cours couvre les fondamentaux de la programmation, y compris les variables, les boucles, les fonctions et les structures de données.', 'images/course-programmation.svg', 'Alice Dupont', 'Informatique'),
            ('analyse-financiere', 'Analyse financière', 79.00, 'Comprendre les états financiers et les indicateurs clés.', 'Ce cours vous guide à travers l’analyse des bilans, des comptes de résultat et des flux de trésorerie.', 'images/course-analyse.svg', 'Jean Martin', 'Finance'),
            ('photographie-numerique', 'Photographie numérique', 59.50, 'Maîtrisez votre appareil photo et composez des images percutantes.', 'Apprenez les techniques de prise de vue, de composition, et de retouche photo avec des outils professionnels.', 'images/course-photographie.svg', 'Sophie Bernard', 'Arts visuels')");
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE catalog_course');
        $this->addSql('DROP TABLE app_user');
    }
}
