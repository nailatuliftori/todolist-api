<?php
session_start();

if (!isset($_SESSION['notes'])) $_SESSION['notes'] = '';
if (!isset($_SESSION['schedule'])) $_SESSION['schedule'] = [];
if (!isset($_SESSION['date'])) $_SESSION['date'] = date('Y-m-d');

$url = "https://dummyjson.com/todos?limit=30";
$response = @file_get_contents($url);

$todos = [];

if ($response !== FALSE) {
    $data = json_decode($response, true);
    $allTodos = $data['todos'] ?? [];

    $keywords = [
        'study','learn','research','code','program',
        'gym','workout','exercise',
        'friend','game','social',
        'organize','plan','improve','typing'
    ];

    foreach ($allTodos as $t) {
        foreach ($keywords as $key) {
            if (stripos($t['todo'], $key) !== false) {
                $todos[] = $t;
                break;
            }
        }
    }

    $todos = array_slice($todos, 0, 10);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $_SESSION['notes'] = $_POST['notes'] ?? '';
    $_SESSION['date'] = $_POST['date'] ?? date('Y-m-d');

    $_SESSION['schedule'] = [];

    if (isset($_POST['time'])) {
        foreach ($_POST['time'] as $i => $time) {
            $_SESSION['schedule'][] = [
                'time' => $time,
                'activity' => $_POST['activity'][$i] ?? '',
                'done' => isset($_POST['done'][$i])
            ];
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Daily Planner</title>
</head>

<body style="margin:0; padding:25px; font-family:'Segoe UI'; background:linear-gradient(135deg,#f5ebe0,#e3d5ca);">

<h1 style="text-align:center; color:#7f5539; letter-spacing:2px;">
📚 DAILY PLANNER
</h1>

<form method="POST">

<!-- DATE -->
<div style="text-align:center; margin-bottom:25px;">
<input type="date" name="date" value="<?= $_SESSION['date'] ?>"
style="padding:10px; border:none; border-radius:10px; box-shadow:0 4px 10px rgba(0,0,0,0.1);">
</div>

<div style="display:flex; gap:20px;">

<!-- SCHEDULE -->
<div style="flex:1; background:white; padding:20px; border-radius:20px; box-shadow:0 8px 20px rgba(0,0,0,0.1);">

<h3 style="background:#ddb892; padding:8px 20px; border-radius:20px; display:inline-block;">
⏰ Scheduled
</h3>

<table style="width:100%; margin-top:10px;">

<tr>
<th>Time</th>
<th>Activity</th>
<th>✔</th>
</tr>

<?php for($i=0; $i<5; $i++): 
$time = $_SESSION['schedule'][$i]['time'] ?? '';
$act = $_SESSION['schedule'][$i]['activity'] ?? '';
$done = $_SESSION['schedule'][$i]['done'] ?? false;
?>

<tr>
<td>
<input type="time" name="time[]" value="<?= $time ?>"
style="padding:5px; border-radius:8px; border:1px solid #ccc;">
</td>

<td>
<select name="activity[]" style="width:100%; padding:8px; border-radius:10px; border:none; background:#f5ebe0;">
<option value="">Select activity</option>

<?php foreach($todos as $t): ?>
<option value="<?= $t['todo'] ?>" <?= $act == $t['todo'] ? 'selected' : '' ?>>
<?= $t['todo'] ?>
</option>
<?php endforeach; ?>

</select>
</td>

<td style="text-align:center;">
<input type="checkbox" name="done[<?= $i ?>]" <?= $done ? 'checked' : '' ?>
style="transform:scale(1.3);">
</td>
</tr>

<?php endfor; ?>

</table>
</div>

<!-- TODO LIST -->
<div style="flex:1; background:#e6ccb2; padding:20px; border-radius:20px; box-shadow:0 8px 20px rgba(0,0,0,0.1);">

<h3 style="background:#b08968; color:white; padding:8px 20px; border-radius:20px;">
📝 To Do (Recommendation)
</h3>

<?php if (!empty($todos)): ?>
    <?php foreach($todos as $t): ?>
        <div style="margin:10px 0; padding:10px; background:white; border-radius:10px;">
             <?= $t['todo'] ?>
        </div>
    <?php endforeach; ?>
<?php else: ?>
    <p>Tidak ada data dari API</p>
<?php endif; ?>

</div>

</div>

<!-- NOTES -->
<div style="margin-top:20px; background:#ddbea9; padding:20px; border-radius:20px;">
<h3>🧠 Notes</h3>

<textarea name="notes" rows="5"
style="width:100%; padding:10px; border-radius:10px; border:none;"><?= $_SESSION['notes'] ?></textarea>
</div>

<!-- BUTTON -->
<div style="text-align:center; margin-top:20px;">
<button style="padding:10px 25px; background:#7f5539; color:white; border:none; border-radius:20px;">
💾 Save
</button>
</div>

</form>

</body>
</html>