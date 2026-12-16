<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261215192654 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE adres (id INT AUTO_INCREMENT NOT NULL, panstwo VARCHAR(50) DEFAULT NULL, miasto VARCHAR(100) DEFAULT NULL, ulica VARCHAR(150) DEFAULT NULL, kod_pocztowy VARCHAR(20) DEFAULT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE dokument_sklepowy (id INT AUTO_INCREMENT NOT NULL, numer_dokumentu VARCHAR(30) DEFAULT NULL, typ VARCHAR(30) DEFAULT NULL, data_wystawienia DATETIME DEFAULT NULL, opis LONGTEXT DEFAULT NULL, skad_id INT DEFAULT NULL, dokad_id INT DEFAULT NULL, wystawiajacy_id INT DEFAULT NULL, adres_nadania_id INT DEFAULT NULL, adres_odbioru_id INT DEFAULT NULL, INDEX IDX_C1F351EFABC9C8DA (skad_id), INDEX IDX_C1F351EFA7589036 (dokad_id), INDEX IDX_C1F351EFFA4041AB (wystawiajacy_id), INDEX IDX_C1F351EF528FACE6 (adres_nadania_id), INDEX IDX_C1F351EF14D7089 (adres_odbioru_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE dostawca (id INT AUTO_INCREMENT NOT NULL, nazwa VARCHAR(150) DEFAULT NULL, nip VARCHAR(10) DEFAULT NULL, adres_id INT DEFAULT NULL, INDEX IDX_6BD8F35DF128501D (adres_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE faktura (id INT AUTO_INCREMENT NOT NULL, numer_faktury VARCHAR(30) DEFAULT NULL, data_wystawienia DATE DEFAULT NULL, data_sprzedazy DATE DEFAULT NULL, suma_faktury NUMERIC(11, 2) DEFAULT NULL, termin_platnosci DATE DEFAULT NULL, czy_oplacona TINYINT DEFAULT NULL, kasjer_id INT DEFAULT NULL, platnosc_id INT DEFAULT NULL, adres_id INT DEFAULT NULL, promocja_id INT DEFAULT NULL, klient_id INT DEFAULT NULL, INDEX IDX_C99BEBC85975C170 (kasjer_id), INDEX IDX_C99BEBC811B6598B (platnosc_id), INDEX IDX_C99BEBC8F128501D (adres_id), INDEX IDX_C99BEBC895ABEFF5 (promocja_id), INDEX IDX_C99BEBC8A233CB39 (klient_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE grupa_towarow (id INT AUTO_INCREMENT NOT NULL, nazwa_grupy VARCHAR(50) DEFAULT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE klient (id INT AUTO_INCREMENT NOT NULL, imie VARCHAR(30) DEFAULT NULL, nazwisko VARCHAR(50) DEFAULT NULL, telefon VARCHAR(20) DEFAULT NULL, nip VARCHAR(10) DEFAULT NULL, dostawca_id INT DEFAULT NULL, adres_id INT DEFAULT NULL, INDEX IDX_2B178638B5BC9020 (dostawca_id), INDEX IDX_2B178638F128501D (adres_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE paragon (id INT AUTO_INCREMENT NOT NULL, numer_paragonu VARCHAR(30) DEFAULT NULL, data_sprzedazy DATETIME DEFAULT NULL, suma_calkowita NUMERIC(11, 2) DEFAULT NULL, kasjer_id INT DEFAULT NULL, platnosc_id INT DEFAULT NULL, adres_id INT DEFAULT NULL, promocja_id INT DEFAULT NULL, INDEX IDX_B7D316F15975C170 (kasjer_id), INDEX IDX_B7D316F111B6598B (platnosc_id), INDEX IDX_B7D316F1F128501D (adres_id), INDEX IDX_B7D316F195ABEFF5 (promocja_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE platnosc (id INT AUTO_INCREMENT NOT NULL, nazwa VARCHAR(20) DEFAULT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE pozycja_dokumentu (id INT AUTO_INCREMENT NOT NULL, ilosc SMALLINT DEFAULT NULL, dokument_id INT NOT NULL, towar_id INT DEFAULT NULL, INDEX IDX_9B6157C78E7DA2F (dokument_id), INDEX IDX_9B6157CDA856BBE (towar_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE pozycja_faktury (id INT AUTO_INCREMENT NOT NULL, vat_towaru NUMERIC(4, 2) DEFAULT NULL, ilosc SMALLINT DEFAULT NULL, cena_netto_pojedynczego_towaru NUMERIC(9, 2) DEFAULT NULL, faktura_id INT NOT NULL, towar_id INT DEFAULT NULL, INDEX IDX_BDF8FFBE23AA62EA (faktura_id), INDEX IDX_BDF8FFBEDA856BBE (towar_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE pozycja_paragonu (id INT AUTO_INCREMENT NOT NULL, ilosc SMALLINT DEFAULT NULL, cena_sprzedazy NUMERIC(9, 2) DEFAULT NULL, paragon_id INT NOT NULL, towar_id INT DEFAULT NULL, INDEX IDX_36954E6D105EAD9 (paragon_id), INDEX IDX_36954E6DA856BBE (towar_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE promocja (id INT AUTO_INCREMENT NOT NULL, nazwa_promocji VARCHAR(120) DEFAULT NULL, data_start DATE DEFAULT NULL, data_stop DATE DEFAULT NULL, rabat_procentowy NUMERIC(4, 2) DEFAULT NULL, towar_id INT DEFAULT NULL, grupa_id INT DEFAULT NULL, INDEX IDX_A6F6C147DA856BBE (towar_id), INDEX IDX_A6F6C1477C5C4730 (grupa_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE rola (id INT AUTO_INCREMENT NOT NULL, nazwa_roli VARCHAR(30) DEFAULT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE stawka_vat (id INT AUTO_INCREMENT NOT NULL, wartosc_vat NUMERIC(4, 2) DEFAULT NULL, data_start DATE DEFAULT NULL, data_stop DATE DEFAULT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE towar (id INT AUTO_INCREMENT NOT NULL, nazwa VARCHAR(150) DEFAULT NULL, plu INT DEFAULT NULL, ilosc SMALLINT DEFAULT NULL, cena_netto NUMERIC(9, 2) DEFAULT NULL, stawka_vat_id INT DEFAULT NULL, grupa_id INT DEFAULT NULL, INDEX IDX_3A666264B9578690 (stawka_vat_id), INDEX IDX_3A6662647C5C4730 (grupa_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE uzytkownik (id INT AUTO_INCREMENT NOT NULL, login VARCHAR(3) DEFAULT NULL, haslo VARCHAR(60) DEFAULT NULL, imie VARCHAR(30) DEFAULT NULL, nazwisko VARCHAR(50) DEFAULT NULL, rola_id INT DEFAULT NULL, INDEX IDX_9EF018565961B5FB (rola_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE dokument_sklepowy ADD CONSTRAINT FK_C1F351EFABC9C8DA FOREIGN KEY (skad_id) REFERENCES dostawca (id)');
        $this->addSql('ALTER TABLE dokument_sklepowy ADD CONSTRAINT FK_C1F351EFA7589036 FOREIGN KEY (dokad_id) REFERENCES dostawca (id)');
        $this->addSql('ALTER TABLE dokument_sklepowy ADD CONSTRAINT FK_C1F351EFFA4041AB FOREIGN KEY (wystawiajacy_id) REFERENCES uzytkownik (id)');
        $this->addSql('ALTER TABLE dokument_sklepowy ADD CONSTRAINT FK_C1F351EF528FACE6 FOREIGN KEY (adres_nadania_id) REFERENCES adres (id)');
        $this->addSql('ALTER TABLE dokument_sklepowy ADD CONSTRAINT FK_C1F351EF14D7089 FOREIGN KEY (adres_odbioru_id) REFERENCES adres (id)');
        $this->addSql('ALTER TABLE dostawca ADD CONSTRAINT FK_6BD8F35DF128501D FOREIGN KEY (adres_id) REFERENCES adres (id)');
        $this->addSql('ALTER TABLE faktura ADD CONSTRAINT FK_C99BEBC85975C170 FOREIGN KEY (kasjer_id) REFERENCES uzytkownik (id)');
        $this->addSql('ALTER TABLE faktura ADD CONSTRAINT FK_C99BEBC811B6598B FOREIGN KEY (platnosc_id) REFERENCES platnosc (id)');
        $this->addSql('ALTER TABLE faktura ADD CONSTRAINT FK_C99BEBC8F128501D FOREIGN KEY (adres_id) REFERENCES adres (id)');
        $this->addSql('ALTER TABLE faktura ADD CONSTRAINT FK_C99BEBC895ABEFF5 FOREIGN KEY (promocja_id) REFERENCES promocja (id)');
        $this->addSql('ALTER TABLE faktura ADD CONSTRAINT FK_C99BEBC8A233CB39 FOREIGN KEY (klient_id) REFERENCES klient (id)');
        $this->addSql('ALTER TABLE klient ADD CONSTRAINT FK_2B178638B5BC9020 FOREIGN KEY (dostawca_id) REFERENCES dostawca (id)');
        $this->addSql('ALTER TABLE klient ADD CONSTRAINT FK_2B178638F128501D FOREIGN KEY (adres_id) REFERENCES adres (id)');
        $this->addSql('ALTER TABLE paragon ADD CONSTRAINT FK_B7D316F15975C170 FOREIGN KEY (kasjer_id) REFERENCES uzytkownik (id)');
        $this->addSql('ALTER TABLE paragon ADD CONSTRAINT FK_B7D316F111B6598B FOREIGN KEY (platnosc_id) REFERENCES platnosc (id)');
        $this->addSql('ALTER TABLE paragon ADD CONSTRAINT FK_B7D316F1F128501D FOREIGN KEY (adres_id) REFERENCES adres (id)');
        $this->addSql('ALTER TABLE paragon ADD CONSTRAINT FK_B7D316F195ABEFF5 FOREIGN KEY (promocja_id) REFERENCES promocja (id)');
        $this->addSql('ALTER TABLE pozycja_dokumentu ADD CONSTRAINT FK_9B6157C78E7DA2F FOREIGN KEY (dokument_id) REFERENCES dokument_sklepowy (id)');
        $this->addSql('ALTER TABLE pozycja_dokumentu ADD CONSTRAINT FK_9B6157CDA856BBE FOREIGN KEY (towar_id) REFERENCES towar (id)');
        $this->addSql('ALTER TABLE pozycja_faktury ADD CONSTRAINT FK_BDF8FFBE23AA62EA FOREIGN KEY (faktura_id) REFERENCES faktura (id)');
        $this->addSql('ALTER TABLE pozycja_faktury ADD CONSTRAINT FK_BDF8FFBEDA856BBE FOREIGN KEY (towar_id) REFERENCES towar (id)');
        $this->addSql('ALTER TABLE pozycja_paragonu ADD CONSTRAINT FK_36954E6D105EAD9 FOREIGN KEY (paragon_id) REFERENCES paragon (id)');
        $this->addSql('ALTER TABLE pozycja_paragonu ADD CONSTRAINT FK_36954E6DA856BBE FOREIGN KEY (towar_id) REFERENCES towar (id)');
        $this->addSql('ALTER TABLE promocja ADD CONSTRAINT FK_A6F6C147DA856BBE FOREIGN KEY (towar_id) REFERENCES towar (id)');
        $this->addSql('ALTER TABLE promocja ADD CONSTRAINT FK_A6F6C1477C5C4730 FOREIGN KEY (grupa_id) REFERENCES grupa_towarow (id)');
        $this->addSql('ALTER TABLE towar ADD CONSTRAINT FK_3A666264B9578690 FOREIGN KEY (stawka_vat_id) REFERENCES stawka_vat (id)');
        $this->addSql('ALTER TABLE towar ADD CONSTRAINT FK_3A6662647C5C4730 FOREIGN KEY (grupa_id) REFERENCES grupa_towarow (id)');
        $this->addSql('ALTER TABLE uzytkownik ADD CONSTRAINT FK_9EF018565961B5FB FOREIGN KEY (rola_id) REFERENCES rola (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE dokument_sklepowy DROP FOREIGN KEY FK_C1F351EFABC9C8DA');
        $this->addSql('ALTER TABLE dokument_sklepowy DROP FOREIGN KEY FK_C1F351EFA7589036');
        $this->addSql('ALTER TABLE dokument_sklepowy DROP FOREIGN KEY FK_C1F351EFFA4041AB');
        $this->addSql('ALTER TABLE dokument_sklepowy DROP FOREIGN KEY FK_C1F351EF528FACE6');
        $this->addSql('ALTER TABLE dokument_sklepowy DROP FOREIGN KEY FK_C1F351EF14D7089');
        $this->addSql('ALTER TABLE dostawca DROP FOREIGN KEY FK_6BD8F35DF128501D');
        $this->addSql('ALTER TABLE faktura DROP FOREIGN KEY FK_C99BEBC85975C170');
        $this->addSql('ALTER TABLE faktura DROP FOREIGN KEY FK_C99BEBC811B6598B');
        $this->addSql('ALTER TABLE faktura DROP FOREIGN KEY FK_C99BEBC8F128501D');
        $this->addSql('ALTER TABLE faktura DROP FOREIGN KEY FK_C99BEBC895ABEFF5');
        $this->addSql('ALTER TABLE faktura DROP FOREIGN KEY FK_C99BEBC8A233CB39');
        $this->addSql('ALTER TABLE klient DROP FOREIGN KEY FK_2B178638B5BC9020');
        $this->addSql('ALTER TABLE klient DROP FOREIGN KEY FK_2B178638F128501D');
        $this->addSql('ALTER TABLE paragon DROP FOREIGN KEY FK_B7D316F15975C170');
        $this->addSql('ALTER TABLE paragon DROP FOREIGN KEY FK_B7D316F111B6598B');
        $this->addSql('ALTER TABLE paragon DROP FOREIGN KEY FK_B7D316F1F128501D');
        $this->addSql('ALTER TABLE paragon DROP FOREIGN KEY FK_B7D316F195ABEFF5');
        $this->addSql('ALTER TABLE pozycja_dokumentu DROP FOREIGN KEY FK_9B6157C78E7DA2F');
        $this->addSql('ALTER TABLE pozycja_dokumentu DROP FOREIGN KEY FK_9B6157CDA856BBE');
        $this->addSql('ALTER TABLE pozycja_faktury DROP FOREIGN KEY FK_BDF8FFBE23AA62EA');
        $this->addSql('ALTER TABLE pozycja_faktury DROP FOREIGN KEY FK_BDF8FFBEDA856BBE');
        $this->addSql('ALTER TABLE pozycja_paragonu DROP FOREIGN KEY FK_36954E6D105EAD9');
        $this->addSql('ALTER TABLE pozycja_paragonu DROP FOREIGN KEY FK_36954E6DA856BBE');
        $this->addSql('ALTER TABLE promocja DROP FOREIGN KEY FK_A6F6C147DA856BBE');
        $this->addSql('ALTER TABLE promocja DROP FOREIGN KEY FK_A6F6C1477C5C4730');
        $this->addSql('ALTER TABLE towar DROP FOREIGN KEY FK_3A666264B9578690');
        $this->addSql('ALTER TABLE towar DROP FOREIGN KEY FK_3A6662647C5C4730');
        $this->addSql('ALTER TABLE uzytkownik DROP FOREIGN KEY FK_9EF018565961B5FB');
        $this->addSql('DROP TABLE adres');
        $this->addSql('DROP TABLE dokument_sklepowy');
        $this->addSql('DROP TABLE dostawca');
        $this->addSql('DROP TABLE faktura');
        $this->addSql('DROP TABLE grupa_towarow');
        $this->addSql('DROP TABLE klient');
        $this->addSql('DROP TABLE paragon');
        $this->addSql('DROP TABLE platnosc');
        $this->addSql('DROP TABLE pozycja_dokumentu');
        $this->addSql('DROP TABLE pozycja_faktury');
        $this->addSql('DROP TABLE pozycja_paragonu');
        $this->addSql('DROP TABLE promocja');
        $this->addSql('DROP TABLE rola');
        $this->addSql('DROP TABLE stawka_vat');
        $this->addSql('DROP TABLE towar');
        $this->addSql('DROP TABLE uzytkownik');
    }
}
