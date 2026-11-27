    </main>

    <footer class="app-footer mt-5">
        <div class="container py-5">
            <div class="row g-4">
                <div class="col-lg-5">
                    <a class="footer-brand" href="index.php">
                        <span class="brand-mark" aria-hidden="true"><i class="bi bi-book-half"></i></span>
                        <span><?= e(t('app.name')) ?></span>
                    </a>
                    <p class="text-secondary mt-3 mb-2"><?= e(t('footer.description')) ?></p>
                    <p class="small text-secondary mb-0"><?= e(t('footer.made_with')) ?></p>
                </div>

                <div class="col-6 col-lg-3">
                    <h2 class="footer-heading"><?= e(t('footer.links')) ?></h2>
                    <ul class="list-unstyled footer-links">
                        <li><a href="libros.php"><i class="bi bi-collection me-1" aria-hidden="true"></i><?= e(t('nav.books')) ?></a></li>
                        <li><a href="ejemplares.php"><i class="bi bi-layers me-1" aria-hidden="true"></i><?= e(t('nav.copies')) ?></a></li>
                        <li><a href="acerca.php"><i class="bi bi-info-circle me-1" aria-hidden="true"></i><?= e(t('nav.about')) ?></a></li>
                    </ul>
                </div>

                <div class="col-6 col-lg-4">
                    <h2 class="footer-heading"><?= e(t('footer.docs')) ?></h2>
                    <ul class="list-unstyled footer-links">
                        <li>
                            <a href="https://github.com/JLVL-2005/Challenge-Based/blob/main/docs/PROMPT.md" target="_blank" rel="noopener">
                                <i class="bi bi-file-earmark-text me-1" aria-hidden="true"></i><?= e(t('footer.prompt')) ?>
                            </a>
                        </li>
                        <li>
                            <a href="https://github.com/JLVL-2005/Challenge-Based/blob/main/docs/MODELO_ER.md" target="_blank" rel="noopener">
                                <i class="bi bi-diagram-3 me-1" aria-hidden="true"></i><?= e(t('footer.er')) ?>
                            </a>
                        </li>
                        <li>
                            <a href="https://github.com/JLVL-2005/Challenge-Based" target="_blank" rel="noopener">
                                <i class="bi bi-github me-1" aria-hidden="true"></i><?= e(t('footer.repo')) ?>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <hr class="my-4">

            <div class="d-flex flex-column flex-sm-row justify-content-between gap-2 small text-secondary">
                <span>© <?= e(date('Y')) ?> <?= e(t('app.name')) ?>. <?= e(t('footer.rights')) ?></span>
                <a class="footer-top-link" href="#main">
                    <i class="bi bi-arrow-up me-1" aria-hidden="true"></i><?= e(t('footer.back_to_top')) ?>
                </a>
            </div>
        </div>
    </footer>

    <button type="button" class="btn btn-primary back-to-top" id="backToTop" aria-label="<?= e(t('footer.back_to_top')) ?>">
        <i class="bi bi-arrow-up" aria-hidden="true"></i>
    </button>

    <script src="<?= e(asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js')) ?>"></script>
    <script src="<?= e(asset('assets/js/app.js')) ?>"></script>
</body>
</html>
