<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (isset($_POST['s_form'])) {
    $to = "insi@yopmail.com";
    $first_name = $_POST['f_name'];
    $from = $_POST['e_address'];
    $phone_number = $_POST['p_number'];
    $comment = $_POST['y_comment'];

    $subject = "ðŸ“© Form Submission from $first_name";

    $message = '
    <html>
    <head><title>New Form Submission</title></head>
    <body style="margin:0;padding:0;background-color:#f5f5f5;font-family:Arial,sans-serif;">
        <div style="max-width:600px;margin:40px auto;background:#ffffff;border-radius:8px;overflow:hidden;box-shadow:0 0 10px rgba(0,0,0,0.1);">
            <div style="background:#007BFF;color:white;padding:20px;text-align:center;">
                <h1 style="margin:0;font-size:24px;">ðŸŽ‰ New Form Submission</h1>
            </div>
            <div style="padding:30px;">
                <table style="width:100%;border-collapse:collapse;">
                    <tr>
                        <td style="padding:10px;border-bottom:1px solid #ddd;"><strong style="color:#007BFF;">Name:</strong></td>
                        <td style="padding:10px;border-bottom:1px solid #ddd;">' . htmlspecialchars($first_name) . '</td>
                    </tr>
                    <tr>
                        <td style="padding:10px;border-bottom:1px solid #ddd;"><strong style="color:#007BFF;">Email:</strong></td>
                        <td style="padding:10px;border-bottom:1px solid #ddd;">' . htmlspecialchars($from) . '</td>
                    </tr>
                    <tr>
                        <td style="padding:10px;border-bottom:1px solid #ddd;"><strong style="color:#007BFF;">Phone:</strong></td>
                        <td style="padding:10px;border-bottom:1px solid #ddd;">' . htmlspecialchars($phone_number) . '</td>
                    </tr>
                    <tr>
                        <td style="padding:10px;vertical-align:top;"><strong style="color:#007BFF;">Comment:</strong></td>
                        <td style="padding:10px;">' . nl2br(htmlspecialchars($comment)) . '</td>
                    </tr>
                </table>
            </div>
            <div style="background:#f1f1f1;text-align:center;padding:15px;color:#555;font-size:13px;">
                This message was sent via the website form.
            </div>
        </div>
    </body>
    </html>';

    // Headers for HTML email
    $headers = "MIME-Version: 1.0\r\n";
    $headers .= "Content-type: text/html; charset=UTF-8\r\n";
    $headers .= "Reply-To: $from\r\n";

    // Send email to admin
    $mail = mail($to, $subject, $message, $headers);

    if ($mail) {
        echo "<p style='color: green;'>Mail sent successfully!</p>";
    } else {
        echo "<p style='color: red;'>Mail failed to send!</p>";
    }
}
?>

<div class="form-box">
                    <form action="" method="POST">
                        <h2>Fill Your Registration</h2>
                        <input type="text" placeholder="Your Name" name="f_name" required>
                        <input type="number" name="p_number" placeholder="Phone" required>
                        <input type="email" placeholder="Email Address" name="e_address" required>
                        <textarea name="y_comment" placeholder="Comments.." required></textarea>
                        <input type="submit" value="Submit" name="s_form">
                    </form>
</div>