<section class="hero-card mb-4">
    <div>
        <span class="hero-kicker">Service administratif</span>
        <h1 class="h3 mb-2">Validation et remboursement des frais</h1>
        <p class="mb-0 text-muted">Traitez les frais soumis, suivez les remboursements et exportez les dossiers traites.</p>
    </div>
    <div class="hero-actions">
        <a href="index.php?controller=administration&action=export" class="btn btn-outline-primary"><i class="bi bi-download"></i> Export CSV</a>
    </div>
</section>

<section class="row g-4 mb-4">
    <div class="col-sm-6 col-xl-3"><article class="stat-card tone-amber"><div class="stat-label">A analyser</div><div class="stat-value"><?php echo htmlspecialchars((string) $stats['soumise']); ?></div></article></div>
    <div class="col-sm-6 col-xl-3"><article class="stat-card tone-blue"><div class="stat-label">A rembourser</div><div class="stat-value"><?php echo htmlspecialchars((string) $stats['validee']); ?></div></article></div>
    <div class="col-sm-6 col-xl-3"><article class="stat-card tone-green"><div class="stat-label">Rembourses</div><div class="stat-value"><?php echo htmlspecialchars((string) $stats['remboursee']); ?></div></article></div>
    <div class="col-sm-6 col-xl-3"><article class="stat-card tone-teal"><div class="stat-label">Montant rembourse</div><div class="stat-value"><?php echo htmlspecialchars(AppHelper::money($stats['montant_rembourse'])); ?></div></article></div>
</section>

