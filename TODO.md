# TODO — LMS Weiirdoo

## Phase 3 — Pagination (déjà engagé)
- [x] Ajouter `CourseModel::getPublishedPaginated($page,$perPage)`
- [x] Mettre à jour `StagiaireController::catalog()` pour utiliser `$_GET['page']` + `perPage=10`
- [x] Mettre à jour `app/views/stagiaire/catalog.php` pour inclure `partials/pagination.php`
- [x] Vérifier la syntaxe PHP avec `php -l` (catalog + StagiaireController)

## Phase 5 — Certificats PDF + QR (en attente librairies)
- [ ] Ajouter librairies FPDF + phpqrcode dans `vendor/` (option 1 : fichiers fournis par l’utilisateur)
- [ ] Mettre à jour `StagiaireController::generatePdf()` pour générer un vrai PDF et sauvegarder `certificates.pdf_path`
- [ ] Mettre à jour `CertificateModel` si nécessaire pour exposer `pdf_path`
- [ ] Ajouter `app/views/certificate/verify.php` (route `/verify/{code}`)
- [ ] Vérifier téléchargement : `/stagiaire/certificates/{id}/download`

