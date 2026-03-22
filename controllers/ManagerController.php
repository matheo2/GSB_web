<?php

require_once 'helpers/Auth.php';
require_once 'helpers/View.php';
require_once 'models/VisitReport.php';

class ManagerController
{
    private $reportModel;
    private $currentUser;

    public function __construct()
    {
        Auth::requireRole('responsable_secteur');

        $this->reportModel = new VisitReport();
        $this->currentUser = Auth::user();
    }

    public function index()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->reviewReport();
        }

        View::render('manager/index', [
            'title' => 'Validation manager',
            'currentPage' => 'manager',
            'stats' => $this->reportModel->getStatsByManager($this->currentUser['id']),
            'pendingReports' => $this->reportModel->getPendingByManager($this->currentUser['id']),
            'teamActivity' => $this->reportModel->getActivityByManager($this->currentUser['id']),
            'history' => $this->reportModel->getHistoryByManager($this->currentUser['id']),
        ]);
    }

    private function reviewReport()
    {
        $reportId = (int) ($_POST['report_id'] ?? 0);
        $decision = $_POST['decision'] ?? '';
        $comment = trim($_POST['commentaire_validation'] ?? '');

        if (!in_array($decision, ['valide', 'refuse'], true)) {
            $_SESSION['error'] = 'Decision de validation invalide.';
            $this->redirect('index.php?controller=manager');
        }

        if ($decision === 'refuse' && $comment === '') {
            $_SESSION['error'] = 'Un commentaire est attendu pour refuser un compte rendu.';
            $this->redirect('index.php?controller=manager');
        }

        $commentToSave = $comment !== '' ? $comment : null;

        try {
            if (!$this->reportModel->review($reportId, $this->currentUser['id'], $decision, $commentToSave)) {
                $_SESSION['error'] = 'Le compte rendu n est plus disponible pour validation.';
                $this->redirect('index.php?controller=manager');
            }

            $_SESSION['message'] = $decision === 'valide'
                ? 'Compte rendu valide.'
                : 'Compte rendu refuse et renvoye au visiteur.';
        } catch (Throwable $exception) {
            $_SESSION['error'] = 'Impossible de traiter ce compte rendu.';
        }

        $this->redirect('index.php?controller=manager');
    }

    private function redirect($location)
    {
        header('Location: ' . $location);
        exit();
    }
}
