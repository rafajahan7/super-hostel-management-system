<?php $title = "Monthly Financial Report"; require __DIR__ . "/header.php"; ?>
        <section class="management">
            <div class="table-container"><table>
                <tr><th>Item</th><th>Amount (Tk)</th></tr>
                <tr><td>Hostel fee collected</td><td><?= $collected ?></td></tr>
                <tr><td>Meals revenue</td><td><?= $mealTotal ?></td></tr>
                <tr><td>Laundry, room cleaning and other services</td><td><?= $otherTotal ?></td></tr>
                <tr><td>Outstanding fees</td><td><?= $outstanding ?></td></tr>
                <tr><td><b>Total income (fees + services)</b></td><td><b><?= $collected + $mealTotal + $otherTotal ?></b></td></tr>
            </table></div>
        </section>
<?php require __DIR__ . "/footer.php"; ?>
