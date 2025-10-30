<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $course = $_POST['course'];
    $gender = $_POST['gender'];

    echo "
    <html>
    <head>
        <title>Form Submitted</title>
        <style>
            body {
                font-family: Arial;
                background-color: #f0f2f5;
                display: flex;
                justify-content: center;
                align-items: center;
                height: 100vh;
            }
            .result {
                background: white;
                padding: 30px;
                border-radius: 10px;
                box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
                width: 400px;
            }
            h2 { color: #007BFF; text-align: center; }
            p { font-size: 16px; }
        </style>
    </head>
    <body>
        <div class='result'>
            <h2>Registration Successful!</h2>
            <p><strong>Name:</strong> $fullname</p>
            <p><strong>Email:</strong> $email</p>
            <p><strong>Phone:</strong> $phone</p>
            <p><strong>Course:</strong> $course</p>
            <p><strong>Gender:</strong> $gender</p>
        </div>
    </body>
    </html>";
}
?>