<section class="surface-card mb-4">
    <div class="section-heading">
        <div>
            <h2 class="h5 mb-1">Notes de frais soumises</h2>
            <p class="text-muted mb-0">Validez ou refusez les dossiers transmis par les visiteurs.</p>
        </div>
    </div>
    <?php if (empty($submittedExpenses)): ?>
        <div class="empty-state">Aucune note de frais soumise actuellement.</div>
    <?php else: ?>
        <div class="stack-list">
            <?php foreach ($submittedExpenses as $expense): ?>
                <article class="stack-item">
                    <div class="row g-4">
                        <div class="col-lg-8">
                            <div class="d-flex justify-content-between align-items-start gap-3 mb-3">
                                <div>
                                    <h3 class="h5 mb-1"><?php echo htmlspecialchars($expense['reference']); ?></h3>
                                    <p class="text-muted mb-0"><?php echo htmlspecialchars($expense['visiteur_prenom'] . ' ' . $expense['visiteur_nom']); ?> • <?php echo htmlspecialchars($expense['type_libelle']); ?> • <?php echo htmlspecialchars(AppHelper::date($expense['date_frais'])); ?></p>
                                </div>
                                <span class="status-pill <?php echo htmlspecialchars(AppHelper::expenseStatusClass($expense['statut'])); ?>"><?php echo htmlspecialchars(AppHelper::expenseStatusLabel($expense['statut'])); ?></span>
                            </div>
                            <div class="row g-3">
                                <div class="col-md-7"><div class="fw-semibold mb-1">Libelle</div><p class="mb-0"><?php echo htmlspecialchars($expense['libelle']); ?></p></div>
                                <div class="col-md-5"><div class="fw-semibold mb-1">Montant total</div><p class="mb-0"><?php echo htmlspecialchars(AppHelper::money($expense['montant_total'])); ?></p></div>
                            </div>
                            <div class="small text-muted mt-3">Justificatif : <?php echo htmlspecialchars($expense['justificatif_ref'] ?: 'non renseigne'); ?></div>
                        </div>
                        <div class="col-lg-4">
                            <form action="index.php?controller=administration" method="POST" class="review-form">
                                <input type="hidden" name="expense_id" value="<?php echo htmlspecialchars((string) $expense['id']); ?>">
                                <label class="form-label" for="comment-expense-<?php echo htmlspecialchars((string) $expense['id']); ?>">Commentaire administratif</label>
                                <textarea class="form-control mb-3" id="comment-expense-<?php echo htmlspecialchars((string) $expense['id']); ?>" name="commentaire_administratif" rows="5" placeholder="Commentaire optionnel pour valider, obligatoire pour refuser."></textarea>
                                <div class="d-grid gap-2">
                                    <button type="submit" name="decision" value="validee" class="btn btn-success"><i class="bi bi-check2-circle"></i> Valider</button>
                                    <button type="submit" name="decision" value="refusee" class="btn btn-outline-danger"><i class="bi bi-x-circle"></i> Refuser</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<section class="surface-card mb-4">
    <div class="section-heading">
        <div>
            <h2 class="h5 mb-1">Frais valides a rembourser</h2>
            <p class="text-muted mb-0">Enregistrez le passage en statut rembourse.</p>
        </div>
    </div>
    <?php if (empty($validatedExpenses)): ?>
        <div class="empty-state">Aucun frais en attente de remboursement.</div>
    <?php else: ?>
        <div class="stack-list">
            <?php foreach ($validatedExpenses as $expense): ?>
                <article class="stack-item">
                    <div class="row g-4">
                        <div class="col-lg-8">
                            <div class="d-flex justify-content-between align-items-start gap-3 mb-3">
                                <div>
                                    <h3 class="h5 mb-1"><?php echo htmlspecialchars($expense['reference']); ?></h3>
                                    <p class="text-muted mb-0"><?php echo htmlspecialchars($expense['visiteur_prenom'] . ' ' . $expense['visiteur_nom']); ?> • <?php echo htmlspecialchars($expense['type_libelle']); ?></p>
                                </div>
                                <span class="status-pill <?php echo htmlspecialchars(AppHelper::expenseStatusClass($expense['statut'])); ?>"><?php echo htmlspecialchars(AppHelper::expenseStatusLabel($expense['statut'])); ?></span>
                            </div>
                            <div class="row g-3">
                                <div class="col-md-6"><div class="fw-semibold mb-1">Montant</div><p class="mb-0"><?php echo htmlspecialchars(AppHelper::money($expense['montant_total'])); ?></p></div>
                                <div class="col-md-6"><div class="fw-semibold mb-1">Derniere validation</div><p class="mb-0"><?php echo htmlspecialchars(AppHelper::date($expense['traite_le'], true)); ?></p></div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <form action="index.php?controller=administration" method="POST" class="review-form">
                                <input type="hidden" name="expense_id" value="<?php echo htmlspecialchars((string) $expense['id']); ?>">
                                <label class="form-label" for="date-remboursement-<?php echo htmlspecialchars((string) $expense['id']); ?>">Date de remboursement</label>
                                <input class="form-control mb-3" type="date" id="date-remboursement-<?php echo htmlspecialchars((string) $expense['id']); ?>" name="date_remboursement" value="<?php echo htmlspecialchars(date('Y-m-d')); ?>">
                                <label class="form-label" for="comment-remboursement-<?php echo htmlspecialchars((string) $expense['id']); ?>">Commentaire</label>
                                <textarea class="form-control mb-3" id="comment-remboursement-<?php echo htmlspecialchars((string) $expense['id']); ?>" name="commentaire_administratif" rows="3" placeholder="Commentaire libre si necessaire."></textarea>
                                <button type="submit" name="decision" value="remboursee" class="btn btn-primary w-100"><i class="bi bi-cash-coin"></i> Marquer remboursee</button>
                            </form>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<section class="surface-card">
    <div class="section-heading">
        <div>
            <h2 class="h5 mb-1">Historique administratif</h2>
            <p class="text-muted mb-0">Derniers dossiers traites par le service administratif.</p>
        </div>
    </div>
    <?php if (empty($processedExpenses)): ?>
        <div class="empty-state">Aucun dossier traite pour le moment.</div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table align-middle table-clean">
                <thead><tr><th>Reference</th><th>Visiteur</th><th>Type</th><th>Montant</th><th>Statut</th><th>Traite par</th><th>Traite le</th></tr></thead>
                <tbody>
                    <?php foreach ($processedExpenses as $expense): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($expense['reference']); ?></td>
                            <td><?php echo htmlspecialchars($expense['visiteur_prenom'] . ' ' . $expense['visiteur_nom']); ?></td>
                            <td><?php echo htmlspecialchars($expense['type_libelle']); ?></td>
                            <td><?php echo htmlspecialchars(AppHelper::money($expense['montant_total'])); ?></td>
                            <td><span class="status-pill <?php echo htmlspecialchars(AppHelper::expenseStatusClass($expense['statut'])); ?>"><?php echo htmlspecialchars(AppHelper::expenseStatusLabel($expense['statut'])); ?></span></td>
                            <td><?php echo htmlspecialchars($expense['traite_par_nom'] ?: '-'); ?></td>
                            <td><?php echo htmlspecialchars(AppHelper::date($expense['traite_le'], true)); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
