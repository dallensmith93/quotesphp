<?php
// index.php

// 1) Load the quotes array
$quotes = include __DIR__ . '/quotes.php';

// 2) Pick a random quote
$randomKey   = array_rand($quotes);
$randomQuote = $quotes[$randomKey];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Random Quote Generator</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f0f0f0;
      display: flex;
      align-items: center;
      justify-content: center;
      height: 100vh;
      margin: 0;
    }
    .quote-box {
      background: #fff;
      padding: 2rem;
      border-radius: 8px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      max-width: 600px;
      text-align: center;
    }
    .quote-text {
      font-size: 1.5rem;
      margin-bottom: 1.5rem;
      color: #333;
    }
    .new-quote-btn {
      background: #007BFF;
      color: #fff;
      border: none;
      padding: 0.75rem 1.5rem;
      font-size: 1rem;
      border-radius: 4px;
      cursor: pointer;
      transition: background 0.2s ease;
    }
    .new-quote-btn:hover {
      background: #0056b3;
    }
  </style>
</head>
<body>
  <div class="quote-box">
    <div class="quote-text">
      “<?php echo htmlspecialchars($randomQuote, ENT_QUOTES, 'UTF-8'); ?>”
    </div>
    <form method="get" action="">
      <button type="submit" class="new-quote-btn">New Quote</button>
    </form>
  </div>
</body>
</html>
