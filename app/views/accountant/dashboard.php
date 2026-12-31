<?php $title = "Accountant Dashboard"; require __DIR__ . "/header.php"; ?>
        <section class="cards">
            <div class="card1"><p>Total Fees</p><h2>Tk <?= $totalFee ?></h2></div>
            <div class="card1"><p>Total Collections</p><h2>Tk <?= $collected ?></h2></div>
            <div class="card1"><p>Outstanding Fees</p><h2>Tk <?= $outstanding ?></h2></div>
        </section>
<?php require __DIR__ . "/footer.php"; ?>
