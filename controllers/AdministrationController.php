<?php

require_once 'helpers/Auth.php';
require_once 'helpers/View.php';
require_once 'models/Expense.php';

class AdministrationController
{
    private $expenseModel;
    private $currentUser;

    public function __construct()
    {
        Auth::requireRole('service_administratif');

        $this->expenseModel = new Expense();
        $this->currentUser = Auth::user();
    }

    public function index()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->reviewExpense();
        }

        View::render('administration/index', [
            'title' => 'Validation administrative',
            'currentPage' => 'administration',
            'stats' => $this->expenseModel->getStatsForAdministration(),
            'submittedExpenses' => $this->expenseModel->getSubmittedForAdministration(),
            'validatedExpenses' => $this->expenseModel->getValidatedForAdministration(),
            'processedExpenses' => $this->expenseModel->getProcessedForAdministration(),
        ]);
    }

    public function export()
    {
        $rows = $this->expenseModel->getExportData();

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="frais-traites-' . date('Ymd') . '.csv"');

        $output = fopen('php://output', 'w');
        fputcsv($output, [
            'Reference',
            'Visiteur',
            'Type',
            'Date frais',
            'Libelle',
            'Quantite',
            'Montant unitaire',
            'Montant total',
            'Statut',
            'Commentaire administratif',
            'Date remboursement',
            'Traite par',
            'Traite le',
        ], ';');

        foreach ($rows as $row) {
            fputcsv($output, [
                $row['reference'],
                $row['visiteur'],
                $row['type_frais'],
                $row['date_frais'],
                $row['libelle'],
                $row['quantite'],
                $row['montant_unitaire'],
                $row['montant_total'],
                $row['statut'],
                $row['commentaire_administratif'],
                $row['date_remboursement'],
                $row['traite_par'],
                $row['traite_le'],
            ], ';');
        }

        fclose($output);
        exit();
    }

    private function reviewExpense()
    {
        $expenseId = (int) ($_POST['expense_id'] ?? 0);
        $decision = $_POST['decision'] ?? '';
        $comment = trim($_POST['commentaire_administratif'] ?? '');
        $dateRemboursement = trim($_POST['date_remboursement'] ?? '');

        if (!in_array($decision, ['validee', 'refusee', 'remboursee'], true)) {
            $_SESSION['error'] = 'Decision administrative invalide.';
            $this->redirect('index.php?controller=administration');
        }

        if ($decision === 'refusee' && $comment === '') {
            $_SESSION['error'] = 'Un commentaire est attendu pour refuser une note de frais.';
            $this->redirect('index.php?controller=administration');
        }

        if ($decision === 'remboursee') {
            if ($dateRemboursement === '') {
                $dateRemboursement = date('Y-m-d');
            }

            $date = DateTime::createFromFormat('Y-m-d', $dateRemboursement);
            if (!$date || $date->format('Y-m-d') !== $dateRemboursement) {
                $_SESSION['error'] = 'La date de remboursement est invalide.';
                $this->redirect('index.php?controller=administration');
            }
        } else {
            $dateRemboursement = null;
        }

        $commentToSave = $comment !== '' ? $comment : null;

        try {
            if (!$this->expenseModel->review($expenseId, $this->currentUser['id'], $decision, $commentToSave, $dateRemboursement)) {
                $_SESSION['error'] = 'Le frais selectionne n est plus disponible pour cette action.';
                $this->redirect('index.php?controller=administration');
            }

            $messages = [
                'validee' => 'Note de frais validee.',
                'refusee' => 'Note de frais refusee.',
                'remboursee' => 'Remboursement enregistre.',
            ];

            $_SESSION['message'] = $messages[$decision];
        } catch (Throwable $exception) {
            $_SESSION['error'] = 'Impossible de traiter ce dossier de frais.';
        }
        $this->redirect('index.php?controller=administration');
    }

    private function redirect($location)
    {
        header('Location: ' . $location);
        exit();
    }
}
