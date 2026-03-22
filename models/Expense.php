<?php

require_once 'config/Database.php';

class Expense
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getByVisitor($visitorId)
    {
        $query = 'SELECT f.*,
                         tf.libelle AS type_libelle,
                         CONCAT(u.prenom, " ", u.nom) AS traite_par_nom
                  FROM frais f
                  INNER JOIN types_frais tf ON tf.id = f.type_frais_id
                  LEFT JOIN users u ON u.id = f.traite_par
                  WHERE f.visiteur_id = :visiteur_id
                  ORDER BY f.date_frais DESC, f.created_at DESC';
        $stmt = $this->db->prepare($query);
        $stmt->execute(['visiteur_id' => $visitorId]);

        return $stmt->fetchAll();
    }

    public function getRecentByVisitor($visitorId, $limit = 5)
    {
        $query = 'SELECT f.*, tf.libelle AS type_libelle
                  FROM frais f
                  INNER JOIN types_frais tf ON tf.id = f.type_frais_id
                  WHERE f.visiteur_id = :visiteur_id
                  ORDER BY f.date_frais DESC, f.created_at DESC
                  LIMIT ' . (int) $limit;
        $stmt = $this->db->prepare($query);
        $stmt->execute(['visiteur_id' => $visitorId]);

        return $stmt->fetchAll();
    }

    public function getForVisitor($id, $visitorId)
    {
        $query = 'SELECT *
                  FROM frais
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
        $query = 'INSERT INTO frais (
                    reference,
                    visiteur_id,
                    type_frais_id,
                    date_frais,
                    libelle,
                    quantite,
                    montant_unitaire,
                    montant_total,
                    justificatif_ref,
                    statut
                  ) VALUES (
                    :reference,
                    :visiteur_id,
                    :type_frais_id,
                    :date_frais,
                    :libelle,
                    :quantite,
                    :montant_unitaire,
                    :montant_total,
                    :justificatif_ref,
                    :statut
                  )';

        $stmt = $this->db->prepare($query);
        $stmt->execute([
            'reference' => $this->generateReference(),
            'visiteur_id' => $data['visiteur_id'],
            'type_frais_id' => $data['type_frais_id'],
            'date_frais' => $data['date_frais'],
            'libelle' => $data['libelle'],
            'quantite' => $data['quantite'],
            'montant_unitaire' => $data['montant_unitaire'],
            'montant_total' => $data['montant_total'],
            'justificatif_ref' => $data['justificatif_ref'],
            'statut' => 'saisie',
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function update($id, $visitorId, array $data)
    {
        $query = 'UPDATE frais
                  SET type_frais_id = :type_frais_id,
                      date_frais = :date_frais,
                      libelle = :libelle,
                      quantite = :quantite,
                      montant_unitaire = :montant_unitaire,
                      montant_total = :montant_total,
                      justificatif_ref = :justificatif_ref,
                      updated_at = NOW()
                  WHERE id = :id
                    AND visiteur_id = :visiteur_id
                    AND statut IN ("saisie", "refusee")';

        $stmt = $this->db->prepare($query);

        return $stmt->execute([
            'id' => $id,
            'visiteur_id' => $visitorId,
            'type_frais_id' => $data['type_frais_id'],
            'date_frais' => $data['date_frais'],
            'libelle' => $data['libelle'],
            'quantite' => $data['quantite'],
            'montant_unitaire' => $data['montant_unitaire'],
            'montant_total' => $data['montant_total'],
            'justificatif_ref' => $data['justificatif_ref'],
        ]);
    }

    public function delete($id, $visitorId)
    {
        $query = 'DELETE FROM frais
                  WHERE id = :id
                    AND visiteur_id = :visiteur_id
                    AND statut IN ("saisie", "refusee")';
        $stmt = $this->db->prepare($query);
        $stmt->execute([
            'id' => $id,
            'visiteur_id' => $visitorId,
        ]);

        return $stmt->rowCount() > 0;
    }

    public function submit($id, $visitorId)
    {
        $query = 'UPDATE frais
                  SET statut = "soumise",
                      commentaire_administratif = NULL,
                      traite_par = NULL,
                      traite_le = NULL,
                      date_remboursement = NULL,
                      updated_at = NOW()
                  WHERE id = :id
                    AND visiteur_id = :visiteur_id
                    AND statut IN ("saisie", "refusee")';
        $stmt = $this->db->prepare($query);
        $stmt->execute([
            'id' => $id,
            'visiteur_id' => $visitorId,
        ]);

        return $stmt->rowCount() > 0;
    }

    public function review($id, $adminId, $decision, $comment, $reimbursementDate = null)
    {
        $expectedStatus = $decision === 'remboursee' ? 'validee' : 'soumise';
        $query = 'UPDATE frais
                  SET statut = :statut,
                      commentaire_administratif = :commentaire_administratif,
                      traite_par = :traite_par,
                      traite_le = NOW(),
                      date_remboursement = :date_remboursement,
                      updated_at = NOW()
                  WHERE id = :id
                    AND statut = :expected_status';
        $stmt = $this->db->prepare($query);
        $stmt->execute([
            'id' => $id,
            'statut' => $decision,
            'commentaire_administratif' => $comment,
            'traite_par' => $adminId,
            'date_remboursement' => $reimbursementDate,
            'expected_status' => $expectedStatus,
        ]);

        return $stmt->rowCount() > 0;
    }

    public function getSubmittedForAdministration()
    {
        $query = 'SELECT f.*,
                         tf.libelle AS type_libelle,
                         u.nom AS visiteur_nom,
                         u.prenom AS visiteur_prenom
                  FROM frais f
                  INNER JOIN types_frais tf ON tf.id = f.type_frais_id
                  INNER JOIN users u ON u.id = f.visiteur_id
                  WHERE f.statut = "soumise"
                  ORDER BY f.date_frais DESC, f.created_at DESC';

        return $this->db->query($query)->fetchAll();
    }

    public function getValidatedForAdministration()
    {
        $query = 'SELECT f.*,
                         tf.libelle AS type_libelle,
                         u.nom AS visiteur_nom,
                         u.prenom AS visiteur_prenom
                  FROM frais f
                  INNER JOIN types_frais tf ON tf.id = f.type_frais_id
                  INNER JOIN users u ON u.id = f.visiteur_id
                  WHERE f.statut = "validee"
                  ORDER BY f.traite_le DESC, f.date_frais DESC';

        return $this->db->query($query)->fetchAll();
    }

    public function getProcessedForAdministration($limit = 20)
    {
        $query = 'SELECT f.*,
                         tf.libelle AS type_libelle,
                         u.nom AS visiteur_nom,
                         u.prenom AS visiteur_prenom,
                         CONCAT(a.prenom, " ", a.nom) AS traite_par_nom
                  FROM frais f
                  INNER JOIN types_frais tf ON tf.id = f.type_frais_id
                  INNER JOIN users u ON u.id = f.visiteur_id
                  LEFT JOIN users a ON a.id = f.traite_par
                  WHERE f.statut IN ("validee", "refusee", "remboursee")
                  ORDER BY COALESCE(f.traite_le, f.updated_at) DESC
                  LIMIT ' . (int) $limit;

        return $this->db->query($query)->fetchAll();
    }

    public function getStatsByVisitor($visitorId)
    {
        $query = 'SELECT COUNT(*) AS total,
                         COALESCE(SUM(CASE WHEN statut = "saisie" THEN 1 ELSE 0 END), 0) AS saisie,
                         COALESCE(SUM(CASE WHEN statut = "soumise" THEN 1 ELSE 0 END), 0) AS soumise,
                         COALESCE(SUM(CASE WHEN statut = "validee" THEN 1 ELSE 0 END), 0) AS validee,
                         COALESCE(SUM(CASE WHEN statut = "refusee" THEN 1 ELSE 0 END), 0) AS refusee,
                         COALESCE(SUM(CASE WHEN statut = "remboursee" THEN 1 ELSE 0 END), 0) AS remboursee,
                         COALESCE(SUM(CASE WHEN statut = "remboursee" THEN montant_total ELSE 0 END), 0) AS montant_rembourse
                  FROM frais
                  WHERE visiteur_id = :visiteur_id';
        $stmt = $this->db->prepare($query);
        $stmt->execute(['visiteur_id' => $visitorId]);

        return $stmt->fetch();
    }

    public function getStatsForAdministration()
    {
        $query = 'SELECT COUNT(*) AS total,
                         COALESCE(SUM(CASE WHEN statut = "soumise" THEN 1 ELSE 0 END), 0) AS soumise,
                         COALESCE(SUM(CASE WHEN statut = "validee" THEN 1 ELSE 0 END), 0) AS validee,
                         COALESCE(SUM(CASE WHEN statut = "refusee" THEN 1 ELSE 0 END), 0) AS refusee,
                         COALESCE(SUM(CASE WHEN statut = "remboursee" THEN 1 ELSE 0 END), 0) AS remboursee,
                         COALESCE(SUM(CASE WHEN statut = "remboursee" THEN montant_total ELSE 0 END), 0) AS montant_rembourse
                  FROM frais';

        return $this->db->query($query)->fetch();
    }

    public function getExportData()
    {
        $query = 'SELECT f.reference,
                         CONCAT(u.prenom, " ", u.nom) AS visiteur,
                         tf.libelle AS type_frais,
                         f.date_frais,
                         f.libelle,
                         f.quantite,
                         f.montant_unitaire,
                         f.montant_total,
                         f.statut,
                         f.commentaire_administratif,
                         f.date_remboursement,
                         CONCAT(a.prenom, " ", a.nom) AS traite_par,
                         f.traite_le
                  FROM frais f
                  INNER JOIN users u ON u.id = f.visiteur_id
                  INNER JOIN types_frais tf ON tf.id = f.type_frais_id
                  LEFT JOIN users a ON a.id = f.traite_par
                  WHERE f.statut IN ("validee", "refusee", "remboursee")
                  ORDER BY COALESCE(f.traite_le, f.updated_at) DESC';

        return $this->db->query($query)->fetchAll();
    }

    private function generateReference()
    {
        $prefix = date('Ym');
        $query = 'SELECT COUNT(*) FROM frais WHERE DATE_FORMAT(created_at, "%Y%m") = :periode';
        $stmt = $this->db->prepare($query);
        $stmt->execute(['periode' => $prefix]);
        $next = (int) $stmt->fetchColumn() + 1;

        return sprintf('FRA-%s-%03d', $prefix, $next);
    }
}
