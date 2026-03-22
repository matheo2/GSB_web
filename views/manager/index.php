<section class="hero-card mb-4">
    <div>
        <span class="hero-kicker">Responsable secteur</span>
        <h1 class="h3 mb-2">Validation manageriale des comptes rendus</h1>
        <p class="mb-0 text-muted">Consultez l activite de vos visiteurs et validez les comptes rendus soumis.</p>
    </div>
    <div class="hero-actions">
        <span class="meta-chip"><i class="bi bi-people"></i> <?php echo htmlspecialchars((string) $stats['visiteurs']); ?> visiteurs suivis</span>
    </div>
</section>

<section class="row g-4 mb-4">
    <div class="col-sm-6 col-xl-3"><article class="stat-card tone-teal"><div class="stat-label">Visiteurs</div><div class="stat-value"><?php echo htmlspecialchars((string) $stats['visiteurs']); ?></div></article></div>
    <div class="col-sm-6 col-xl-3"><article class="stat-card tone-blue"><div class="stat-label">A valider</div><div class="stat-value"><?php echo htmlspecialchars((string) $stats['soumis']); ?></div></article></div>
    <div class="col-sm-6 col-xl-3"><article class="stat-card tone-green"><div class="stat-label">Valides</div><div class="stat-value"><?php echo htmlspecialchars((string) $stats['valide']); ?></div></article></div>
    <div class="col-sm-6 col-xl-3"><article class="stat-card tone-rose"><div class="stat-label">Refuses</div><div class="stat-value"><?php echo htmlspecialchars((string) $stats['refuse']); ?></div></article></div>
</section>

<section class="surface-card mb-4">
    <div class="section-heading">
        <div>
            <h2 class="h5 mb-1">Comptes rendus en attente</h2>
            <p class="text-muted mb-0">Chaque refus doit etre accompagne d un commentaire clair.</p>
        </div>
    </div>

    <?php if (empty($pendingReports)): ?>
        <div class="empty-state">Aucun compte rendu en attente de validation.</div>
    <?php else: ?>
        <div class="stack-list">
            <?php foreach ($pendingReports as $report): ?>
                <article class="stack-item">
                    <div class="row g-4">
                        <div class="col-lg-8">
                            <div class="d-flex justify-content-between align-items-start gap-3 mb-2">
                                <div>
                                    <h3 class="h5 mb-1"><?php echo htmlspecialchars($report['reference']); ?></h3>
                                    <p class="text-muted mb-0">
                                        <?php echo htmlspecialchars($report['visiteur_prenom'] . ' ' . $report['visiteur_nom']); ?>
                                        • <?php echo htmlspecialchars(AppHelper::date($report['date_visite'])); ?>
                                        • <?php echo htmlspecialchars($report['praticien_nom']); ?>
                                    </p>
                                </div>
                                <span class="status-pill <?php echo htmlspecialchars(AppHelper::reportStatusClass($report['statut'])); ?>"><?php echo htmlspecialchars(AppHelper::reportStatusLabel($report['statut'])); ?></span>
                            </div>
                            <div class="mb-3">
                                <div class="fw-semibold mb-1">Objet</div>
                                <p class="mb-0"><?php echo htmlspecialchars($report['titre']); ?></p>
                            </div>
                            <div class="mb-3">
                                <div class="fw-semibold mb-1">Bilan</div>
                                <p class="mb-0"><?php echo nl2br(htmlspecialchars($report['bilan'])); ?></p>
                            </div>
                            <div>
                                <div class="fw-semibold mb-1">Suites a donner</div>
                                <p class="mb-0"><?php echo nl2br(htmlspecialchars($report['suites_a_donner'] ?: 'Aucune suite indiquee.')); ?></p>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <form action="index.php?controller=manager" method="POST" class="review-form">
                                <input type="hidden" name="report_id" value="<?php echo htmlspecialchars((string) $report['id']); ?>">
                                <label class="form-label" for="comment-<?php echo htmlspecialchars((string) $report['id']); ?>">Commentaire manager</label>
                                <textarea class="form-control mb-3" id="comment-<?php echo htmlspecialchars((string) $report['id']); ?>" name="commentaire_validation" rows="6" placeholder="Commentaire optionnel pour une validation, obligatoire pour un refus."></textarea>
                                <div class="d-grid gap-2">
                                    <button type="submit" name="decision" value="valide" class="btn btn-success"><i class="bi bi-check2-circle"></i> Valider</button>
                                    <button type="submit" name="decision" value="refuse" class="btn btn-outline-danger"><i class="bi bi-x-circle"></i> Refuser</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<section class="row g-4">
    <div class="col-lg-5">
        <article class="surface-card h-100">
            <div class="section-heading">
                <div>
                    <h2 class="h5 mb-1">Activite par visiteur</h2>
                    <p class="text-muted mb-0">Indicateurs simples pour votre suivi d equipe.</p>
                </div>
            </div>
            <?php if (empty($teamActivity)): ?>
                <div class="empty-state">Aucune activite disponible.</div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table align-middle table-clean">
                        <thead><tr><th>Visiteur</th><th>Total</th><th>Soumis</th><th>Valides</th><th>Refuses</th></tr></thead>
                        <tbody>
                            <?php foreach ($teamActivity as $activity): ?>
                                <tr>
                                    <td>
                                        <div class="fw-semibold"><?php echo htmlspecialchars($activity['prenom'] . ' ' . $activity['nom']); ?></div>
                                        <div class="small text-muted">Derniere activite : <?php echo htmlspecialchars(AppHelper::date($activity['derniere_activite'], true)); ?></div>
                                    </td>
                                    <td><?php echo htmlspecialchars((string) $activity['total_comptes_rendus']); ?></td>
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
    <div class="col-lg-7">
        <article class="surface-card h-100">
            <div class="section-heading">
                <div>
                    <h2 class="h5 mb-1">Historique equipe</h2>
                    <p class="text-muted mb-0">Derniers comptes rendus traites ou en cours.</p>
                </div>
            </div>
            <?php if (empty($history)): ?>
                <div class="empty-state">Aucun historique disponible.</div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table align-middle table-clean">
                        <thead><tr><th>Reference</th><th>Visiteur</th><th>Date visite</th><th>Statut</th><th>Commentaire</th></tr></thead>
                        <tbody>
                            <?php foreach ($history as $report): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($report['reference']); ?></td>
                                    <td><?php echo htmlspecialchars($report['visiteur_prenom'] . ' ' . $report['visiteur_nom']); ?></td>
                                    <td><?php echo htmlspecialchars(AppHelper::date($report['date_visite'])); ?></td>
                                    <td><span class="status-pill <?php echo htmlspecialchars(AppHelper::reportStatusClass($report['statut'])); ?>"><?php echo htmlspecialchars(AppHelper::reportStatusLabel($report['statut'])); ?></span></td>
                                    <td class="small text-muted"><?php echo htmlspecialchars($report['commentaire_validation'] ?: '-'); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </article>
    </div>
</section>
