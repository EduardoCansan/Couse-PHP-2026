    </main>
    <div class="container py-3">
        <small class="text-muted">
            Meu Site @ <?= date('Y') ?> - Todos os direitos reservados.
        </small>
    </div>

    <!-- ENQUETE -->
    <?php if ($withWidget ?? false): ?>
        <?php require __DIR__ . '/poll_widget.php'; ?>
    <?php endif; ?>
</body>
</html>
