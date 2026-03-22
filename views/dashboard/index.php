<?php $user = $currentUser; ?>

<section class="hero-card mb-4">
    <div>
        <span class="hero-kicker">GSB Suivi commercial et administratif</span>
        <h1 class="h3 mb-2">Tableau de bord</h1>
        <p class="mb-0 text-muted">
            Bonjour <?php echo htmlspecialchars($user['prenom'] . ' ' . $user['nom']); ?>.
            Vous utilisez l'espace web en tant que <?php echo htmlspecialchars(AppHelper::roleLabel($user['role'])); ?>.
        </p>
    </div>
    <div class="hero-meta">
        <span class="meta-chip"><i class="bi bi-person-badge"></i> <?php echo htmlspecialchars($user['login']); ?></span>
        <span class="meta-chip"><i class="bi bi-envelope"></i> <?php echo htmlspecialchars($user['email']); ?></span>
    </div>
</section>

<section class="row g-4 mb-4">
    <?php foreach ($cards as $card): ?>
        <div class="col-md-6 col-xl-3">
            <article class="stat-card tone-<?php echo htmlspecialchars($card['tone']); ?>">
                <div class="stat-label"><?php echo htmlspecialchars($card['label']); ?></div>
                <div class="stat-value"><?php echo htmlspecialchars((string) $card['value']); ?></div>
            </article>
        </div>
    <?php endforeach; ?>
</section>

<?php if ($user['role'] === 'visiteur_medical'): ?>
    <section class="row g-4">
        <div class="col-lg-6">
            <article class="surface-card h-100">
                <div class="section-heading">
                    <div>
                        <h2 class="h5 mb-1">Mes derniers comptes rendus</h2>
                        <p class="text-muted mb-0">Suivi de vos visites et de leur validation.</p>
                    </div>
                    <a href="index.php?controller=report" class="btn btn-outline-primary btn-sm">Ouvrir</a>
                </div>
                <?php if (empty($recentReports)): ?>
                    <div class="empty-state">Aucun compte rendu pour le moment.</div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table align-middle table-clean">
                            <thead>
                                <tr><th>Reference</th><th>Date</th><th>Praticien</th><th>Statut</th></tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentReports as $report): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($report['reference']); ?></td>
                                        <td><?php echo htmlspecialchars(AppHelper::date($report['date_visite'])); ?></td>
                                        <td><?php echo htmlspecialchars($report['praticien_nom']); ?></td>
                                        <td><span class="status-pill <?php echo htmlspecialchars(AppHelper::reportStatusClass($report['statut'])); ?>"><?php echo htmlspecialchars(AppHelper::reportStatusLabel($report['statut'])); ?></span></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </article>
        </div>
        <div class="col-lg-6">
            <article class="surface-card h-100">
                <div class="section-heading">
                    <div>
                        <h2 class="h5 mb-1">Mes dernieres notes de frais</h2>
                        <p class="text-muted mb-0">Suivi des saisies, validations et remboursements.</p>
                    </div>
                    <a href="index.php?controller=expense" class="btn btn-outline-primary btn-sm">Ouvrir</a>
                </div>
                <?php if (empty($recentExpenses)): ?>
                    <div class="empty-state">Aucune note de frais pour le moment.</div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table align-middle table-clean">
                            <thead>
                                <tr><th>Reference</th><th>Date</th><th>Type</th><th>Montant</th><th>Statut</th></tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentExpenses as $expense): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($expense['reference']); ?></td>
                                        <td><?php echo htmlspecialchars(AppHelper::date($expense['date_frais'])); ?></td>
                                        <td><?php echo htmlspecialchars($expense['type_libelle']); ?></td>
                                        <td><?php echo htmlspecialchars(AppHelper::money($expense['montant_total'])); ?></td>
                                        <td><span class="status-pill <?php echo htmlspecialchars(AppHelper::expenseStatusClass($expense['statut'])); ?>"><?php echo htmlspecialchars(AppHelper::expenseStatusLabel($expense['statut'])); ?></span></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </article>
        </div>
    </section>
<?php endif; ?>

<?php if ($user['role'] === 'responsable_secteur'): ?>
    <section class="row g-4">
        <div class="col-lg-7">
            <article class="surface-card h-100">
                <div class="section-heading">
                    <div>
                        <h2 class="h5 mb-1">Comptes rendus en attente</h2>
                        <p class="text-muted mb-0">Les derniers comptes rendus soumis par votre equipe.</p>
                    </div>
                    <a href="index.php?controller=manager" class="btn btn-outline-primary btn-sm">Traiter</a>
                </div>
                <?php if (empty($pendingReports)): ?>
                    <div class="empty-state">Aucun compte rendu en attente de validation.</div>
                <?php else: ?>
                    <div class="stack-list">
                        <?php foreach ($pendingReports as $report): ?>
                            <article class="stack-item">
                                <div class="d-flex justify-content-between align-items-start gap-3">
                                    <div>
                                        <h3 class="h6 mb-1"><?php echo htmlspecialchars($report['reference']); ?></h3>
                                        <p class="text-muted mb-1"><?php echo htmlspecialchars($report['visiteur_prenom'] . ' ' . $report['visiteur_nom']); ?> • <?php echo htmlspecialchars(AppHelper::date($report['date_visite'])); ?></p>
                                        <p class="mb-0"><?php echo htmlspecialchars(AppHelper::shortText($report['bilan'], 180)); ?></p>
                                    </div>
                                    <span class="status-pill <?php echo htmlspecialchars(AppHelper::reportStatusClass($report['statut'])); ?>"><?php echo htmlspecialchars(AppHelper::reportStatusLabel($report['statut'])); ?></span>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </article>
        </div>
        <div class="col-lg-5">
            <article class="surface-card h-100">
                <div class="section-heading">
                    <div>
                        <h2 class="h5 mb-1">Activite par visiteur</h2>
                        <p class="text-muted mb-0">Vue simple de l'avancement de vos visiteurs.</p>
                    </div>
                </div>
                <?php if (empty($teamActivity)): ?>
                    <div class="empty-state">Aucun visiteur rattache.</div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table align-middle table-clean">
                            <thead>
                                <tr><th>Visiteur</th><th>Soumis</th><th>Valides</th><th>Refuses</th></tr>
                            </thead>
                            <tbody>
                                <?php foreach ($teamActivity as $activity): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($activity['prenom'] . ' ' . $activity['nom']); ?></td>
                                        <td><?php echo htmlspecialchars((string) $activity['comptes_rendus_soumis']); ?></td>
                                        <td><?php echo htmlspecialchars((string) $activity['comptes_rendus_valides']); ?></td>
                                        <td><?php echo htmlspecialchars((string) $activity['comptes_rendus_refuses']); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </article>
        </div>
    </section>
