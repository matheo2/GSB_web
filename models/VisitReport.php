<?php

require_once 'config/Database.php';

class VisitReport
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getByVisitor($visitorId)
    {
        $query = 'SELECT cr.*,
                         CONCAT(u.prenom, " ", u.nom) AS valide_par_nom
                  FROM comptes_rendus cr
                  LEFT JOIN users u ON u.id = cr.valide_par
                  WHERE cr.visiteur_id = :visiteur_id
                  ORDER BY cr.date_visite DESC, cr.created_at DESC';
        $stmt = $this->db->prepare($query);
        $stmt->execute(['visiteur_id' => $visitorId]);

        return $stmt->fetchAll();
    }

    public function getRecentByVisitor($visitorId, $limit = 5)
    {
        $query = 'SELECT cr.*
                  FROM comptes_rendus cr
                  WHERE cr.visiteur_id = :visiteur_id
                  ORDER BY cr.date_visite DESC, cr.created_at DESC
                  LIMIT ' . (int) $limit;
        $stmt = $this->db->prepare($query);
        $stmt->execute(['visiteur_id' => $visitorId]);

        return $stmt->fetchAll();
    }

    public function getForVisitor($id, $visitorId)
    {
        $query = 'SELECT *
                  FROM comptes_rendus
                  WHERE id = :id AND visiteur_id = :visiteur_id
                  LIMIT 1';
        $stmt = $this->db->prepare($query);
        $stmt->execute([
            'id' => $id,
            'visiteur_id' => $visitorId,
        ]);

        return $stmt->fetch();
    }

    public function create(array $data)
    {
        $query = 'INSERT INTO comptes_rendus (
                    reference,
                    visiteur_id,
                    responsable_id,
                    titre,
                    praticien_nom,
                    specialite,
                    date_visite,
                    lieu,
                    bilan,
                    suites_a_donner,
                    statut
                  ) VALUES (
                    :reference,
                    :visiteur_id,
                    :responsable_id,
                    :titre,
                    :praticien_nom,
                    :specialite,
                    :date_visite,
                    :lieu,
                    :bilan,
                    :suites_a_donner,
                    :statut
                  )';

        $stmt = $this->db->prepare($query);
        $stmt->execute([
            'reference' => $this->generateReference(),
            'visiteur_id' => $data['visiteur_id'],
            'responsable_id' => $data['responsable_id'],
            'titre' => $data['titre'],
            'praticien_nom' => $data['praticien_nom'],
            'specialite' => $data['specialite'],
            'date_visite' => $data['date_visite'],
            'lieu' => $data['lieu'],
            'bilan' => $data['bilan'],
            'suites_a_donner' => $data['suites_a_donner'],
            'statut' => 'brouillon',
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function update($id, $visitorId, array $data)
    {
        $query = 'UPDATE comptes_rendus
                  SET responsable_id = :responsable_id,
                      titre = :titre,
                      praticien_nom = :praticien_nom,
                      specialite = :specialite,
                      date_visite = :date_visite,
                      lieu = :lieu,
                      bilan = :bilan,
                      suites_a_donner = :suites_a_donner,
                      updated_at = NOW()
                  WHERE id = :id
                    AND visiteur_id = :visiteur_id
                    AND statut IN ("brouillon", "refuse")';

        $stmt = $this->db->prepare($query);

        return $stmt->execute([
            'id' => $id,
            'visiteur_id' => $visitorId,
            'responsable_id' => $data['responsable_id'],
            'titre' => $data['titre'],
            'praticien_nom' => $data['praticien_nom'],
            'specialite' => $data['specialite'],
            'date_visite' => $data['date_visite'],
            'lieu' => $data['lieu'],
            'bilan' => $data['bilan'],
            'suites_a_donner' => $data['suites_a_donner'],
        ]);
    }

    public function delete($id, $visitorId)
    {
        $query = 'DELETE FROM comptes_rendus
                  WHERE id = :id
                    AND visiteur_id = :visiteur_id
                    AND statut IN ("brouillon", "refuse")';
        $stmt = $this->db->prepare($query);
        $stmt->execute([
            'id' => $id,
            'visiteur_id' => $visitorId,
        ]);

        return $stmt->rowCount() > 0;
    }

    public function submit($id, $visitorId, $managerId)
    {
        $query = 'UPDATE comptes_rendus
                  SET statut = "soumis",
                      responsable_id = :responsable_id,
                      commentaire_validation = NULL,
                      valide_par = NULL,
                      valide_le = NULL,
                      updated_at = NOW()
                  WHERE id = :id
                    AND visiteur_id = :visiteur_id
                    AND statut IN ("brouillon", "refuse")';
        $stmt = $this->db->prepare($query);
        $stmt->execute([
            'id' => $id,
            'visiteur_id' => $visitorId,
            'responsable_id' => $managerId,
        ]);

        return $stmt->rowCount() > 0;
    }

    public function review($id, $managerId, $status, $comment)
    {
        $query = 'UPDATE comptes_rendus
                  SET statut = :statut,
                      commentaire_validation = :commentaire_validation,
                      valide_par = :valide_par,
                      valide_le = NOW(),
                      updated_at = NOW()
                  WHERE id = :id
                    AND responsable_id = :responsable_id
                    AND statut = "soumis"';
        $stmt = $this->db->prepare($query);
        $stmt->execute([
            'id' => $id,
            'responsable_id' => $managerId,
            'statut' => $status,
            'commentaire_validation' => $comment,
            'valide_par' => $managerId,
        ]);

        return $stmt->rowCount() > 0;
    }

    public function getPendingByManager($managerId)
    {
        $query = 'SELECT cr.*,
                         u.nom AS visiteur_nom,
                         u.prenom AS visiteur_prenom
                  FROM comptes_rendus cr
                  INNER JOIN users u ON u.id = cr.visiteur_id
                  WHERE cr.responsable_id = :responsable_id
                    AND cr.statut = "soumis"
                  ORDER BY cr.date_visite DESC, cr.created_at DESC';
        $stmt = $this->db->prepare($query);
        $stmt->execute(['responsable_id' => $managerId]);

        return $stmt->fetchAll();
    }

    public function getHistoryByManager($managerId, $limit = 20)
    {
        $query = 'SELECT cr.*,
                         u.nom AS visiteur_nom,
                         u.prenom AS visiteur_prenom,
                         CONCAT(v.prenom, " ", v.nom) AS valide_par_nom
                  FROM comptes_rendus cr
                  INNER JOIN users u ON u.id = cr.visiteur_id
                  LEFT JOIN users v ON v.id = cr.valide_par
                  WHERE cr.responsable_id = :responsable_id
                  ORDER BY cr.updated_at DESC
                  LIMIT ' . (int) $limit;
        $stmt = $this->db->prepare($query);
        $stmt->execute(['responsable_id' => $managerId]);

        return $stmt->fetchAll();
    }

    public function getActivityByManager($managerId)
    {
        $query = 'SELECT u.id,
                         u.nom,
                         u.prenom,
                         COUNT(cr.id) AS total_comptes_rendus,
                         COALESCE(SUM(CASE WHEN cr.statut = "soumis" THEN 1 ELSE 0 END), 0) AS comptes_rendus_soumis,
                         COALESCE(SUM(CASE WHEN cr.statut = "valide" THEN 1 ELSE 0 END), 0) AS comptes_rendus_valides,
                         COALESCE(SUM(CASE WHEN cr.statut = "refuse" THEN 1 ELSE 0 END), 0) AS comptes_rendus_refuses,
                         MAX(cr.updated_at) AS derniere_activite
                  FROM users u
                  LEFT JOIN comptes_rendus cr ON cr.visiteur_id = u.id
                  WHERE u.role = "visiteur_medical"
                    AND u.manager_id = :manager_id
                    AND u.actif = 1
                  GROUP BY u.id, u.nom, u.prenom
                  ORDER BY u.nom ASC, u.prenom ASC';
        $stmt = $this->db->prepare($query);
        $stmt->execute(['manager_id' => $managerId]);

        return $stmt->fetchAll();
    }

    public function getStatsByVisitor($visitorId)
    {
        $query = 'SELECT COUNT(*) AS total,
                         COALESCE(SUM(CASE WHEN statut = "brouillon" THEN 1 ELSE 0 END), 0) AS brouillon,
                         COALESCE(SUM(CASE WHEN statut = "soumis" THEN 1 ELSE 0 END), 0) AS soumis,
                         COALESCE(SUM(CASE WHEN statut = "valide" THEN 1 ELSE 0 END), 0) AS valide,
                         COALESCE(SUM(CASE WHEN statut = "refuse" THEN 1 ELSE 0 END), 0) AS refuse
                  FROM comptes_rendus
                  WHERE visiteur_id = :visiteur_id';
        $stmt = $this->db->prepare($query);
        $stmt->execute(['visiteur_id' => $visitorId]);

        return $stmt->fetch();
    }

    public function getStatsByManager($managerId)
    {
        $query = 'SELECT COUNT(*) AS total,
                         COALESCE(SUM(CASE WHEN statut = "soumis" THEN 1 ELSE 0 END), 0) AS soumis,
                         COALESCE(SUM(CASE WHEN statut = "valide" THEN 1 ELSE 0 END), 0) AS valide,
                         COALESCE(SUM(CASE WHEN statut = "refuse" THEN 1 ELSE 0 END), 0) AS refuse
                  FROM comptes_rendus
                  WHERE responsable_id = :responsable_id';
        $stmt = $this->db->prepare($query);
        $stmt->execute(['responsable_id' => $managerId]);
        $stats = $stmt->fetch();

        $stats['visiteurs'] = $this->countDistinctVisitorsForManager($managerId);

        return $stats;
    }

    private function countDistinctVisitorsForManager($managerId)
    {
        $query = 'SELECT COUNT(*)
                  FROM users
                  WHERE role = "visiteur_medical"
                    AND manager_id = :manager_id
                    AND actif = 1';
        $stmt = $this->db->prepare($query);
        $stmt->execute(['manager_id' => $managerId]);

        return (int) $stmt->fetchColumn();
    }

    private function generateReference()
    {
        $prefix = date('Ym');
        $query = 'SELECT COUNT(*) FROM comptes_rendus WHERE DATE_FORMAT(created_at, "%Y%m") = :periode';
        $stmt = $this->db->prepare($query);
        $stmt->execute(['periode' => $prefix]);
        $next = (int) $stmt->fetchColumn() + 1;

        return sprintf('CRV-%s-%03d', $prefix, $next);
    }
}
