<?php
    $db = pdo();
    $error = '';
    $question = '';
    $options = array_fill(0, 5, '');

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $question = trim($_POST['question'] ?? '');
        $submittedOptions = $_POST['options'] ?? [];
        $options = array_map('trim', array_pad(array_slice($submittedOptions, 0, 5), 5, ''));
        $labels = array_values(array_filter($options, static fn($label) => $label !== ''));

        if ($question === '' || count($labels) < 2) {
            $error = 'Por favor, forneça uma pergunta e pelo menos duas opções.';
        } else {
            $db->beginTransaction();

            try {
                $stmt = $db->prepare('INSERT INTO polls (question) VALUES (?)');
                $stmt->execute([$question]);

                $pollId = (int) $db->lastInsertId();
                $stmt = $db->prepare('INSERT INTO poll_options (poll_id, label) VALUES (?, ?)');

                foreach ($labels as $label) {
                    $stmt->execute([$pollId, $label]);
                }

                $stmt = $db->prepare('UPDATE settings SET current_poll_id = ? WHERE id = 1');
                $stmt->execute([$pollId]);

                $db->commit();
                header('Location: resultados.php');
                exit;
            } catch (Throwable $e) {
                if ($db->inTransaction()) {
                    $db->rollBack();
                }

                $error = 'Erro ao criar enquete. Tente novamente.';
            }
        }
    }
?>

<?php if ($error !== ''): ?>
    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<div class="card">
    <div class="card-body">
        <form class="vstack gap-2" method="post">
            <div class="form-floating">
                <input type="text" class="form-control" id="question" name="question" placeholder="Pergunta" value="<?php echo htmlspecialchars($question); ?>" required>
                <label for="question">Pergunta</label>
            </div>

            <?php for ($i = 0; $i < 5; $i++): ?>
                <input type="text" class="form-control" name="options[]" placeholder="Opção <?php echo $i + 1; ?>" value="<?php echo htmlspecialchars($options[$i]); ?>" <?php echo $i < 2 ? 'required' : ''; ?>>
            <?php endfor; ?>

            <button class="btn btn-primary mt-2" type="submit">Criar enquete</button>
        </form>
    </div>
</div>
<div class="mt-3">
    <a href="resultados.php" class="btn btn-primary btn-sm">Ver resultados</a>
    <a href="index.php" class="btn btn-outline-secondary btn-sm">Home</a>
</div>