-- Active: 1742527872960@@127.0.0.1@3306@around_the_clock_pfe_projet_laravel_react_2025_database_mysql
use around_the_clock_pfe_projet_laravel_react_2025_database_mysql;
alter table articles add column mapurl varchar(400);
ALTER TABLE articles ADD COLUMN status ENUM('en_attente', 'approuve', 'rejete') DEFAULT 'en_attente';
alter table users add column bio varchar(400);

-- Les triggers sont utilisés pour exécuter automatiquement certaines actions dans la base de données. Par exemple, un trigger pour mettre à jour un champ updated_at :--
CREATE TRIGGER update_article_timestamp
BEFORE UPDATE ON articles
FOR EACH ROW
SET NEW.updated_at = NOW();
-- trigger check user_id before update article
DELIMITER $$
CREATE TRIGGER check_user_before_update
BEFORE UPDATE ON articles
FOR EACH ROW
BEGIN
    -- Vérifie si l'utilisateur qui tente de mettre à jour est bien celui qui a créé l'article
    IF OLD.user_id != NEW.user_id THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Vous ne pouvez pas mettre à jour cet article, car vous n\'en êtes pas l\'auteur.';
    END IF;
END;
DELIMITER ;

-- procédure stockée qui compte le nombre d'abonnés pour un journalist_id donné.--
DELIMITER $$
CREATE PROCEDURE GetFollowersCount(IN journalist_id_pa INT)
BEGIN
    SELECT COUNT(*) AS followers_count
    FROM follows
    WHERE journalist_id = journalist_id_pa;
END $$
DELIMITER ;

CALL GetFollowersCount(2);
drop Procedure if EXISTS GetFollowersCount;

SELECT * FROM follows WHERE user_id = 37;

SELECT user_id, journalist_id, COUNT(*) as count
FROM follows
GROUP BY user_id, journalist_id
HAVING count > 1;

select * from likes;

-- Début de la transaction de vérification
START TRANSACTION;

-- Par exemple, vérification de l'existence de certaines tables ou colonnes
SELECT COUNT(*) FROM information_schema.columns WHERE table_name = 'articles' AND column_name = 'mapurl';
SELECT COUNT(*) FROM information_schema.columns WHERE table_name = 'articles' AND column_name = 'status';
SELECT COUNT(*) FROM information_schema.columns WHERE table_name = 'users' AND column_name = 'bio';

COMMIT;


