<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Your Ticket</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f5f6fa;
      margin: 0;
      padding: 0;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      min-height: 100vh;
    }

    .ticket-container {
      background: #fff;
      padding: 40px;
      border-radius: 12px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
      text-align: center;
      max-width: 500px;
      width: 90%;
    }

    .ticket-container h1 {
      margin-bottom: 25px;
    }

    /* Main Ticket Button */
    .btn-primary-big {
      display: inline-block;
      margin: 15px 0;
      padding: 15px 40px;
      font-size: 20px;
      font-weight: 700;
      background: #007bff;
      color: #fff;
      text-decoration: none;
      border-radius: 8px;
      transition: all 0.3s ease;
      box-shadow: 0 6px 15px rgba(0, 123, 255, 0.3);
    }

    .btn-primary-big:hover {
      background: #0056b3;
      transform: translateY(-2px);
      box-shadow: 0 8px 20px rgba(0, 123, 255, 0.4);
    }

    /* Secondary Buttons */
    .btn-link {
      display: inline-block;
      margin: 10px;
      padding: 10px 20px;
      background: #6c757d;
      color: #fff;
      text-decoration: none;
      font-weight: 600;
      border-radius: 6px;
      transition: background 0.3s ease;
    }

    .btn-link:hover {
      background: #545b62;
    }
  </style>
</head>
<body>

  <div class="ticket-container">
    <h1>Your Payment was Successful!</h1>

    <!-- Big Primary Button -->
    
    <a href="temp_ticket_show.php" target="_blank" class="btn-primary-big">Take Your Ticket</a>

    <br><br>
    <!-- Secondary Buttons -->
    <a href="index.php" class="btn-link">Back To Home</a>
    <a href="logout.php" class="btn-link">Log Out</a>
  </div>

</body>
</html>