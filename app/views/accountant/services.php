<?php $title = "Service Charge Calculation"; require __DIR__ . "/header.php"; ?>
        <section class="management">
            <form id="chargeForm" novalidate method="post" action="index.php?page=accountant-services&month=<?= $month ?>&student=<?= $userId ?>">
                <input type="hidden" name="csrf" value="<?= $_SESSION["csrf"] ?>">
                    <span class="message error" id="err-student"><?= htmlspecialchars($errors["student"] ?? "") ?></span>
                <div class="form-group">
                    <label>Meals (tick = meal taken)</label>
                    <div class="table-container meal-table"><table>
                        <tr><th>Day</th><th>Breakfast</th><th>Lunch</th><th>Dinner</th></tr>
                        <?php for ($d = 0; $d < 30; $d++) { ?>
                        <tr>
                            <td>Day <?= $d + 1 ?></td>
                            <?php for ($k = 0; $k < 3; $k++) { $i = $d * 3 + $k; ?>
                            <td><input type="checkbox" class="mealBox" name="meal[<?= $i ?>]" <?= substr($selected["meals"], $i, 1) === "1" ? "checked" : "" ?>></td>
                            <?php } ?>
                        </tr>
                        <?php } ?>
                    </table></div>
                    <button type="button" class="reset-button" data-meals="1">Tick All Meals</button>
                    <button type="button" class="reset-button" data-meals="0">Untick All Meals</button>
                </div>
                <?php foreach (array("laundry" => "Laundry in kg (Tk 40 per kg)", "cleaning" => "Room Cleaning Requests (Tk 50 each)", "other" => "Other Charges (Tk)") as $field => $label) { ?>
                <div class="form-group">
                    <label for="<?= $field ?>"><?= $label ?></label>
                    <input type="number" id="<?= $field ?>" name="<?= $field ?>" min="0" value="<?= htmlspecialchars($selected[$field]) ?>" required>
                    <span class="message error" id="err-<?= $field ?>"><?= htmlspecialchars($errors[$field] ?? "") ?></span>
                </div>
                <?php } ?>
                <button type="submit" name="save_charge" class="submit-button">Calculate &amp; Save</button>
                <p id="formMessage" class="message"></p>
            </form>
        </section>
        <section class="management">
            <div class="heading"><div><h2>Service Charges of All Students</h2></div></div>
            <div class="table-container"><table id="chargeTable">
                <tr><th>Student</th><th>Meals</th><th>Laundry</th><th>Cleaning</th><th>Other</th><th>Total</th></tr>
                <?php foreach ($rows as $r) { ?>
                <tr><td><?= htmlspecialchars($r["name"]) ?></td><td><?= $r["meals"] ?></td><td><?= $r["laundry"] ?></td><td><?= $r["cleaning"] ?></td><td><?= $r["other"] ?></td><td><b><?= $r["service"] ?></b></td></tr>
                <?php } ?>
            </table></div>
        </section>
        <script src="public/js/accountant-meals.js"></script>
        <script src="public/js/accountant-ajax.js"></script>
<?php require __DIR__ . "/footer.php"; ?>
