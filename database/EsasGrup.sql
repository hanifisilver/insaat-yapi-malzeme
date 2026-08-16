-- =========================================================
-- Esaş Grup - Site + Admin Panel Veritabanı Mimarisi
-- Kurallar:
-- 1) Her tablo PascalCase
-- 2) Her tablonun ilk kolonu TabloAdıID
-- 3) Diğer kolonlar PascalCase
-- =========================================================

-- CREATE DATABASE IF NOT EXISTS `EsasGrup`
--   CHARACTER SET utf8mb4
--   COLLATE utf8mb4_turkish_ci;

-- USE `EsasGrup`;

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `ContactMessages`;
DROP TABLE IF EXISTS `SocialMedia`;
DROP TABLE IF EXISTS `CompanyInfo`;
DROP TABLE IF EXISTS `Projects`;
DROP TABLE IF EXISTS `ProjectCategories`;
DROP TABLE IF EXISTS `About`;
DROP TABLE IF EXISTS `Counters`;
DROP TABLE IF EXISTS `Services`;
DROP TABLE IF EXISTS `Logger`;
DROP TABLE IF EXISTS `Users`;

SET FOREIGN_KEY_CHECKS = 1;

-- ---------------------------------------------------------
-- 1) Users
-- Admin panele kullanıcı adı + şifre ile giren kullanıcılar
-- ---------------------------------------------------------
CREATE TABLE `Users` (
  `UsersID` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `Username` VARCHAR(60) NOT NULL,
  `Name` VARCHAR(120) NOT NULL,
  `Email` VARCHAR(150) NOT NULL,
  `Phone` VARCHAR(20) NOT NULL,
  `PasswordHash` VARCHAR(255) NOT NULL,
  `Role` VARCHAR(50) NOT NULL DEFAULT 'Editör',
  `IsActive` TINYINT(1) NOT NULL DEFAULT 1,
  `CreatedAt` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `UpdatedAt` DATETIME NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`UsersID`),
  UNIQUE KEY `UQ_Users_Username` (`Username`),
  UNIQUE KEY `UQ_Users_Email` (`Email`),
  UNIQUE KEY `UQ_Users_Phone` (`Phone`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

-- ---------------------------------------------------------
-- 2) Services
-- Ana sayfa / Hizmetlerimiz kartları
-- ---------------------------------------------------------
CREATE TABLE `Services` (
  `ServicesID` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `Title` VARCHAR(200) NOT NULL,
  `Description` TEXT NULL,
  `ImagePath` VARCHAR(255) NULL,
  `DetailImagePath` VARCHAR(255) NULL,
  `IconPath` VARCHAR(255) NULL,
  `DetailLink` VARCHAR(255) NULL,
  `IntroTextExtra` TEXT NULL,
  `HelpTitle` VARCHAR(200) NULL DEFAULT 'Size nasıl yardımcı olabiliriz?',
  `HelpText` TEXT NULL,
  `HelpTextExtra` TEXT NULL,
  `SortOrder` INT NOT NULL DEFAULT 0,
  `IsActive` TINYINT(1) NOT NULL DEFAULT 1,
  `CreatedAt` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `UpdatedAt` DATETIME NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`ServicesID`),
  KEY `IX_Services_IsActive_SortOrder` (`IsActive`, `SortOrder`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

-- ---------------------------------------------------------
-- 3) Counters
-- Ana sayfa sayaç / istatistik alanları
-- ---------------------------------------------------------
CREATE TABLE `Counters` (
  `CountersID` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `ValueText` VARCHAR(20) NOT NULL,
  `LabelTop` VARCHAR(100) NOT NULL,
  `LabelBottom` VARCHAR(100) NOT NULL,
  `SortOrder` INT NOT NULL DEFAULT 0,
  `IsActive` TINYINT(1) NOT NULL DEFAULT 1,
  `CreatedAt` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `UpdatedAt` DATETIME NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`CountersID`),
  KEY `IX_Counters_IsActive_SortOrder` (`IsActive`, `SortOrder`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

-- ---------------------------------------------------------
-- 4) About
-- Biz Kimiz / Hakkımızda içerik bloğu (tek kayıt mantığı)
-- ---------------------------------------------------------
CREATE TABLE `About` (
  `AboutID` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `Title` VARCHAR(150) NOT NULL,
  `BackText` VARCHAR(150) NULL,
  `YearValue` VARCHAR(10) NULL,
  `YearLabel` VARCHAR(50) NULL,
  `ShortDescription` TEXT NULL,
  `LongDescription` TEXT NULL,
  `ImagePath` VARCHAR(255) NULL,
  `ButtonText` VARCHAR(100) NULL,
  `ButtonLink` VARCHAR(255) NULL,
  `IsActive` TINYINT(1) NOT NULL DEFAULT 1,
  `CreatedAt` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `UpdatedAt` DATETIME NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`AboutID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

-- ---------------------------------------------------------
-- 5) ProjectCategories
-- Proje filtre sekmeleri (İç mekan, Yeni, Büyük yapı, Park...)
-- ---------------------------------------------------------
CREATE TABLE `ProjectCategories` (
  `ProjectCategoriesID` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `Name` VARCHAR(100) NOT NULL,
  `Slug` VARCHAR(120) NOT NULL,
  `SortOrder` INT NOT NULL DEFAULT 0,
  `IsActive` TINYINT(1) NOT NULL DEFAULT 1,
  `CreatedAt` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `UpdatedAt` DATETIME NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`ProjectCategoriesID`),
  UNIQUE KEY `UQ_ProjectCategories_Slug` (`Slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

-- ---------------------------------------------------------
-- 6) Projects
-- Projelerimiz galeri kartları
-- ---------------------------------------------------------
CREATE TABLE `Projects` (
  `ProjectsID` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `ProjectCategoriesID` INT UNSIGNED NULL,
  `Title` VARCHAR(200) NOT NULL,
  `Subtitle` VARCHAR(200) NULL,
  `ImagePath` VARCHAR(255) NULL,
  `DetailImagePath` VARCHAR(255) NULL,
  `DetailLink` VARCHAR(255) NULL,
  `IntroText` TEXT NULL,
  `IntroTextExtra` TEXT NULL,
  `GoalTitle` VARCHAR(200) NULL DEFAULT 'Ana hedefimiz',
  `GoalText` TEXT NULL,
  `ChallengesTitle` VARCHAR(200) NULL DEFAULT 'Zorluklarımıza bir göz atın',
  `ChallengesText` TEXT NULL,
  `SortOrder` INT NOT NULL DEFAULT 0,
  `IsActive` TINYINT(1) NOT NULL DEFAULT 1,
  `CreatedAt` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `UpdatedAt` DATETIME NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`ProjectsID`),
  KEY `IX_Projects_Category` (`ProjectCategoriesID`),
  KEY `IX_Projects_IsActive_SortOrder` (`IsActive`, `SortOrder`),
  CONSTRAINT `FK_Projects_ProjectCategories`
    FOREIGN KEY (`ProjectCategoriesID`)
    REFERENCES `ProjectCategories` (`ProjectCategoriesID`)
    ON UPDATE CASCADE
    ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