<?php endif; ?>

<?php if ($user['role'] === 'service_administratif'): ?>
    <section class="row g-4">
        <div class="col-lg-6">
            <article class="surface-card h-100">
                <div class="section-heading">
                    <div>
                        <h2 class="h5 mb-1">Frais a analyser</h2>
                        <p class="text-muted mb-0">Les derniers dossiers soumis au service administratif.</p>
                    </div>
                    <a href="index.php?controller=administration" class="btn btn-outline-primary btn-sm">Traiter</a>
                </div>
                <?php if (empty($submittedExpenses)): ?>
                    <div class="empty-state">Aucune note de frais soumise.</div>
                <?php else: ?>
                    <div class="stack-list">
                        <?php foreach ($submittedExpenses as $expense): ?>
                            <article class="stack-item">
                                <div class="d-flex justify-content-between align-items-start gap-3">
                                    <div>
                                        <h3 class="h6 mb-1"><?php echo htmlspecialchars($expense['reference']); ?></h3>
                                        <p class="text-muted mb-1"><?php echo htmlspecialchars($expense['visiteur_prenom'] . ' ' . $expense['visiteur_nom']); ?> • <?php echo htmlspecialchars($expense['type_libelle']); ?></p>
                                        <p class="mb-0"><?php echo htmlspecialchars(AppHelper::money($expense['montant_total'])); ?></p>
                                    </div>
                                    <span class="status-pill <?php echo htmlspecialchars(AppHelper::expenseStatusClass($expense['statut'])); ?>"><?php echo htmlspecialchars(AppHelper::expenseStatusLabel($expense['statut'])); ?></span>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </article>
        </div>
        <div class="col-lg-6">
            <article class="surface-card h-100">
                <div class="section-heading">
                    <div>
                        <h2 class="h5 mb-1">Frais en attente de remboursement</h2>
                        <p class="text-muted mb-0">Dossiers deja valides et encore a payer.</p>
                    </div>
                </div>
                <?php if (empty($validatedExpenses)): ?>
                    <div class="empty-state">Aucun remboursement en attente.</div>
                <?php else: ?>
                    <div class="stack-list">
                        <?php foreach ($validatedExpenses as $expense): ?>
                            <article class="stack-item">
                                <div class="d-flex justify-content-between align-items-start gap-3">
                                    <div>
                                        <h3 class="h6 mb-1"><?php echo htmlspecialchars($expense['reference']); ?></h3>
                                        <p class="text-muted mb-1"><?php echo htmlspecialchars($expense['visiteur_prenom'] . ' ' . $expense['visiteur_nom']); ?> • <?php echo htmlspecialchars(AppHelper::date($expense['date_frais'])); ?></p>
                                        <p class="mb-0"><?php echo htmlspecialchars(AppHelper::money($expense['montant_total'])); ?></p>
                                    </div>
                                    <span class="status-pill <?php echo htmlspecialchars(AppHelper::expenseStatusClass($expense['statut'])); ?>"><?php echo htmlspecialchars(AppHelper::expenseStatusLabel($expense['statut'])); ?></span>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </article>
        </div>
    </section>
    <section class="surface-card mt-4">
        <div class="section-heading">
            <div>
                <h2 class="h5 mb-1">Historique administratif recent</h2>
                <p class="text-muted mb-0">Dernieres decisions et remboursements enregistres.</p>
            </div>
        </div>
        <?php if (empty($processedExpenses)): ?>
            <div class="empty-state">Aucun dossier traite pour le moment.</div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table align-middle table-clean">
                    <thead>
                        <tr><th>Reference</th><th>Visiteur</th><th>Montant</th><th>Statut</th><th>Traite le</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($processedExpenses as $expense): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($expense['reference']); ?></td>
                                <td><?php echo htmlspecialchars($expense['visiteur_prenom'] . ' ' . $expense['visiteur_nom']); ?></td>
                                <td><?php echo htmlspecialchars(AppHelper::money($expense['montant_total'])); ?></td>
                                <td><span class="status-pill <?php echo htmlspecialchars(AppHelper::expenseStatusClass($expense['statut'])); ?>"><?php echo htmlspecialchars(AppHelper::expenseStatusLabel($expense['statut'])); ?></span></td>
                                <td><?php echo htmlspecialchars(AppHelper::date($expense['traite_le'], true)); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
<?php endif; ?>
