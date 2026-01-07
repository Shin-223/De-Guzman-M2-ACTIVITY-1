<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Simple Lending System</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            padding: 20px;
        }
        .container {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
        }
        h1 {
            text-align: center;
        }
        label {
            font-weight: bold;
        }
        input, select, button {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
        }
        button {
            background: #4CAF50;
            color: white;
            border: none;
            cursor: pointer;
        }
        .result {
            background: #e9f7ef;
            padding: 15px;
            border-radius: 5px;
        }
        .error {
            color: red;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Simple Lending System</h1>

    <form method="post">
        <label>Loan Amount (₱500 - ₱50,000)</label>
        <input type="number" name="loan_amount" min="500" max="50000" required>

        <label>Annual Interest Rate (%)</label>
        <input type="number" name="interest_rate" step="0.01" required>

        <label>Loan Term</label>
        <select name="term" required>
            <option value="1">1 month</option>
            <option value="3">3 months</option>
            <option value="6">6 months</option>
            <option value="9">9 months</option>
            <option value="12">12 months</option>
            <option value="24">24 months</option>
        </select>

        <button type="submit">Calculate Loan</button>
    </form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $loan = $_POST['loan_amount'];
    $annualRate = $_POST['interest_rate'];
    $months = $_POST['term'];

    if ($loan < 500 || $loan > 50000) {
        echo "<div class='error'>Loan amount must be between ₱500 and ₱50,000.</div>";
    } else {

        // Convert interest rate
        $monthlyRate = ($annualRate / 100) / 12;

        // Monthly payment formula
        if ($monthlyRate > 0) {
            $monthlyPayment = $loan * ($monthlyRate * pow(1 + $monthlyRate, $months)) /
                              (pow(1 + $monthlyRate, $months) - 1);
        } else {
            $monthlyPayment = $loan / $months;
        }

        $totalPayment = $monthlyPayment * $months;
        $totalInterest = $totalPayment - $loan;
        $monthlyInterest = $totalInterest / $months;
        ?>

        <div class="result">
            <h2>Loan Details</h2>
            <p><strong>Loan Amount:</strong> ₱<?= number_format($loan, 2) ?></p>
            <p><strong>Interest Rate:</strong> <?= number_format($annualRate, 2) ?>%</p>
            <p><strong>Loan Term:</strong> <?= $months ?> months</p>
            <hr>
            <p><strong>Monthly Interest:</strong> ₱<?= number_format($monthlyInterest, 2) ?></p>
            <p><strong>Total Interest:</strong> ₱<?= number_format($totalInterest, 2) ?></p>
            <p><strong>Total Amount to Pay:</strong> ₱<?= number_format($totalPayment, 2) ?></p>
            <p><strong>Payment per Month:</strong> ₱<?= number_format($monthlyPayment, 2) ?></p>
        </div>

<?php
    }
}
?>

</div>
</body>
</html>
