<?php

require_once 'helpers/Auth.php';
require_once 'helpers/View.php';
require_once 'models/VisitReport.php';

class ReportController
{
    private $reportModel;
    private $currentUser;

    public function __construct()
    {
        Auth::requireRole('visiteur_medical');

        $this->reportModel = new VisitReport();
        $this->currentUser = Auth::user();
    }

    public function index()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->handlePost();
        }

        $editReport = null;
        if (isset($_GET['edit'])) {
            $editReport = $this->reportModel->getForVisitor((int) $_GET['edit'], $this->currentUser['id']);

            if (!$editReport || !$this->isEditableStatus($editReport['statut'])) {
                $_SESSION['error'] = 'Ce compte rendu ne peut plus etre modifie.';
                $this->redirect('index.php?controller=report');
            }
        }

        View::render('reports/index', [
            'title' => 'Comptes rendus',
            'currentPage' => 'report',
            'reports' => $this->reportModel->getByVisitor($this->currentUser['id']),
            'stats' => $this->reportModel->getStatsByVisitor($this->currentUser['id']),
            'editReport' => $editReport,
            'currentUser' => $this->currentUser,
        ]);
    }

    private function handlePost()
    {
        $action = $_POST['action'] ?? '';

        if ($action === 'create') {
            $this->create();
        }

        if ($action === 'update') {
            $this->update();
        }

        if ($action === 'delete') {
            $this->delete();
        }

        if ($action === 'submit') {
            $this->submit();
        }

        $_SESSION['error'] = 'Action inconnue sur les comptes rendus.';
        $this->redirect('index.php?controller=report');
    }

    private function create()
    {
        $payload = $this->validatePayload();
        if ($payload === null) {
            $this->redirect('index.php?controller=report');
        }

        try {
            $this->reportModel->create($payload);
            $_SESSION['message'] = 'Compte rendu enregistre en brouillon.';
        } catch (Throwable $exception) {
            $_SESSION['error'] = 'Impossible d enregistrer le compte rendu pour le moment.';
        }

        $this->redirect('index.php?controller=report');
    }

    private function update()
    {
        $id = (int) ($_POST['id'] ?? 0);
        $existing = $this->reportModel->getForVisitor($id, $this->currentUser['id']);

        if (!$existing || !$this->isEditableStatus($existing['statut'])) {
            $_SESSION['error'] = 'Ce compte rendu ne peut plus etre modifie.';
            $this->redirect('index.php?controller=report');
        }

        $payload = $this->validatePayload();
        if ($payload === null) {
            $this->redirect('index.php?controller=report&edit=' . $id);
        }

        try {
            $this->reportModel->update($id, $this->currentUser['id'], $payload);
            $_SESSION['message'] = 'Compte rendu mis a jour.';
        } catch (Throwable $exception) {
            $_SESSION['error'] = 'Impossible de mettre a jour ce compte rendu.';
        }

        $this->redirect('index.php?controller=report');
    }

    private function delete()
    {
        $id = (int) ($_POST['id'] ?? 0);

        try {
            if (!$this->reportModel->delete($id, $this->currentUser['id'])) {
                $_SESSION['error'] = 'Suppression impossible pour ce compte rendu.';
                $this->redirect('index.php?controller=report');
            }

            $_SESSION['message'] = 'Compte rendu supprime.';
        } catch (Throwable $exception) {
            $_SESSION['error'] = 'Impossible de supprimer ce compte rendu.';
        }

        $this->redirect('index.php?controller=report');
    }

    private function submit()
    {
        if (empty($this->currentUser['manager_id'])) {
            $_SESSION['error'] = 'Aucun responsable secteur n est rattache a votre compte.';
            $this->redirect('index.php?controller=report');
        }

        $id = (int) ($_POST['id'] ?? 0);

        try {
            if (!$this->reportModel->submit($id, $this->currentUser['id'], $this->currentUser['manager_id'])) {
                $_SESSION['error'] = 'Soumission impossible pour ce compte rendu.';
                $this->redirect('index.php?controller=report');
            }

            $_SESSION['message'] = 'Compte rendu soumis pour validation.';
        } catch (Throwable $exception) {
            $_SESSION['error'] = 'Impossible de soumettre ce compte rendu.';
        }

        $this->redirect('index.php?controller=report');
    }

    private function validatePayload()
    {
        $titre = trim($_POST['titre'] ?? '');
        $praticienNom = trim($_POST['praticien_nom'] ?? '');
        $specialite = trim($_POST['specialite'] ?? '');
        $dateVisite = trim($_POST['date_visite'] ?? '');
        $lieu = trim($_POST['lieu'] ?? '');
        $bilan = trim($_POST['bilan'] ?? '');
        $suites = trim($_POST['suites_a_donner'] ?? '');

        if ($titre === '' || $praticienNom === '' || $specialite === '' || $dateVisite === '' || $lieu === '' || $bilan === '') {
            $_SESSION['error'] = 'Merci de remplir tous les champs obligatoires du compte rendu.';

            return null;
        }

        $date = DateTime::createFromFormat('Y-m-d', $dateVisite);
        if (!$date || $date->format('Y-m-d') !== $dateVisite) {
            $_SESSION['error'] = 'La date de visite est invalide.';

            return null;
        }

        return [
            'visiteur_id' => $this->currentUser['id'],
            'responsable_id' => $this->currentUser['manager_id'] ?: null,
            'titre' => $titre,
            'praticien_nom' => $praticienNom,
            'specialite' => $specialite,
            'date_visite' => $dateVisite,
            'lieu' => $lieu,
            'bilan' => $bilan,
            'suites_a_donner' => $suites !== '' ? $suites : null,
        ];
    }

    private function isEditableStatus($status)
    {
        return in_array($status, ['brouillon', 'refuse'], true);
    }

    private function redirect($location)
    {
        header('Location: ' . $location);
        exit();
    }
}