-- ---------------------------------------------------------
-- 7) CompanyInfo
-- Şirket / iletişim bilgileri (tek kayıt mantığı)
-- ---------------------------------------------------------
CREATE TABLE `CompanyInfo` (
  `CompanyInfoID` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `Title` VARCHAR(150) NULL,
  `Phone` VARCHAR(50) NULL,
  `Phone2` VARCHAR(50) NULL,
  `Phone3` VARCHAR(50) NULL,
  `Email` VARCHAR(150) NULL,
  `Hours` VARCHAR(120) NULL,
  `City` VARCHAR(120) NULL,
  `District` VARCHAR(120) NULL,
  `Address` TEXT NULL,
  `Note` VARCHAR(255) NULL,
  `MapEmbedUrl` TEXT NULL,
  `IsActive` TINYINT(1) NOT NULL DEFAULT 1,
  `CreatedAt` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `UpdatedAt` DATETIME NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`CompanyInfoID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

-- ---------------------------------------------------------
-- 8) SocialMedia
-- X, Facebook, LinkedIn, Instagram hesapları
-- ---------------------------------------------------------
CREATE TABLE `SocialMedia` (
  `SocialMediaID` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `CompanyInfoID` INT UNSIGNED NULL,
  `Platform` VARCHAR(50) NOT NULL,
  `Url` VARCHAR(255) NOT NULL,
  `IconClass` VARCHAR(100) NULL,
  `SortOrder` INT NOT NULL DEFAULT 0,
  `IsActive` TINYINT(1) NOT NULL DEFAULT 1,
  `CreatedAt` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `UpdatedAt` DATETIME NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`SocialMediaID`),
  KEY `IX_SocialMedia_CompanyInfoID` (`CompanyInfoID`),
  UNIQUE KEY `UQ_SocialMedia_Platform` (`Platform`),
  CONSTRAINT `FK_SocialMedia_CompanyInfo`
    FOREIGN KEY (`CompanyInfoID`)
    REFERENCES `CompanyInfo` (`CompanyInfoID`)
    ON UPDATE CASCADE
    ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

-- ---------------------------------------------------------
-- 9) ContactMessages
-- Siteden gelen iletişim formu mesajları
-- ---------------------------------------------------------
CREATE TABLE `ContactMessages` (
  `ContactMessagesID` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `Name` VARCHAR(120) NOT NULL,
  `Email` VARCHAR(150) NOT NULL,
  `Phone` VARCHAR(30) NULL,
  `Subject` VARCHAR(200) NULL,
  `Message` TEXT NOT NULL,
  `Status` VARCHAR(30) NOT NULL DEFAULT 'Yeni',
  `CreatedAt` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `UpdatedAt` DATETIME NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`ContactMessagesID`),
  KEY `IX_ContactMessages_Status_CreatedAt` (`Status`, `CreatedAt`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

-- ---------------------------------------------------------
-- 10) Logger
-- Aktivite ve hata logları
-- ---------------------------------------------------------
CREATE TABLE `Logger` (
  `LoggerID` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `LogType` VARCHAR(30) NOT NULL DEFAULT 'activity',
  `Level` VARCHAR(20) NOT NULL DEFAULT 'info',
  `Action` VARCHAR(80) NULL,
  `Module` VARCHAR(80) NULL,
  `Message` TEXT NOT NULL,
  `Page` VARCHAR(500) NULL,
  `LineNumber` INT NULL,
  `ErrorCode` VARCHAR(50) NULL,
  `ContextJson` LONGTEXT NULL,
  `UsersID` INT UNSIGNED NULL,
  `UserName` VARCHAR(120) NULL,
  `UserPhone` VARCHAR(20) NULL,
  `IpAddress` VARCHAR(64) NULL,
  `UserAgent` VARCHAR(500) NULL,
  `CreatedAt` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`LoggerID`),
  KEY `IX_Logger_LogType_CreatedAt` (`LogType`, `CreatedAt`),
  KEY `IX_Logger_UsersID` (`UsersID`),
  KEY `IX_Logger_Level` (`Level`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

-- =========================================================
-- Başlangıç verileri (seed)
-- Şifreler PHP password_hash ile üretilmiştir (admin:132456, mehmet:215805)
-- =========================================================

INSERT INTO `Users` (`Username`, `Name`, `Email`, `Phone`, `PasswordHash`, `Role`, `IsActive`) VALUES
('admin', 'Admin', 'admin@esasgrup.com', '05000000000', '$2y$10$q1nYpVmz1vBph/oBKHEpqu4ZXQYJoA2pJcnfcMY3Rfey6XqW..Xvy', 'Yönetici', 1),
('mehmet', 'Mehmet Hanif Gümüş', 'mehmet@esasgrup.com', '05345111341', '$2y$10$IS8VE/NmDqgmXrZPvmOo9uPJkCtLjWMTRaWkXfI8kdj8MWJ1DU8.C', 'Editör', 1);

INSERT INTO `Services` (`Title`, `Description`, `ImagePath`, `IconPath`, `DetailLink`, `SortOrder`, `IsActive`) VALUES
('Mühendislik teknikleri ve uygulama', 'Kaliteli mühendislik uygulamaları', 'assets/img/service/servicess1.png', 'assets/img/icon/services_icon1.png', 'services_details.php', 1, 1),
('Mühendislik teknikleri ve uygulama', 'Kaliteli mühendislik uygulamaları', 'assets/img/service/servicess2.png', 'assets/img/icon/services_icon1.png', 'services_details.php', 2, 1),
('Mühendislik teknikleri ve uygulama', 'Kaliteli mühendislik uygulamaları', 'assets/img/service/servicess3.png', 'assets/img/icon/services_icon1.png', 'services_details.php', 3, 1);

INSERT INTO `Counters` (`ValueText`, `LabelTop`, `LabelBottom`, `SortOrder`, `IsActive`) VALUES
('34', 'Makine', 'Ekipman', 1, 1),
('76', 'Makine', 'Ekipman', 2, 1),
('08', 'Makine', 'Ekipman', 3, 1);

INSERT INTO `About` (
  `Title`, `BackText`, `YearValue`, `YearLabel`,
  `ShortDescription`, `LongDescription`, `ImagePath`,
  `ButtonText`, `ButtonLink`, `IsActive`
) VALUES (
  'Biz kimiz',
  'Hakkımızda',
  '1994',
  'Kuruluş',
  'Kaliteli yapı malzemeleri ve güvenilir inşaat çözümleriyle sektörde fark yaratıyoruz. Müşteri memnuniyetini her zaman ön planda tutuyoruz.',
  'Yılların deneyimiyle inşaat projelerinize en uygun malzemeleri sunuyoruz. Geniş ürün yelpazemiz ve uzman ekibimizle ihtiyaçlarınıza özel çözümler üretiyoruz.',
  'assets/img/gallery/safe_in.png',
  'devamını oku',
  'about.php',
  1
);

INSERT INTO `ProjectCategories` (`Name`, `Slug`, `SortOrder`, `IsActive`) VALUES
('Tümü', 'all', 1, 1),
('İç mekan', 'interior', 2, 1),
('Yeni', 'recent', 3, 1),
('Büyük yapı', 'big-building', 4, 1),
('Park', 'park', 5, 1);

INSERT INTO `Projects` (
  `ProjectCategoriesID`, `Title`, `Subtitle`, `ImagePath`, `DetailImagePath`, `DetailLink`,
  `IntroText`, `IntroTextExtra`, `GoalTitle`, `GoalText`, `ChallengesTitle`, `ChallengesText`,
  `SortOrder`, `IsActive`
) VALUES
(4, 'Floride Kimya', 'Fabrika', 'assets/img/gallery/project1.png', 'assets/img/gallery/project_details.jpg', 'project_details.php?id=1',
 'Projeleriniz için en uygun yapı malzemelerini temin ediyor, uygulama aşamasında da teknik destek sağlıyoruz. Deneyimli ekibimiz her adımda yanınızda.',
 'Projeleriniz için en uygun yapı malzemelerini temin ediyor, uygulama aşamasında da teknik destek sağlıyoruz. Deneyimli ekibimiz her adımda yanınızda.',
 'Ana hedefimiz',
 'Projeleriniz için en uygun yapı malzemelerini temin ediyor, uygulama aşamasında da teknik destek sağlıyoruz. Deneyimli ekibimiz her adımda yanınızda.',
 'Zorluklarımıza bir göz atın',
 'Projeleriniz için en uygun yapı malzemelerini temin ediyor, uygulama aşamasında da teknik destek sağlıyoruz. Deneyimli ekibimiz her adımda yanınızda.',
 1, 1),
(2, 'Floride Kimya', 'Fabrika', 'assets/img/gallery/project2.png', 'assets/img/gallery/project_details.jpg', 'project_details.php?id=2',
 'Projeleriniz için en uygun yapı malzemelerini temin ediyor, uygulama aşamasında da teknik destek sağlıyoruz. Deneyimli ekibimiz her adımda yanınızda.',
 'Projeleriniz için en uygun yapı malzemelerini temin ediyor, uygulama aşamasında da teknik destek sağlıyoruz. Deneyimli ekibimiz her adımda yanınızda.',
 'Ana hedefimiz',
 'Projeleriniz için en uygun yapı malzemelerini temin ediyor, uygulama aşamasında da teknik destek sağlıyoruz. Deneyimli ekibimiz her adımda yanınızda.',
 'Zorluklarımıza bir göz atın',
 'Projeleriniz için en uygun yapı malzemelerini temin ediyor, uygulama aşamasında da teknik destek sağlıyoruz. Deneyimli ekibimiz her adımda yanınızda.',
 2, 1),
(3, 'Floride Kimya', 'Fabrika', 'assets/img/gallery/project3.png', 'assets/img/gallery/project_details.jpg', 'project_details.php?id=3',
 'Projeleriniz için en uygun yapı malzemelerini temin ediyor, uygulama aşamasında da teknik destek sağlıyoruz. Deneyimli ekibimiz her adımda yanınızda.',
 'Projeleriniz için en uygun yapı malzemelerini temin ediyor, uygulama aşamasında da teknik destek sağlıyoruz. Deneyimli ekibimiz her adımda yanınızda.',
 'Ana hedefimiz',
 'Projeleriniz için en uygun yapı malzemelerini temin ediyor, uygulama aşamasında da teknik destek sağlıyoruz. Deneyimli ekibimiz her adımda yanınızda.',
 'Zorluklarımıza bir göz atın',
 'Projeleriniz için en uygun yapı malzemelerini temin ediyor, uygulama aşamasında da teknik destek sağlıyoruz. Deneyimli ekibimiz her adımda yanınızda.',
 3, 1),
(4, 'Floride Kimya', 'Fabrika', 'assets/img/gallery/project4.png', 'assets/img/gallery/project_details.jpg', 'project_details.php?id=4',
 'Projeleriniz için en uygun yapı malzemelerini temin ediyor, uygulama aşamasında da teknik destek sağlıyoruz. Deneyimli ekibimiz her adımda yanınızda.',
 'Projeleriniz için en uygun yapı malzemelerini temin ediyor, uygulama aşamasında da teknik destek sağlıyoruz. Deneyimli ekibimiz her adımda yanınızda.',
 'Ana hedefimiz',
 'Projeleriniz için en uygun yapı malzemelerini temin ediyor, uygulama aşamasında da teknik destek sağlıyoruz. Deneyimli ekibimiz her adımda yanınızda.',
 'Zorluklarımıza bir göz atın',
 'Projeleriniz için en uygun yapı malzemelerini temin ediyor, uygulama aşamasında da teknik destek sağlıyoruz. Deneyimli ekibimiz her adımda yanınızda.',
 4, 1),
(5, 'Floride Kimya', 'Fabrika', 'assets/img/gallery/project5.png', 'assets/img/gallery/project_details.jpg', 'project_details.php?id=5',
 'Projeleriniz için en uygun yapı malzemelerini temin ediyor, uygulama aşamasında da teknik destek sağlıyoruz. Deneyimli ekibimiz her adımda yanınızda.',
 'Projeleriniz için en uygun yapı malzemelerini temin ediyor, uygulama aşamasında da teknik destek sağlıyoruz. Deneyimli ekibimiz her adımda yanınızda.',
 'Ana hedefimiz',
 'Projeleriniz için en uygun yapı malzemelerini temin ediyor, uygulama aşamasında da teknik destek sağlıyoruz. Deneyimli ekibimiz her adımda yanınızda.',
 'Zorluklarımıza bir göz atın',
 'Projeleriniz için en uygun yapı malzemelerini temin ediyor, uygulama aşamasında da teknik destek sağlıyoruz. Deneyimli ekibimiz her adımda yanınızda.',
 5, 1),
(2, 'Floride Kimya', 'Fabrika', 'assets/img/gallery/project6.png', 'assets/img/gallery/project_details.jpg', 'project_details.php?id=6',
 'Projeleriniz için en uygun yapı malzemelerini temin ediyor, uygulama aşamasında da teknik destek sağlıyoruz. Deneyimli ekibimiz her adımda yanınızda.',
 'Projeleriniz için en uygun yapı malzemelerini temin ediyor, uygulama aşamasında da teknik destek sağlıyoruz. Deneyimli ekibimiz her adımda yanınızda.',
 'Ana hedefimiz',
 'Projeleriniz için en uygun yapı malzemelerini temin ediyor, uygulama aşamasında da teknik destek sağlıyoruz. Deneyimli ekibimiz her adımda yanınızda.',
 'Zorluklarımıza bir göz atın',
 'Projeleriniz için en uygun yapı malzemelerini temin ediyor, uygulama aşamasında da teknik destek sağlıyoruz. Deneyimli ekibimiz her adımda yanınızda.',
 6, 1);

INSERT INTO `CompanyInfo` (
  `Title`, `Phone`, `Phone2`, `Phone3`, `Email`, `Hours`, `City`, `District`, `Address`, `Note`, `IsActive`
) VALUES (
  'İletişime Geçin',
  '+90 555 123 4567',
  NULL,
  NULL,
  'info@esasgrup.com',
  'Pzt - Cum 09:00 - 18:00',
  'İstanbul, Türkiye',
  'Kadıköy, İstanbul',
  'Örnek Mah. İnşaat Cad. No:721, İstanbul',
  'Sorularınızı istediğiniz zaman gönderin!',
  1
);

INSERT INTO `SocialMedia` (`CompanyInfoID`, `Platform`, `Url`, `IconClass`, `SortOrder`, `IsActive`) VALUES
(1, 'x', 'https://x.com/esasgrup', 'fab fa-twitter', 1, 1),
(1, 'facebook', 'https://facebook.com/esasgrup', 'fab fa-facebook-f', 2, 1),
(1, 'linkedin', 'https://linkedin.com/company/esasgrup', 'fab fa-linkedin-in', 3, 1),
(1, 'instagram', 'https://instagram.com/esasgrup', 'fab fa-instagram', 4, 1);
