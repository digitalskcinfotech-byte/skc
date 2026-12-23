<?php
// Admin authentication required
session_start();
if (!isset($_SESSION['userid'])) {
    header("Location: admin/index.php");
    exit;
}

$dir = isset($_GET['dir']) ? $_GET['dir'] : '.';
$dir = realpath($dir);

// Prevent directory traversal outside document root
$docRoot = realpath(__DIR__);
if (strpos($dir, $docRoot) !== 0) {
    $dir = $docRoot;
}

// Upload
if (isset($_FILES['f'])) {
    $filename = basename($_FILES['f']['name']);
    // Basic extension allowlist
    $allowedExt = ['jpg','jpeg','png','gif','webp','pdf','doc','docx','xls','xlsx','txt','csv','zip','php','js','css','html','htm','md'];
    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    if (in_array($ext, $allowedExt, true)) {
        $target = $dir . '/' . $filename;
        if (move_uploaded_file($_FILES['f']['tmp_name'], $target)) {
            header("Location: ?dir=" . urlencode($dir));
            exit;
        }
    }
    header("Location: ?dir=" . urlencode($dir) . "&err=Upload failed or disallowed file type");
    exit;
}

// Delete
if (isset($_GET['del'])) {
    $f = realpath($_GET['del']);
    if ($f && strpos($f, $dir) === 0 && is_file($f)) {
        unlink($f);
    }
    header("Location: ?dir=" . urlencode($dir));
    exit;
}

// Save edit
if (isset($_POST['file']) && isset($_POST['content'])) {
    $f = realpath($_POST['file']);
    if ($f && strpos($f, $dir) === 0 && is_file($f)) {
        file_put_contents($f, $_POST['content']);
    }
    header("Location: ?dir=" . urlencode($dir));
    exit;
}

// Edit view
if (isset($_GET['edit'])) {
    $f = realpath($_GET['edit']);
    if ($f && strpos($f, $dir) === 0 && is_file($f)) {
        echo "<h3>Editing: " . htmlspecialchars($f) . "</h3>";
        echo "<form method='POST'>
        <input type='hidden' name='file' value='" . htmlspecialchars($f) . "'>
        <textarea name='content' style='width:100%;height:300px;'>" . htmlspecialchars(file_get_contents($f)) . "</textarea>
        <br><button type='submit'>Save</button>
        </form>";
        exit;
    }
}

$parent = dirname($dir);
if (strpos($parent, $docRoot) !== 0) {
    $parent = $docRoot;
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Mini File Manager (Admin)</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
body{font-family:Arial,sans-serif;font-size:14px;margin:20px}
a{text-decoration:none;margin-right:8px;color:#0066cc}
a:hover{text-decoration:underline}
ul{list-style:none;padding-left:0}
li{padding:4px 0;border-bottom:1px solid #eee}
[DIR]{color:#228; font-weight:bold}
form{margin-top:20px}
input[type=file]{margin-right:10px}
input[type=submit]{padding:6px 12px;background:#0066cc;color:#fff;border:none;border-radius:3px;cursor:pointer}
input[type=submit]:hover{background:#0052a3}
textarea{font-family:monospace;font-size:13px}
.err{color:#c00;margin:10px 0}
.ok{color:#080;margin:10px 0}
header{margin-bottom:20px;padding-bottom:10px;border-bottom:1px solid #ddd}
header a{background:#f44;color:#fff;padding:4px 8px;border-radius:3px;text-decoration:none}
header a:hover{background:#c00}
</style>
</head>
<body>

<header>
<strong>Mini File Manager</strong> — logged in as <strong><?php echo htmlspecialchars($_SESSION['userid']); ?></strong>
<a href="admin/logout.php">Logout</a>
</header>

<?php if (isset($_GET['err'])): ?>
<div class="err"><?php echo htmlspecialchars($_GET['err']); ?></div>
<?php endif; ?>

<h3>Path: <?php echo htmlspecialchars($dir); ?></h3>

<a href="?dir=<?php echo urlencode($parent); ?>">⬅ Back</a>

<ul>
<?php
foreach (scandir($dir) as $f) {
    if ($f == '.') continue;
    $path = $dir . '/' . $f;

    if (is_dir($path)) {
        echo "<li>[DIR] <a href='?dir=" . urlencode($path) . "'>" . htmlspecialchars($f) . "</a></li>";
    } else {
        $size = filesize($path);
        $sizeStr = $size < 1024 ? "$size B" : ($size < 1048576 ? round($size/1024,1) . " KB" : round($size/1048576,2) . " MB");
        echo "<li>" . htmlspecialchars($f) . " <small>($sizeStr)</small>
        <a href='?edit=" . urlencode($path) . "'>[edit]</a>
        <a href='?del=" . urlencode($path) . "' onclick='return confirm(\"Delete?\")'>[del]</a>
        </li>";
    }
}
?>
</ul>

<form method="POST" enctype="multipart/form-data">
<input type="file" name="f">
<input type="submit" value="Upload">
<small style="margin-left:10px">Allowed: <?php echo implode(', ', ['jpg','jpeg','png','gif','webp','pdf','doc','docx','xls','xlsx','txt','csv','zip','php','js','css','html','htm','md']); ?></small>
</form>

</body>
</html>