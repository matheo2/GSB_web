<?php

require_once 'helpers/Auth.php';
require_once 'helpers/View.php';
require_once 'models/User.php';
require_once 'models/VisitReport.php';
require_once 'models/Expense.php';

class DashboardController
{
    private $currentUser;
    private $userModel;
    private $reportModel;
    private $expenseModel;

    public function __construct()
    {
        Auth::requireAuth();

        $this->currentUser = Auth::user();
        $this->userModel = new User();
        $this->reportModel = new VisitReport();
        $this->expenseModel = new Expense();
    }

    public function index()
    {
        $role = $this->currentUser['role'];
        $cards = [];
        $recentReports = [];
        $recentExpenses = [];
        $pendingReports = [];
        $teamActivity = [];
        $submittedExpenses = [];
        $validatedExpenses = [];
        $processedExpenses = [];

        if ($role === 'visiteur_medical') {
            $reportStats = $this->reportModel->getStatsByVisitor($this->currentUser['id']);
            $expenseStats = $this->expenseModel->getStatsByVisitor($this->currentUser['id']);

            $cards = [
                ['label' => 'CR brouillons', 'value' => $reportStats['brouillon'], 'tone' => 'teal'],
                ['label' => 'CR soumis', 'value' => $reportStats['soumis'], 'tone' => 'blue'],
                ['label' => 'Frais saisis', 'value' => $expenseStats['saisie'], 'tone' => 'amber'],
                ['label' => 'Montant rembourse', 'value' => AppHelper::money($expenseStats['montant_rembourse']), 'tone' => 'green'],
            ];

            $recentReports = $this->reportModel->getRecentByVisitor($this->currentUser['id']);
            $recentExpenses = $this->expenseModel->getRecentByVisitor($this->currentUser['id']);
        } elseif ($role === 'responsable_secteur') {
            $reportStats = $this->reportModel->getStatsByManager($this->currentUser['id']);

            $cards = [
                ['label' => 'Visiteurs suivis', 'value' => $reportStats['visiteurs'], 'tone' => 'teal'],
                ['label' => 'CR a valider', 'value' => $reportStats['soumis'], 'tone' => 'blue'],
                ['label' => 'CR valides', 'value' => $reportStats['valide'], 'tone' => 'green'],
                ['label' => 'CR refuses', 'value' => $reportStats['refuse'], 'tone' => 'rose'],
            ];

            $pendingReports = array_slice($this->reportModel->getPendingByManager($this->currentUser['id']), 0, 5);
            $teamActivity = $this->reportModel->getActivityByManager($this->currentUser['id']);
        } elseif ($role === 'service_administratif') {
            $expenseStats = $this->expenseModel->getStatsForAdministration();
            $roleCounts = $this->userModel->getRoleCounts();

            $cards = [
                ['label' => 'Frais a analyser', 'value' => $expenseStats['soumise'], 'tone' => 'amber'],
                ['label' => 'Frais a rembourser', 'value' => $expenseStats['validee'], 'tone' => 'blue'],
                ['label' => 'Frais rembourses', 'value' => $expenseStats['remboursee'], 'tone' => 'green'],
                ['label' => 'Visiteurs actifs', 'value' => $roleCounts['visiteur_medical'], 'tone' => 'teal'],
            ];

            $submittedExpenses = array_slice($this->expenseModel->getSubmittedForAdministration(), 0, 5);
            $validatedExpenses = array_slice($this->expenseModel->getValidatedForAdministration(), 0, 5);
            $processedExpenses = $this->expenseModel->getProcessedForAdministration(5);
        }

        View::render('dashboard/index', [
            'title' => 'Tableau de bord',
            'currentPage' => 'dashboard',
            'cards' => $cards,
            'recentReports' => $recentReports,
            'recentExpenses' => $recentExpenses,
            'pendingReports' => $pendingReports,
            'teamActivity' => $teamActivity,
            'submittedExpenses' => $submittedExpenses,
            'validatedExpenses' => $validatedExpenses,
            'processedExpenses' => $processedExpenses,
            'currentUser' => $this->currentUser,
        ]);
    }
}
