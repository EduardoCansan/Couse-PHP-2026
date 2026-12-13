<?php if(!$data): ?>
    <div class="alert alert-warning">
        Nenhuma enquete ativa.
    </div>
<?php else: ?>
    <div class="card">
        <div class="card-body">
            <div class="mb-2 fw-semibold"><?= htmlspecialchars($data['poll']['question']) ?></div>
            <?php 
            $total = max(1, $data['total_votes']);

            foreach($data['options'] as $option): 
                $percent = round((int)$option['votes'] * 100/$total, 2);
            ?>

            <div class="mb-2">
                <div class="d-flex justify-content-between">
                    <span><?= htmlspecialchars($option['label']) ?></span>
                    <span class="text-muted"><?= (int)$option['votes'] ?> voto(s) (<?= $percent ?>%)</span>
                </div>
                <div class="progress">
                    <div class="progress-bar" role="progressbar" style="width: <?= $percent ?>%;" aria-valuenow="<?= $percent ?>" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
            </div>
        
            <?php endforeach ?>
            <div class="text-muted small">Total de votos: <?= (int)$data['total_votes'] ?></div>
        </div>
    </div>
<?php endif ?>
<div class="mt-3">
    <a href="criar.php" class="btn btn-primary btn-sm">Criar Nova Enquete</a>
    <a href="index.php" class="btn btn-outline-secondary btn-sm">Home</a>
</div>
