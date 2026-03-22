<?php

require_once 'helpers/Auth.php';
require_once 'helpers/View.php';
require_once 'models/Expense.php';
require_once 'models/ExpenseType.php';

class ExpenseController
{
    private $expenseModel;
    private $expenseTypeModel;
    private $currentUser;

    public function __construct()
    {
        Auth::requireRole('visiteur_medical');

        $this->expenseModel = new Expense();
        $this->expenseTypeModel = new ExpenseType();
        $this->currentUser = Auth::user();
    }

    public function index()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->handlePost();
        }

        $editExpense = null;
        if (isset($_GET['edit'])) {
            $editExpense = $this->expenseModel->getForVisitor((int) $_GET['edit'], $this->currentUser['id']);

            if (!$editExpense || !$this->isEditableStatus($editExpense['statut'])) {
                $_SESSION['error'] = 'Cette note de frais ne peut plus etre modifiee.';
                $this->redirect('index.php?controller=expense');
            }
        }

        View::render('expenses/index', [
            'title' => 'Notes de frais',
            'currentPage' => 'expense',
            'expenses' => $this->expenseModel->getByVisitor($this->currentUser['id']),
            'stats' => $this->expenseModel->getStatsByVisitor($this->currentUser['id']),
            'expenseTypes' => $this->expenseTypeModel->getAllActive(),
            'editExpense' => $editExpense,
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

        $_SESSION['error'] = 'Action inconnue sur les notes de frais.';
        $this->redirect('index.php?controller=expense');
    }

    private function create()
    {
        $payload = $this->validatePayload();
        if ($payload === null) {
            $this->redirect('index.php?controller=expense');
        }

        try {
            $this->expenseModel->create($payload);
            $_SESSION['message'] = 'Note de frais enregistree.';
        } catch (Throwable $exception) {
            $_SESSION['error'] = 'Impossible d enregistrer cette note de frais.';
        }

        $this->redirect('index.php?controller=expense');
    }

    private function update()
    {
        $id = (int) ($_POST['id'] ?? 0);
        $existing = $this->expenseModel->getForVisitor($id, $this->currentUser['id']);

        if (!$existing || !$this->isEditableStatus($existing['statut'])) {
            $_SESSION['error'] = 'Cette note de frais ne peut plus etre modifiee.';
            $this->redirect('index.php?controller=expense');
        }

        $payload = $this->validatePayload();
        if ($payload === null) {
            $this->redirect('index.php?controller=expense&edit=' . $id);
        }

        try {
            $this->expenseModel->update($id, $this->currentUser['id'], $payload);
            $_SESSION['message'] = 'Note de frais mise a jour.';
        } catch (Throwable $exception) {
            $_SESSION['error'] = 'Impossible de mettre a jour cette note de frais.';
        }

        $this->redirect('index.php?controller=expense');
    }

    private function delete()
    {
        $id = (int) ($_POST['id'] ?? 0);

        try {
            if (!$this->expenseModel->delete($id, $this->currentUser['id'])) {
                $_SESSION['error'] = 'Suppression impossible pour cette note de frais.';
                $this->redirect('index.php?controller=expense');
            }

            $_SESSION['message'] = 'Note de frais supprimee.';
        } catch (Throwable $exception) {
            $_SESSION['error'] = 'Impossible de supprimer cette note de frais.';
        }

        $this->redirect('index.php?controller=expense');
    }

    private function submit()
    {
        $id = (int) ($_POST['id'] ?? 0);

        try {
            if (!$this->expenseModel->submit($id, $this->currentUser['id'])) {
                $_SESSION['error'] = 'Soumission impossible pour cette note de frais.';
                $this->redirect('index.php?controller=expense');
            }

            $_SESSION['message'] = 'Note de frais soumise au service administratif.';
        } catch (Throwable $exception) {
            $_SESSION['error'] = 'Impossible de soumettre cette note de frais.';
        }

        $this->redirect('index.php?controller=expense');
    }

    private function validatePayload()
    {
        $typeFraisId = (int) ($_POST['type_frais_id'] ?? 0);
        $dateFrais = trim($_POST['date_frais'] ?? '');
        $libelle = trim($_POST['libelle'] ?? '');
        $quantite = (int) ($_POST['quantite'] ?? 0);
        $montantUnitaire = (float) ($_POST['montant_unitaire'] ?? 0);
        $justificatifRef = trim($_POST['justificatif_ref'] ?? '');

        if ($typeFraisId <= 0 || $dateFrais === '' || $libelle === '' || $quantite <= 0 || $montantUnitaire <= 0) {
            $_SESSION['error'] = 'Merci de remplir les informations obligatoires de la note de frais.';

            return null;
        }

        $date = DateTime::createFromFormat('Y-m-d', $dateFrais);
        if (!$date || $date->format('Y-m-d') !== $dateFrais) {
            $_SESSION['error'] = 'La date de frais est invalide.';

            return null;
        }

        return [
            'visiteur_id' => $this->currentUser['id'],
            'type_frais_id' => $typeFraisId,
            'date_frais' => $dateFrais,
            'libelle' => $libelle,
            'quantite' => $quantite,
            'montant_unitaire' => $montantUnitaire,
            'montant_total' => $quantite * $montantUnitaire,
            'justificatif_ref' => $justificatifRef !== '' ? $justificatifRef : null,
        ];
    }

    private function isEditableStatus($status)
    {
        return in_array($status, ['saisie', 'refusee'], true);
    }

    private function redirect($location)
    {
        header('Location: ' . $location);
        exit();
    }
}
