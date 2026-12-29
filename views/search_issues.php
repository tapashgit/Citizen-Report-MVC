<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    exit;
}

include(__DIR__ . "/../models/db.php");

$uid_str = (string) $_SESSION['user_id'];
$search = trim($_GET['search'] ?? '');
$status = trim($_GET['status'] ?? '');
$where = [];

if ($search !== '') {
    $s = mysqli_real_escape_string($conn, $search);
    $where[] = "(issue_type LIKE '%$s%' OR location LIKE '%$s%' OR description LIKE '%$s%' OR status LIKE '%$s%' OR fullname LIKE '%$s%')";
}

if ($status !== '') {
    $st = mysqli_real_escape_string($conn, $status);
    $where[] = "status = '$st'";
}

$sql = "SELECT * FROM report_issues";
if (!empty($where)) {
    $sql .= " WHERE " . implode(" AND ", $where);
}
$sql .= " ORDER BY id DESC";

$res = mysqli_query($conn, $sql);

$qs = [];
if ($search !== '') $qs['search'] = $search;
if ($status !== '') $qs['status'] = $status;
$back = !empty($qs) ? '?' . http_build_query($qs) : '';

while ($row = mysqli_fetch_assoc($res)) {
    $id = (int) $row['id'];
    $map_url = "https://www.google.com/maps/search/?api=1&query=" . urlencode($row['location']);

    $users = [];
    if (!empty($row['reacted_users'])) {
        $users = array_filter(array_map('trim', explode(',', $row['reacted_users'])));
    }
    $reacted = in_array($uid_str, $users, true);
    $count = count($users);
    ?>
    <tr>
        <td><?php echo $id; ?></td>
        <td><?php echo htmlspecialchars($row['issue_type']); ?></td>
        <td><a href="<?php echo $map_url; ?>" target="_blank"><?php echo htmlspecialchars($row['location']); ?></a></td>
        <td><?php echo htmlspecialchars($row['status']); ?></td>
        <td>
            <form method="post" action="issues.php<?php echo $back; ?>" style="display:inline;">
                <input type="hidden" name="react_issue_id" value="<?php echo $id; ?>">
                <label><input type="radio" name="react_val" value="1" <?php echo $reacted ? 'checked' : ''; ?> onchange="this.form.submit();"> React</label>
                <label><input type="radio" name="react_val" value="0" <?php echo !$reacted ? 'checked' : ''; ?> onchange="this.form.submit();"> None</label>
                <span>(<?php echo $count; ?>)</span>
            </form>
        </td>
        <td><a href="issue_detail.php?id=<?php echo $id; ?>">More Details</a></td>
    </tr>
    <?php
}
?>
