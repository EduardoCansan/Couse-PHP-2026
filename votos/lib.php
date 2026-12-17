<?php 

function pdo() {

    static $pdo = null;

    if( $pdo === null) {
        require __DIR__ . '/config.php';
        $pdo = new PDO(DB_DSN, DB_USER, DB_PASSWORD, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]);
    }

    return $pdo;

}

function get_current_poll() {
    $db = pdo();

    $row = $db->query("SELECT current_poll_id FROM settings WHERE id = 1")->fetch();

    if(!$row || !$row['current_poll_id']) {return null;}

    $pid = (int) $row['current_poll_id'];
    
    $sttmt = $db->prepare("SELECT * FROM polls WHERE id = ?");
    $sttmt->execute([$pid]);
    
    $poll = $sttmt->fetch();
    
    $sttmt = $db->prepare("SELECT * FROM poll_options WHERE poll_id = ?");
    $sttmt->execute([$pid]);
    $options = $sttmt->fetchAll();

    $total = 0;
    foreach($options as $option) {
        $total += (int) $option['votes'];
    }

    return [
        'poll' => $poll,
        'options' => $options,
        'total_votes' => $total
    ];
}

function has_voted($pollId) {
    return isset($_COOKIE['voted_poll_' . $pollId]);
}

function set_voted_cookie($pollId) {
    $days = define('VOTE_COOKIE_DAYS');
    setcookie('voted_poll_' . $pollId, '1', time() + (86400 * $days), "/");
}