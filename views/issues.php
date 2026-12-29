<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include(__DIR__ . "/../models/db.php");

$uid_str = (string) $_SESSION['user_id'];
$search = "";
$status_filter = "";
$conditions = [];

if (isset($_GET['search']) && trim($_GET['search']) != "") {
    $search = trim($_GET['search']);
    $safe_search = mysqli_real_escape_string($conn, $search);
    $conditions[] = "(issue_type LIKE '%$safe_search%'
                    OR location LIKE '%$safe_search%'
                    OR description LIKE '%$safe_search%'
                    OR status LIKE '%$safe_search%'
                    OR fullname LIKE '%$safe_search%')";
}

if (isset($_GET['status']) && $_GET['status'] != "") {
    $status_filter = $_GET['status'];
    $safe_status = mysqli_real_escape_string($conn, $status_filter);
    $conditions[] = "status = '$safe_status'";
}

// Radio React update inside report_issues.reacted_users
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['react_issue_id'])) {
    $react_id = (int) $_POST['react_issue_id'];
    $val = $_POST['react_val'] ?? '';

    if ($react_id > 0) {
        $res = mysqli_query($conn, "SELECT reacted_users FROM report_issues WHERE id = $react_id");
        if ($res && $row = mysqli_fetch_assoc($res)) {
            $list = [];
            if (!empty($row['reacted_users'])) {
                $list = array_filter(array_map('trim', explode(',', $row['reacted_users'])));
            }

            if ($val === '1' && !in_array($uid_str, $list, true)) {
                $list[] = $uid_str;
            } elseif ($val === '0') {
                $list = array_values(array_diff($list, [$uid_str]));
            }

            $new_list = implode(',', $list);
            $new_count = count($list);
            $safe_list = mysqli_real_escape_string($conn, $new_list);

            mysqli_query(
                $conn,
                "UPDATE report_issues
                 SET reacted_users = '$safe_list', upvotes = $new_count
                 WHERE id = $react_id"
            );
        }
    }

    $query_params = [];
    if ($search != "") {
        $query_params['search'] = $search;
    }
    if ($status_filter != "") {
        $query_params['status'] = $status_filter;
    }
    $redirect = "issues.php" . (!empty($query_params) ? "?" . http_build_query($query_params) : "");
    header("Location: " . $redirect);
    exit();
}

$sql = "SELECT * FROM report_issues";
if (!empty($conditions)) {
    $sql .= " WHERE " . implode(" AND ", $conditions);
}
$sql .= " ORDER BY id DESC";
$result = mysqli_query($conn, $sql);

$qs = [];
if ($search != "") $qs['search'] = $search;
if ($status_filter != "") $qs['status'] = $status_filter;
$back_qs = !empty($qs) ? '?' . http_build_query($qs) : '';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Citizen Report - Public Issues</title>
    <link rel="stylesheet" href="../views/style.css">
</head>
<body>
    <div class="header">
        <div>
            <h1><span class="all">C</span>itizen Report</h1>
            <p>A Citizen-Powered Public Issue Reporting Platform</p>
        </div>
        <div>
            <img src="../views/last.jpg" alt="Name">
        </div>
    </div>

<div class="navigation">
    <a href="index.php">Home</a>
    <a href="report.php">Report Issue</a>
    <a href="issues.php">Public Issues</a>
    <a href="areas.php">Area Safety & Visiting</a>
    <a href="community.php">Community Help</a>
    <a href="about.php">About</a>
    <a href="profile.php">My Profile</a>
    <a href="login.php?logout=1">Logout</a>
</div>



    <div class="section">
        <h2>Public Issues</h2>
        <p>Recently reported problems in different areas.</p>

        <form method="get" style="margin-bottom: 14px;">
            <input type="text" id="searchBox" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search by issue type, location, description, or status">
            <?php if ($status_filter != "") { ?>
                <input type="hidden" name="status" value="<?php echo htmlspecialchars($status_filter); ?>">
            <?php } ?>
            <br><br>
            <input type="submit" value="Search">
            <a href="issues.php">Reset</a>
        </form>

        <div style="margin-bottom: 18px;">
            <b>Filter Status:</b>
            <a href="issues.php" class="statusLink" data-status="">All</a> |
            <a href="issues.php?status=Pending" class="statusLink" data-status="Pending">Pending</a> |
            <a href="issues.php?status=Under+Review" class="statusLink" data-status="Under Review">Under Review</a> |
            <a href="issues.php?status=In+Progress" class="statusLink" data-status="In Progress">In Progress</a> |
            <a href="issues.php?status=Resolved" class="statusLink" data-status="Resolved">Resolved</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Issue ID</th>
                    <th>Issue Type</th>
                    <th>Location</th>
                    <th>Status</th>
                    <th>React</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody id="issueRows">
                <?php while ($row = mysqli_fetch_assoc($result)) {
                    $issue_id = (int) $row['id'];
                    $map_url = "https://www.google.com/maps/search/?api=1&query=" . urlencode($row['location']);

                    $list = [];
                    if (!empty($row['reacted_users'])) {
                        $list = array_filter(array_map('trim', explode(',', $row['reacted_users'])));
                    }
                    $has_reacted = in_array($uid_str, $list, true);
                    $total_reacts = count($list);
                ?>
                    <tr>
                        <td><?php echo $issue_id; ?></td>
                        <td><?php echo htmlspecialchars($row['issue_type']); ?></td>
                        <td>
                            <a href="<?php echo $map_url; ?>" target="_blank">
                                <?php echo htmlspecialchars($row['location']); ?>
                            </a>
                        </td>
                        <td><?php echo htmlspecialchars($row['status']); ?></td>
                        <td>
                            <form method="post" action="issues.php<?php echo $back_qs; ?>" style="display:inline;">
                                <input type="hidden" name="react_issue_id" value="<?php echo $issue_id; ?>">
                                <label><input type="radio" name="react_val" value="1" <?php echo $has_reacted ? 'checked' : ''; ?> onchange="this.form.submit();"> React</label>
                                <label><input type="radio" name="react_val" value="0" <?php echo !$has_reacted ? 'checked' : ''; ?> onchange="this.form.submit();"> None</label>
                                <span>(<?php echo $total_reacts; ?>)</span>
                            </form>
                        </td>
                        <td>
                            <a href="issue_detail.php?id=<?php echo $issue_id; ?>">More Details</a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

    <div class="footer">
        <div>
            <p>Citizen Report | A Citizen-Powered Public Issue Reporting Platform</p>
        </div>
        <div>
            <p>© 2026 Citizen Report</p>
        </div>
    </div>

    <script>
    var currentStatus = <?php echo json_encode($status_filter); ?>;

    function runAjaxSearch() {
        var q = document.getElementById("searchBox").value;
        var xhr = new XMLHttpRequest();
        var url = "search_issues.php?search=" + encodeURIComponent(q) + "&status=" + encodeURIComponent(currentStatus);

        xhr.open("GET", url, true);
        xhr.onreadystatechange = function () {
            if (xhr.readyState === 4 && xhr.status === 200) {
                document.getElementById("issueRows").innerHTML = xhr.responseText;
            }
        };
        xhr.send();
    }

    document.getElementById("searchBox").addEventListener("keyup", runAjaxSearch);

    var links = document.getElementsByClassName("statusLink");
    for (var i = 0; i < links.length; i++) {
        links[i].addEventListener("click", function (e) {
            e.preventDefault();
            currentStatus = this.getAttribute("data-status");
            runAjaxSearch();
        });
    }
    </script>
</body>
</html>
