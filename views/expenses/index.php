<?php
$formExpense = $editExpense ?? [
    'type_frais_id' => '',
    'date_frais' => date('Y-m-d'),
    'libelle' => '',
    'quantite' => 1,
    'montant_unitaire' => '',
    'justificatif_ref' => '',
];
?>

<section class="hero-card mb-4">
    <div>
        <span class="hero-kicker">Visiteur medical</span>
        <h1 class="h3 mb-2">Notes de frais</h1>
        <p class="mb-0 text-muted">Saisissez vos depenses, suivez leur traitement administratif et vos remboursements.</p>
    </div>
    <div class="hero-actions">
        <span class="meta-chip"><i class="bi bi-receipt-cutoff"></i> <?php echo htmlspecialchars((string) $stats['total']); ?> au total</span>
    </div>
</section>

<section class="row g-4 mb-4">
    <div class="col-sm-6 col-xl-3"><article class="stat-card tone-amber"><div class="stat-label">Saisies</div><div class="stat-value"><?php echo htmlspecialchars((string) $stats['saisie']); ?></div></article></div>
    <div class="col-sm-6 col-xl-3"><article class="stat-card tone-blue"><div class="stat-label">Soumises</div><div class="stat-value"><?php echo htmlspecialchars((string) $stats['soumise']); ?></div></article></div>
    <div class="col-sm-6 col-xl-3"><article class="stat-card tone-green"><div class="stat-label">Validees / remboursees</div><div class="stat-value"><?php echo htmlspecialchars((string) ($stats['validee'] + $stats['remboursee'])); ?></div></article></div>
    <div class="col-sm-6 col-xl-3"><article class="stat-card tone-teal"><div class="stat-label">Montant rembourse</div><div class="stat-value"><?php echo htmlspecialchars(AppHelper::money($stats['montant_rembourse'])); ?></div></article></div>
</section>

<section class="row g-4">
    <div class="col-lg-4">
        <article class="surface-card h-100">
            <div class="section-heading">
                <div>
                    <h2 class="h5 mb-1"><?php echo $editExpense ? 'Modifier la note de frais' : 'Nouvelle note de frais'; ?></h2>
                    <p class="text-muted mb-0">Les montants sont calcules automatiquement cote serveur.</p>
                </div>
                <?php if ($editExpense): ?>
                    <a href="index.php?controller=expense" class="btn btn-outline-secondary btn-sm">Annuler</a>
                <?php endif; ?>
            </div>

            <form action="index.php?controller=expense" method="POST" class="row g-3">
                <input type="hidden" name="action" value="<?php echo $editExpense ? 'update' : 'create'; ?>">
                <?php if ($editExpense): ?>
                    <input type="hidden" name="id" value="<?php echo htmlspecialchars((string) $editExpense['id']); ?>">
                <?php endif; ?>

                <div class="col-12">
                    <label class="form-label" for="type_frais_id">Type de frais *</label>
                    <select class="form-select" id="type_frais_id" name="type_frais_id" required>
                        <option value="">Selectionner</option>
                        <?php foreach ($expenseTypes as $expenseType): ?>
                            <option value="<?php echo htmlspecialchars((string) $expenseType['id']); ?>" <?php echo (string) $formExpense['type_frais_id'] === (string) $expenseType['id'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($expenseType['libelle']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="date_frais">Date *</label>
                    <input class="form-control" type="date" id="date_frais" name="date_frais" value="<?php echo htmlspecialchars($formExpense['date_frais']); ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="quantite">Quantite *</label>
                    <input class="form-control" type="number" min="1" id="quantite" name="quantite" value="<?php echo htmlspecialchars((string) $formExpense['quantite']); ?>" required>
                </div>
                <div class="col-12">
                    <label class="form-label" for="libelle">Libelle *</label>
                    <input class="form-control" type="text" id="libelle" name="libelle" value="<?php echo htmlspecialchars($formExpense['libelle']); ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="montant_unitaire">Montant unitaire *</label>
                    <input class="form-control" type="number" min="0.01" step="0.01" id="montant_unitaire" name="montant_unitaire" value="<?php echo htmlspecialchars((string) $formExpense['montant_unitaire']); ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="justificatif_ref">Reference justificatif</label>
                    <input class="form-control" type="text" id="justificatif_ref" name="justificatif_ref" value="<?php echo htmlspecialchars($formExpense['justificatif_ref'] ?? ''); ?>">
                </div>
                <div class="col-12 d-flex gap-2">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> <?php echo $editExpense ? 'Mettre a jour' : 'Enregistrer'; ?></button>
                    <?php if ($editExpense): ?>
                        <a href="index.php?controller=expense" class="btn btn-outline-secondary">Retour a la liste</a>
                    <?php endif; ?>
                </div>
            </form>
        </article>
    </div>

    <div class="col-lg-8">
        <article class="surface-card h-100">
            <div class="section-heading">
                <div>
                    <h2 class="h5 mb-1">Mon historique de frais</h2>
                    <p class="text-muted mb-0">Vous ne voyez ici que vos propres dossiers.</p>
                </div>
            </div>

            <?php if (empty($expenses)): ?>
                <div class="empty-state">Aucune note de frais enregistree pour le moment.</div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table align-middle table-clean">
                        <thead>
                            <tr>
                                <th>Reference</th>
                                <th>Date</th>
                                <th>Type</th>
                                <th>Libelle</th>
                                <th>Montant</th>
                                <th>Statut</th>
                                <th>Commentaire</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($expenses as $expense): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($expense['reference']); ?></td>
                                    <td><?php echo htmlspecialchars(AppHelper::date($expense['date_frais'])); ?></td>
                                    <td><?php echo htmlspecialchars($expense['type_libelle']); ?></td>
                                    <td><?php echo htmlspecialchars(AppHelper::shortText($expense['libelle'], 50)); ?></td>
                                    <td><?php echo htmlspecialchars(AppHelper::money($expense['montant_total'])); ?></td>
                                    <td><span class="status-pill <?php echo htmlspecialchars(AppHelper::expenseStatusClass($expense['statut'])); ?>"><?php echo htmlspecialchars(AppHelper::expenseStatusLabel($expense['statut'])); ?></span></td>
                                    <td class="small text-muted"><?php echo htmlspecialchars($expense['commentaire_administratif'] ?: '-'); ?></td>
                                    <td class="text-end">
                                        <div class="action-stack">
                                            <?php if (in_array($expense['statut'], ['saisie', 'refusee'], true)): ?>
                                                <a href="index.php?controller=expense&edit=<?php echo htmlspecialchars((string) $expense['id']); ?>" class="btn btn-outline-primary btn-sm">Modifier</a>
                                                <form action="index.php?controller=expense" method="POST" onsubmit="return confirm('Supprimer cette note de frais ?');">
                                                    <input type="hidden" name="action" value="delete">
                                                    <input type="hidden" name="id" value="<?php echo htmlspecialchars((string) $expense['id']); ?>">
                                                    <button type="submit" class="btn btn-outline-danger btn-sm">Supprimer</button>
                                                </form>
                                                <form action="index.php?controller=expense" method="POST">
                                                    <input type="hidden" name="action" value="submit">
                                                    <input type="hidden" name="id" value="<?php echo htmlspecialchars((string) $expense['id']); ?>">
                                                    <button type="submit" class="btn btn-primary btn-sm">Soumettre</button>
                                                </form>
                                            <?php else: ?>
                                                <span class="text-muted small">Lecture seule</span>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </article>
    </div>
</section>
