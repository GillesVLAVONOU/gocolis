<?php
declare(strict_types=1);

$success = $_SESSION['public_success'] ?? '';
$error = $_SESSION['public_error'] ?? '';
unset($_SESSION['public_success'], $_SESSION['public_error']);
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GoColis - Livraison de colis</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="<?= $config['base_url'] ?>/assets/css/app.css?v=storefront-20260517c" rel="stylesheet">
</head>
<body class="storefront-body">
    <header class="storefront-nav">
        <a class="storefront-brand" href="<?= $config['base_url'] ?>/vitrine">
            <span><i class="fa-solid fa-truck-fast"></i></span>
            <strong>GoColis</strong>
        </a>
        <nav>
            <a href="#services">Services</a>
            <a href="#processus">Processus</a>
            <a href="#tarifs">Tarifs</a>
            <a href="#commande">Commander</a>
        </nav>
    </header>

    <main>
        <section class="storefront-hero">
            <div class="storefront-hero-copy">
                <p class="eyebrow">Livraison urbaine et inter-zone</p>
                <h1>GoColis</h1>
                <p class="storefront-lead">Envoyez vos colis avec une equipe qui suit chaque commande depuis la prise en charge jusqu'a la livraison.</p>
                <div class="storefront-actions">
                    <a class="btn btn-primary" href="#commande"><i class="fa-solid fa-paper-plane"></i> Passer une commande</a>
                    <a class="btn btn-outline-light" href="#services"><i class="fa-solid fa-circle-info"></i> Voir les services</a>
                </div>
                <div class="storefront-proof">
                    <span><strong>Commande</strong> demande envoyee en ligne</span>
                    <span><strong>Confirmation</strong> rappel par l'equipe</span>
                    <span><strong>Livraison</strong> suivi dans le back-office</span>
                </div>
            </div>

            <form class="storefront-order-card" id="commande" method="post" action="<?= $config['base_url'] ?>/vitrine/order">
                <div class="storefront-form-head">
                    <div>
                        <p class="eyebrow">Commande client</p>
                        <h2>Demander une livraison</h2>
                    </div>
                    <i class="fa-solid fa-box-open"></i>
                </div>

                <?php if ($success): ?>
                    <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
                <?php endif; ?>
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>

                <div class="row g-2">
                    <div class="col-md-6">
                        <label class="form-label" for="nom">Nom complet</label>
                        <input class="form-control" id="nom" name="nom" autocomplete="name" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="tel">Telephone</label>
                        <input class="form-control" id="tel" name="tel" autocomplete="tel" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label" for="adresse">Votre adresse</label>
                        <textarea class="form-control" id="adresse" name="adresse" rows="2" required></textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="depart">Adresse de depart</label>
                        <textarea class="form-control" id="depart" name="depart" rows="2" required></textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="arrivee">Adresse d'arrivee</label>
                        <textarea class="form-control" id="arrivee" name="arrivee" rows="2" required></textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label" for="zone">Zone tarifaire</label>
                        <select class="form-select" id="zone" name="zone" required>
                            <option value="">Choisir une zone</option>
                            <?php foreach ($zones as $zone): ?>
                                <option value="<?= htmlspecialchars($zone['Zone']) ?>"><?= htmlspecialchars($zone['Zone']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="storefront-parcels">
                    <div class="storefront-section-title">
                        <span>Colis</span>
                        <button class="btn btn-sm btn-outline-primary" type="button" id="addPublicParcel">
                            <i class="fa-solid fa-plus"></i> Ajouter
                        </button>
                    </div>
                    <div id="publicParcelRows">
                        <div class="row g-2 storefront-parcel-row">
                            <div class="col-md-3">
                                <input type="number" step="0.01" min="0.01" class="form-control" name="poids[]" placeholder="Poids kg" required>
                            </div>
                            <div class="col-md-3">
                                <input type="number" step="0.01" min="0" class="form-control" name="volume[]" placeholder="Volume">
                            </div>
                            <div class="col-md-6">
                                <input class="form-control" name="description[]" placeholder="Description du colis">
                            </div>
                        </div>
                    </div>
                </div>

                <button class="btn btn-primary w-100" type="submit">
                    <i class="fa-solid fa-file-invoice"></i> Commander et voir la facture
                </button>
            </form>
        </section>

        <section class="storefront-services" id="services">
            <div class="storefront-section-copy">
                <p class="eyebrow">Nos services</p>
                <h2>Des livraisons adaptees aux particuliers, commerces et petites entreprises.</h2>
                <p>GoColis centralise les demandes, les colis, les factures et les paiements pour que chaque livraison soit traitee sans perte d'information.</p>
            </div>
            <div class="storefront-service-grid">
                <article>
                    <i class="fa-solid fa-route"></i>
                    <h3>Courses locales</h3>
                    <p>Collecte rapide en ville pour documents, petits paquets et livraisons urgentes.</p>
                </article>
                <article>
                    <i class="fa-solid fa-boxes-stacked"></i>
                    <h3>Colis multiples</h3>
                    <p>Une seule demande peut contenir plusieurs colis avec poids, volume et description.</p>
                </article>
                <article>
                    <i class="fa-solid fa-file-invoice"></i>
                    <h3>Livraisons suivies</h3>
                    <p>L'equipe confirme la commande, affecte la livraison et suit son statut jusqu'a l'arrivee.</p>
                </article>
                <article>
                    <i class="fa-solid fa-store"></i>
                    <h3>Commerces</h3>
                    <p>Un canal simple pour recevoir les demandes de clients et preparer les expeditions.</p>
                </article>
                <article>
                    <i class="fa-solid fa-receipt"></i>
                    <h3>Facturation</h3>
                    <p>Les factures sont generees par l'equipe selon le poids, la zone et les tarifs disponibles.</p>
                </article>
                <article>
                    <i class="fa-solid fa-headset"></i>
                    <h3>Assistance</h3>
                    <p>Apres la demande, un agent peut contacter le client pour valider les details importants.</p>
                </article>
            </div>
        </section>

        <section class="storefront-process" id="processus">
            <div class="storefront-section-copy">
                <p class="eyebrow">Comment ca marche</p>
                <h2>Trois etapes simples pour lancer une livraison.</h2>
            </div>
            <div class="storefront-step-grid">
                <article>
                    <span>1</span>
                    <h3>Remplissez la demande</h3>
                    <p>Indiquez vos coordonnees, les adresses et les informations des colis.</p>
                </article>
                <article>
                    <span>2</span>
                    <h3>GoColis confirme</h3>
                    <p>Un agent retrouve la commande dans l'administration et valide les details avec vous.</p>
                </article>
                <article>
                    <span>3</span>
                    <h3>La livraison est traitee</h3>
                    <p>La commande passe au suivi interne, puis la facture et le paiement sont geres au besoin.</p>
                </article>
            </div>
        </section>

        <section class="storefront-rates" id="tarifs">
            <div class="storefront-rates-copy">
                <p class="eyebrow">Tarifs et zones</p>
                <h2>Le montant depend du poids et de la zone.</h2>
                <p>Envoyez votre demande avec les informations colis. L'equipe applique ensuite le tarif correspondant et vous confirme le montant avant traitement.</p>
                <a class="btn btn-primary" href="#commande"><i class="fa-solid fa-calculator"></i> Demander un devis</a>
            </div>
            <div class="storefront-rate-list">
                <div><strong>Zone A</strong><span>Livraisons urbaines et trajets proches</span></div>
                <div><strong>Poids</strong><span>Calcul selon le total des colis declares</span></div>
                <div><strong>Facture</strong><span>Document imprimable depuis l'espace equipe</span></div>
            </div>
        </section>
    </main>

    <footer class="storefront-footer">
        <div class="storefront-footer-about">
            <a class="storefront-brand" href="<?= $config['base_url'] ?>/vitrine">
                <span><i class="fa-solid fa-truck-fast"></i></span>
                <strong>GoColis</strong>
            </a>
            <p>Livraison de colis pour particuliers, commerces et petites entreprises, avec un suivi interne clair de la commande jusqu'a la facturation.</p>
            <div class="storefront-footer-social">
                <span><i class="fa-solid fa-phone"></i> Confirmation par telephone</span>
                <span><i class="fa-solid fa-clock"></i> Demande disponible 24h/24</span>
            </div>
        </div>
        <div class="storefront-footer-columns">
            <div>
                <h3>Navigation</h3>
                <a href="#services">Services</a>
                <a href="#processus">Processus</a>
                <a href="#tarifs">Tarifs</a>
                <a href="#commande">Commander</a>
            </div>
            <div>
                <h3>Services</h3>
                <span>Courses locales</span>
                <span>Colis multiples</span>
                <span>Facturation</span>
                <span>Assistance client</span>
            </div>
            <div>
                <h3>Equipe</h3>
                <a href="<?= $config['base_url'] ?>/login">Espace equipe</a>
                <span>Administration</span>
                <span>Suivi commandes</span>
            </div>
        </div>
    </footer>

    <script>
        document.getElementById('addPublicParcel').addEventListener('click', function () {
            const rows = document.getElementById('publicParcelRows');
            const row = document.createElement('div');
            row.className = 'row g-2 storefront-parcel-row';
            row.innerHTML = `
                <div class="col-md-3">
                    <input type="number" step="0.01" min="0.01" class="form-control" name="poids[]" placeholder="Poids kg" required>
                </div>
                <div class="col-md-3">
                    <input type="number" step="0.01" min="0" class="form-control" name="volume[]" placeholder="Volume">
                </div>
                <div class="col-md-5">
                    <input class="form-control" name="description[]" placeholder="Description du colis">
                </div>
                <div class="col-md-1 d-grid">
                    <button class="btn btn-outline-secondary remove-public-parcel" type="button" aria-label="Retirer ce colis">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
            `;
            rows.appendChild(row);
        });

        document.getElementById('publicParcelRows').addEventListener('click', function (event) {
            const button = event.target.closest('.remove-public-parcel');
            if (button) {
                button.closest('.storefront-parcel-row').remove();
            }
        });
    </script>
</body>
</html>
