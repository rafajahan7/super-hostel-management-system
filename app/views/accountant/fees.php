<?php $title = "Hostel Fee Management"; require __DIR__ . "/header.php"; ?>
        <section class="management">
            <div class="heading"><div><h2>Record a Payment</h2></div></div>
            <form id="paymentForm" novalidate method="post" action="index.php?page=accountant-fees&month=<?= $month ?>">
                <input type="hidden" name="csrf" value="<?= $_SESSION["csrf"] ?>">
                <div class="form-group">
                    <label for="payer">Student</label>
                    <select id="payer" name="student">
                        <?php foreach ($students as $s) { ?>
                        <option value="<?= $s["id"] ?>" <?= $s["id"] == $userId ? "selected" : "" ?>><?= htmlspecialchars($s["full_name"]) ?></option>
                        <?php } ?>
                    </select>
                    <span class="message error" id="err-student"><?= htmlspecialchars($errors["student"] ?? "") ?></span>
                </div>
                <div class="form-group">
                    <label for="amount">Amount Paid (Tk)</label>
                    <input type="number" id="amount" name="amount" value="<?= htmlspecialchars($old["amount"]) ?>" min="1" max="<?= MONTHLY_FEE ?>" required>
                    <span class="message error" id="err-amount"><?= htmlspecialchars($errors["amount"] ?? "") ?></span>
                </div>
                <div class="form-group">
                    <label for="pay_date">Payment Date</label>
                    <input type="date" id="pay_date" name="pay_date" value="<?= htmlspecialchars($old["pay_date"]) ?>" required>
                    <span class="message error" id="err-pay_date"><?= htmlspecialchars($errors["pay_date"] ?? "") ?></span>
                </div>
                <div class="form-group">
                    <label for="method">Payment Method</label>
                    <select id="method" name="method">
                        <option <?= $old["method"] == "Cash" ? "selected" : "" ?>>Cash</option>
                        <option <?= $old["method"] == "Bank Transfer" ? "selected" : "" ?>>Bank Transfer</option>
                        <option <?= $old["method"] == "bKash" ? "selected" : "" ?>>bKash</option>
                    </select>
                    <span class="message error" id="err-method"><?= htmlspecialchars($errors["method"] ?? "") ?></span>
                </div>
                <button type="submit" name="add_payment" class="submit-button">Save Payment</button>
                <p id="formMessage" class="message"></p>
            </form>
        </section>
        <section class="management">
            <div class="heading"><div><h2>Student Balances</h2></div></div>
            <div class="table-container"><table id="balanceTable">
                <tr><th>Student</th><th>Total Fee</th><th>Paid</th><th>Outstanding</th></tr>
                <?php foreach ($rows as $r) { ?>
                <tr><td><?= htmlspecialchars($r["name"]) ?></td><td><?= MONTHLY_FEE ?></td><td><?= $r["paid"] ?></td><td><?= $r["due"] ?></td></tr>
                <?php } ?>
            </table></div>
        </section>
        <section class="management">
            <div class="heading"><div><h2>Payment History</h2></div></div>
            <div class="table-container"><table id="historyTable">
                <tr><th>Date</th><th>Student</th><th>Amount</th><th>Method</th></tr>
                <?php foreach ($payments as $p) { ?>
                <tr><td><?= $p["pay_date"] ?></td><td><?= htmlspecialchars($p["full_name"]) ?></td><td><?= $p["amount"] ?></td><td><?= htmlspecialchars($p["method"]) ?></td></tr>
                <?php } ?>
            </table></div>
        </section>
        <script src="public/js/accountant-ajax.js"></script>
<?php require __DIR__ . "/footer.php"; ?>
