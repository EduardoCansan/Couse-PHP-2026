<div class="position-fixed bottom-0 end-0 p-3">
    <div class="card shadow-sm">
        <div class="card-body">
            <?= $data['poll']['question'] ?>
        </div>
        <form action="vote.php" method="post" class="vstack gap-2 p-3">
            <input type="hidden" name="poll_id" value="<?= (int)$data['poll']['id']; ?>">
            <?php foreach ($data['options'] as $option): ?>
                <div class="form-check mb-1">
                    <input type="radio" class="form-check-input" name="option_id" id="option-<?= (int)$option['id']; ?>" value="<?= (int)$option['id']; ?>">
                    <label class="form-check-label" for="option-<?= (int)$option['id']; ?>"><?= htmlspecialchars($option['label']); ?></label>
                </div>
            <?php endforeach; ?>
            <button type="submit" class="btn btn-primary btn-sm mt-2 w-100">Votar</button>
        </form>
    </div>
</div>