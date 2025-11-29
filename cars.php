<?php include 'header.php'; ?>

<h2>Our Latest Deals</h2>

<ul class="car-list">

    <li>
        <img src="img/vios.png" alt="Toyota Vios">
        <strong>Option 1: Toyota Vios</strong>
        <p>Special offer: ₱850,000</p>
    </li>

    <li>
        <img src="img/ranger.png" alt="Ford Ranger">
        <strong>Option 2: Ford Ranger</strong>
        <p>Special offer: ₱1,700,000</p>
    </li>

    <li>
        <img src="img/montero.png" alt="Mitsubishi Montero Sport">
        <strong>Option 3: Mitsubishi Montero Sport</strong>
        <p>Special offer: ₱1,600,000</p>
    </li>

</ul>

<h4 class = "desire">Select Your Desired Car</h4>

<div class="userinput">
    <form method="POST">
        <label for="car">Enter the option number (1, 2, or 3):</label><br><br>
        <input type="text" name="car" id="car" required>
        <button type="submit">Submit</button>
    </form>
</div>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $car = $_POST['car'];

    echo '<div class="output">';

    switch ($car) {
        case "1":
            echo "<p>You chose: <strong>Toyota Vios</strong> – ₱850,000</p>";
            break;
        case "2":
            echo "<p>You chose: <strong>Ford Ranger</strong> – ₱1,700,000</p>";
            break;
        case "3":
            echo "<p>You chose: <strong>Mitsubishi Montero Sport</strong> – ₱1,600,000</p>";
            break;
        default:
            echo "<p>Invalid option. Please enter 1, 2, or 3.</p>";
    }

    echo '</div>';
}
?>


<?php include 'footer.php'; ?>
