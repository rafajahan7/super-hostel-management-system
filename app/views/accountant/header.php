<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    <link rel="stylesheet" href="public/css/accountant.css">
</head>
<body>
    <nav class="sidebar">
        <h2>Super Hostel</h2>
        <p>ACCOUNTANT PANEL</p>
        <?php foreach (array("accountant" => "Dashboard", "accountant-fees" => "Fee Management", "accountant-services" => "Service Charges", "accountant-report" => "Monthly Report") as $link => $label) { ?>
            <a href="index.php?page=<?= $link ?>" class="<?= $page == $link ? "active" : "" ?>"><?= $label ?></a>
        <?php } ?>
        <a href="index.php">Visit Homepage</a>
        <a href="index.php?page=logout">Log Out</a>
    </nav>
    <div class="main">
        <div class="topbar">
            <div><h2><?= $title ?></h2></div>
            <div>
                <h4><?= htmlspecialchars($_SESSION["name"]) ?></h4>
                <small>Accountant Panel</small>
            </div>
        </div>
        <section class="management">
            <form method="get" action="index.php">
                <input type="hidden" name="page" value="<?= htmlspecialchars($page) ?>">
                <div class="form-group">
                    <label for="month">Month</label>
                    <input type="month" id="month" name="month" value="<?= $month ?>">
                </div>
                <?php if ($page == "accountant-services") { ?>
                <div class="form-group">
                    <label for="student">Student</label>
                    <select id="student" name="student">
                        <?php foreach ($students as $s) { ?>
                        <option value="<?= $s["id"] ?>" <?= $s["id"] == $userId ? "selected" : "" ?>><?= htmlspecialchars($s["full_name"]) ?></option>
                        <?php } ?>
                    </select>
                </div>
                <?php } ?>
                <button type="submit" class="submit-button">Show</button>
            </form>
            <p id="message" class="message"><?= htmlspecialchars($message) ?></p>
        </section>
