<?php
$formReport = $editReport ?? [
    'titre' => '',
    'praticien_nom' => '',
    'specialite' => '',
    'date_visite' => date('Y-m-d'),
    'lieu' => '',
    'bilan' => '',
    'suites_a_donner' => '',
];
?>

<section class="hero-card mb-4">
    <div>
        <span class="hero-kicker">Visiteur medical</span>
        <h1 class="h3 mb-2">Comptes rendus de visite</h1>
        <p class="mb-0 text-muted">Creez, modifiez et soumettez vos comptes rendus tant qu ils restent en brouillon ou refuses.</p>
    </div>
    <div class="hero-actions">
        <span class="meta-chip"><i class="bi bi-journal-medical"></i> <?php echo htmlspecialchars((string) $stats['total']); ?> au total</span>
    </div>
</section>

<section class="row g-4 mb-4">
    <div class="col-sm-6 col-xl-3"><article class="stat-card tone-teal"><div class="stat-label">Brouillons</div><div class="stat-value"><?php echo htmlspecialchars((string) $stats['brouillon']); ?></div></article></div>
    <div class="col-sm-6 col-xl-3"><article class="stat-card tone-blue"><div class="stat-label">Soumis</div><div class="stat-value"><?php echo htmlspecialchars((string) $stats['soumis']); ?></div></article></div>
    <div class="col-sm-6 col-xl-3"><article class="stat-card tone-green"><div class="stat-label">Valides</div><div class="stat-value"><?php echo htmlspecialchars((string) $stats['valide']); ?></div></article></div>
    <div class="col-sm-6 col-xl-3"><article class="stat-card tone-rose"><div class="stat-label">Refuses</div><div class="stat-value"><?php echo htmlspecialchars((string) $stats['refuse']); ?></div></article></div>
</section>

<section class="row g-4">
    <div class="col-lg-4">
        <article class="surface-card h-100">
            <div class="section-heading">
                <div>
                    <h2 class="h5 mb-1"><?php echo $editReport ? 'Modifier le compte rendu' : 'Nouveau compte rendu'; ?></h2>
                    <p class="text-muted mb-0">Les champs avec * sont obligatoires.</p>
                </div>
                <?php if ($editReport): ?>
                    <a href="index.php?controller=report" class="btn btn-outline-secondary btn-sm">Annuler</a>
                <?php endif; ?>
            </div>

            <form action="index.php?controller=report" method="POST" class="row g-3">
                <input type="hidden" name="action" value="<?php echo $editReport ? 'update' : 'create'; ?>">
                <?php if ($editReport): ?>
                    <input type="hidden" name="id" value="<?php echo htmlspecialchars((string) $editReport['id']); ?>">
                <?php endif; ?>

                <div class="col-12">
                    <label class="form-label" for="titre">Objet de la visite *</label>
                    <input class="form-control" type="text" id="titre" name="titre" value="<?php echo htmlspecialchars($formReport['titre']); ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="date_visite">Date de visite *</label>
                    <input class="form-control" type="date" id="date_visite" name="date_visite" value="<?php echo htmlspecialchars($formReport['date_visite']); ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="lieu">Lieu *</label>
                    <input class="form-control" type="text" id="lieu" name="lieu" value="<?php echo htmlspecialchars($formReport['lieu']); ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="praticien_nom">Praticien *</label>
                    <input class="form-control" type="text" id="praticien_nom" name="praticien_nom" value="<?php echo htmlspecialchars($formReport['praticien_nom']); ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="specialite">Specialite *</label>
                    <input class="form-control" type="text" id="specialite" name="specialite" value="<?php echo htmlspecialchars($formReport['specialite']); ?>" required>
                </div>
                <div class="col-12">
                    <label class="form-label" for="bilan">Bilan de visite *</label>
                    <textarea class="form-control" id="bilan" name="bilan" rows="5" required><?php echo htmlspecialchars($formReport['bilan']); ?></textarea>
                </div>
                <div class="col-12">
                    <label class="form-label" for="suites_a_donner">Suites a donner</label>
                    <textarea class="form-control" id="suites_a_donner" name="suites_a_donner" rows="3"><?php echo htmlspecialchars($formReport['suites_a_donner'] ?? ''); ?></textarea>
                </div>
                <div class="col-12 d-flex gap-2">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> <?php echo $editReport ? 'Mettre a jour' : 'Enregistrer'; ?></button>
                    <?php if ($editReport): ?>
                        <a href="index.php?controller=report" class="btn btn-outline-secondary">Retour a la liste</a>
                    <?php endif; ?>
                </div>
            </form>
        </article>
    </div>

    <div class="col-lg-8">
        <article class="surface-card h-100">
            <div class="section-heading">
                <div>
                    <h2 class="h5 mb-1">Mon historique</h2>
                    <p class="text-muted mb-0">Vous ne voyez ici que vos propres comptes rendus.</p>
                </div>
            </div>

            <?php if (empty($reports)): ?>
                <div class="empty-state">Aucun compte rendu enregistre pour le moment.</div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table align-middle table-clean">
                        <thead>
                            <tr>
                                <th>Reference</th>
                                <th>Date</th>
                                <th>Praticien</th>
                                <th>Objet</th>
                                <th>Statut</th>
                                <th>Commentaires</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($reports as $report): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($report['reference']); ?></td>
                                    <td><?php echo htmlspecialchars(AppHelper::date($report['date_visite'])); ?></td>
                                    <td><?php echo htmlspecialchars($report['praticien_nom']); ?></td>
                                    <td><?php echo htmlspecialchars(AppHelper::shortText($report['titre'], 50)); ?></td>
                                    <td><span class="status-pill <?php echo htmlspecialchars(AppHelper::reportStatusClass($report['statut'])); ?>"><?php echo htmlspecialchars(AppHelper::reportStatusLabel($report['statut'])); ?></span></td>
                                    <td class="small text-muted"><?php echo htmlspecialchars($report['commentaire_validation'] ?: '-'); ?></td>
                                    <td class="text-end">
                                        <div class="action-stack">
                                            <?php if (in_array($report['statut'], ['brouillon', 'refuse'], true)): ?>
                                                <a href="index.php?controller=report&edit=<?php echo htmlspecialchars((string) $report['id']); ?>" class="btn btn-outline-primary btn-sm">Modifier</a>
                                                <form action="index.php?controller=report" method="POST" onsubmit="return confirm('Supprimer ce compte rendu ?');">
                                                    <input type="hidden" name="action" value="delete">
                                                    <input type="hidden" name="id" value="<?php echo htmlspecialchars((string) $report['id']); ?>">
                                                    <button type="submit" class="btn btn-outline-danger btn-sm">Supprimer</button>
                                                </form>
                                                <form action="index.php?controller=report" method="POST">
                                                    <input type="hidden" name="action" value="submit">
                                                    <input type="hidden" name="id" value="<?php echo htmlspecialchars((string) $report['id']); ?>">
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
