<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Reserve a Table | Puloraca Fusion</title>
  <style>
    body { font-family: Arial, sans-serif; background: #f7f3ed; color: #24211d; }
    main { max-width: 32rem; margin: 2rem auto; padding: 1rem; }
    label { display: block; margin-top: 1rem; }
    input { box-sizing: border-box; display: block; width: 100%; padding: .5rem; font: inherit; }
    button { margin-top: 1rem; padding: .6rem 1rem; font: inherit; }
  </style>
</head>
<body>
  <main>
    <a href="index.php">Back to home</a>
    <h1>Reserve a Table</h1>
    <p>Demo only. No reservation will be saved. Use fictional details.</p>
    <form id="reservation-demo">
      <label>Name <input type="text" required></label>
      <label>Email <input type="email" required></label>
      <label>Phone <input type="tel" required></label>
      <label>Date <input type="date" required></label>
      <label>Time <input type="time" required></label>
      <label>Guests <input type="number" min="1" required></label>
      <button type="submit">Try reservation</button>
    </form>
    <p id="result" role="status"></p>
  </main>
  <script>
    document.getElementById("reservation-demo").addEventListener("submit", function (event) {
      event.preventDefault();
      document.getElementById("result").textContent = "Demo complete. No reservation was saved.";
    });
  </script>
</body>
</html>
