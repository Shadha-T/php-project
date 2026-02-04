<?php
session_start();

?>

<!DOCTYPE html>
<html>
<head>
    <style>
       
        #page-wrapper {
            transition: opacity 1s ease;
        }
    </style>
</head>
<body>
    <div id="page-wrapper">
        <h1>Student <?php echo htmlspecialchars($_SESSION['name'] ?? 'Portal'); ?></h1>
        <p>Attendance</p>
        <p>Payroll</p>
         <span id="timer">5</span> 
        <a href="logout.php">Logout</a>
    </div>

<script>
    let timeLeft = 5;
    const timerDisplay = document.getElementById('timer');
    const wrapper = document.getElementById('page-wrapper');

    const countdown = setInterval(() => {
        timeLeft--;
        if (timerDisplay) timerDisplay.textContent = timeLeft;
if (timeLeft <= 0) {
            clearInterval(countdown);
            wrapper.style.opacity = '0';
            setTimeout(() => {
                wrapper.style.display = 'none';
  }, 1000);
        }
    }, 1000);
</script>
</body>
</html>