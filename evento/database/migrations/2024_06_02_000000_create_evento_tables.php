<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('evenements', function (Blueprint $table) {
            $table->id();
            $table->string('titre', 200);
            $table->text('description')->nullable();
            $table->string('categorie', 100)->nullable();
            $table->dateTime('date_evenement');
            $table->string('lieu', 200)->nullable();
            $table->integer('capacite_max');
            $table->integer('nb_inscrits')->default(0);
            $table->enum('statut', ['ouvert', 'complet', 'annule'])->default('ouvert');
            $table->decimal('note_moyenne', 3, 2)->default(0.00);
            $table->foreignId('createur_id')->nullable()->constrained('utilisateurs')->onDelete('set null');
            $table->timestamps();
        });

        Schema::create('participations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('utilisateur_id')->constrained('utilisateurs')->onDelete('cascade');
            $table->foreignId('evenement_id')->constrained('evenements')->onDelete('cascade');
            $table->timestamp('date_inscription')->useCurrent();
            $table->enum('statut', ['inscrit', 'annule'])->default('inscrit');
            $table->timestamps();
            });

        Schema::create('evaluations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('utilisateur_id')->constrained('utilisateurs')->onDelete('cascade');
            $table->foreignId('evenement_id')->constrained('evenements')->onDelete('cascade');
            $table->integer('note');
            $table->text('commentaire')->nullable();
            $table->timestamps();
        });

        Schema::create('logs_actions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('utilisateur_id')->nullable()->constrained('utilisateurs')->onDelete('set null');
            $table->string('action', 255);
            $table->text('details')->nullable();
            $table->timestamps();
        });

    }

    // private function createSqlObjects()
    // {
    //     if (DB::getDriverName() !== 'mysql') {
    //         return;
    //     }
    //     // Functions
    //     DB::unprepared("
    //         DROP FUNCTION IF EXISTS fn_note_moyenne;
    //         CREATE FUNCTION fn_note_moyenne(p_event_id INT) 
    //         RETURNS DECIMAL(3,2) DETERMINISTIC 
    //         BEGIN 
    //           DECLARE moyenne DECIMAL(3,2); 
    //           SELECT AVG(note) INTO moyenne FROM evaluations WHERE evenement_id = p_event_id; 
    //           RETURN IFNULL(moyenne, 0.00); 
    //         END;
    //     ");

    //     DB::unprepared("
    //         DROP FUNCTION IF EXISTS fn_est_complet;
    //         CREATE FUNCTION fn_est_complet(p_event_id INT) 
    //         RETURNS BOOLEAN DETERMINISTIC 
    //         BEGIN 
    //           DECLARE complet BOOLEAN; 
    //           SELECT (nb_inscrits >= capacite_max) INTO complet FROM evenements WHERE id = p_event_id; 
    //           RETURN complet; 
    //         END;
    //     ");

    //     DB::unprepared("
    //         DROP FUNCTION IF EXISTS fn_places_restantes;
    //         CREATE FUNCTION fn_places_restantes(p_event_id INT) 
    //         RETURNS INT DETERMINISTIC 
    //         BEGIN 
    //           DECLARE restantes INT; 
    //           SELECT (capacite_max - nb_inscrits) INTO restantes FROM evenements WHERE id = p_event_id; 
    //           RETURN GREATEST(restantes, 0); 
    //         END;
    //     ");

    //     // Procedures
    //     DB::unprepared("
    //         DROP PROCEDURE IF EXISTS sp_inscrire_utilisateur;
    //         CREATE PROCEDURE sp_inscrire_utilisateur( 
    //           IN p_user_id INT, IN p_event_id INT, OUT p_message VARCHAR(255) 
    //         ) 
    //         BEGIN 
    //           IF fn_est_complet(p_event_id) THEN 
    //             SET p_message = 'Événement complet'; 
    //           ELSEIF EXISTS (SELECT 1 FROM participations WHERE utilisateur_id=p_user_id AND evenement_id=p_event_id AND statut='inscrit') THEN 
    //             SET p_message = 'Déjà inscrit'; 
    //           ELSE 
    //             INSERT INTO participations (utilisateur_id, evenement_id) VALUES (p_user_id, p_event_id); 
    //             SET p_message = 'Inscription réussie'; 
    //           END IF; 
    //         END;
    //     ");

    //     DB::unprepared("
    //         DROP PROCEDURE IF EXISTS sp_annuler_inscription;
    //         CREATE PROCEDURE sp_annuler_inscription( 
    //           IN p_user_id INT, IN p_event_id INT, OUT p_message VARCHAR(255) 
    //         ) 
    //         BEGIN 
    //           IF EXISTS (SELECT 1 FROM participations WHERE utilisateur_id=p_user_id AND evenement_id=p_event_id AND statut='inscrit') THEN 
    //             UPDATE participations SET statut='annule' WHERE utilisateur_id=p_user_id AND evenement_id=p_event_id; 
    //             SET p_message = 'Annulation réussie'; 
    //           ELSE 
    //             SET p_message = 'Aucune inscription active'; 
    //           END IF; 
    //         END;
    //     ");

    //     DB::unprepared("
    //         DROP PROCEDURE IF EXISTS sp_archiver_evenements_passes;
    //         CREATE PROCEDURE sp_archiver_evenements_passes() 
    //         BEGIN 
    //           DECLARE done INT DEFAULT 0; 
    //           DECLARE v_id INT; 
    //           DECLARE cur CURSOR FOR SELECT id FROM evenements WHERE date_evenement < NOW() AND statut != 'annule'; 
    //           DECLARE CONTINUE HANDLER FOR NOT FOUND SET done = 1; 
    //           OPEN cur; 
    //           loop_archive: LOOP 
    //             FETCH cur INTO v_id; 
    //             IF done THEN LEAVE loop_archive; END IF; 
    //             UPDATE evenements SET statut='annule' WHERE id = v_id; 
    //             INSERT INTO logs_actions (action, details) VALUES ('archivage', CONCAT('Événement ', v_id, ' archivé')); 
    //           END LOOP; 
    //           CLOSE cur; 
    //         END;
    //     ");

    //     // Triggers
    //     DB::unprepared("
    //         DROP TRIGGER IF EXISTS trg_after_inscription;
    //         CREATE TRIGGER trg_after_inscription 
    //         AFTER INSERT ON participations FOR EACH ROW 
    //         BEGIN 
    //           IF NEW.statut = 'inscrit' THEN 
    //             UPDATE evenements SET nb_inscrits = nb_inscrits + 1 WHERE id = NEW.evenement_id; 
    //           END IF; 
    //         END;
    //     ");

    //     DB::unprepared("
    //         DROP TRIGGER IF EXISTS trg_before_inscription;
    //         CREATE TRIGGER trg_before_inscription 
    //         BEFORE INSERT ON participations FOR EACH ROW 
    //         BEGIN 
    //           IF fn_est_complet(NEW.evenement_id) THEN 
    //             SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Capacité maximale atteinte'; 
    //           END IF; 
    //         END;
    //     ");

    //     DB::unprepared("
    //         DROP TRIGGER IF EXISTS trg_after_annulation;
    //         CREATE TRIGGER trg_after_annulation 
    //         AFTER UPDATE ON participations FOR EACH ROW 
    //         BEGIN 
    //           IF NEW.statut = 'annule' AND OLD.statut = 'inscrit' THEN 
    //             UPDATE evenements SET nb_inscrits = GREATEST(nb_inscrits - 1, 0) WHERE id = NEW.evenement_id; 
    //           END IF; 
    //         END;
    //     ");

    //     DB::unprepared("
    //         DROP TRIGGER IF EXISTS trg_update_statut_complet;
    //         CREATE TRIGGER trg_update_statut_complet 
    //         AFTER UPDATE ON evenements FOR EACH ROW 
    //         BEGIN 
    //           IF NEW.nb_inscrits >= NEW.capacite_max AND NEW.statut = 'ouvert' THEN 
    //             UPDATE evenements SET statut = 'complet' WHERE id = NEW.id; 
    //           ELSEIF NEW.nb_inscrits < NEW.capacite_max AND NEW.statut = 'complet' THEN 
    //             UPDATE evenements SET statut = 'ouvert' WHERE id = NEW.id; 
    //           END IF; 
    //         END;
    //     ");

    //     DB::unprepared("
    //         DROP TRIGGER IF EXISTS trg_after_evaluation;
    //         CREATE TRIGGER trg_after_evaluation 
    //         AFTER INSERT ON evaluations FOR EACH ROW 
    //         BEGIN 
    //           UPDATE evenements SET note_moyenne = fn_note_moyenne(NEW.evenement_id) WHERE id = NEW.evenement_id; 
    //         END;
    //     ");

    //     DB::unprepared("
    //         DROP TRIGGER IF EXISTS trg_log_inscription;
    //         CREATE TRIGGER trg_log_inscription 
    //         AFTER INSERT ON participations FOR EACH ROW 
    //         BEGIN 
    //           INSERT INTO logs_actions (utilisateur_id, action, details) 
    //           VALUES (NEW.utilisateur_id, 'inscription', CONCAT('Inscrit à l événement ID ', NEW.evenement_id)); 
    //         END;
    //     ");
    // }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('logs_actions');
        Schema::dropIfExists('evaluations');
        Schema::dropIfExists('participations');
        Schema::dropIfExists('evenements');
        
        // DB::unprepared("DROP FUNCTION IF EXISTS fn_note_moyenne");
        // DB::unprepared("DROP FUNCTION IF EXISTS fn_est_complet");
        // DB::unprepared("DROP FUNCTION IF EXISTS fn_places_restantes");
        // DB::unprepared("DROP PROCEDURE IF EXISTS sp_inscrire_utilisateur");
        // DB::unprepared("DROP PROCEDURE IF EXISTS sp_annuler_inscription");
        // DB::unprepared("DROP PROCEDURE IF EXISTS sp_archiver_evenements_passes");
    }
};
