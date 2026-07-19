<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Form ka data receive karna aur secure banana
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $company = htmlspecialchars($_POST['company']);
    $country = htmlspecialchars($_POST['country']);
    $requirements = htmlspecialchars($_POST['requirements']);

    // Jis email par aapko customer ki request chahiye
    $to = "contactqaaf@gmail.com"; 
    $subject = "New Quote Request from Website - " . $company;
    
    // Multipart mixed email ke liye boundary setup
    $boundary = md5(time());

    // Headers config
    $headers = "MIME-Version: 1.0\r\n";
    $headers .= "From: noreply@outfitory.com\r\n";
    $headers .= "Reply-To: " . $email . "\r\n";
    $headers .= "X-Mailer: PHP/" . phpversion() . "\r\n";
    $headers .= "Content-Type: multipart/mixed; boundary=\"$boundary\"\r\n";

    // 1. Email ka Text Message part
    $message = "--$boundary\r\n";
    $message .= "Content-Type: text/plain; charset=UTF-8\r\n";
    $message .= "Content-Transfer-Encoding: 7bit\r\n\r\n";
    $message .= "You have received a new quote request from your website.\n\n";
    $message .= "Name: " . $name . "\n";
    $message .= "Email: " . $email . "\n";
    $message .= "Company/Brand: " . $company . "\n";
    $message .= "Country: " . $country . "\n";
    $message .= "Requirements:\n" . $requirements . "\n\r\n";

    // 2. File Attachment part handling
    if (isset($_FILES['tech_file']) && $_FILES['tech_file']['error'] == UPLOAD_ERR_OK) {
        $file_tmp_name = $_FILES['tech_file']['tmp_name'];
        $file_name     = $_FILES['tech_file']['name'];
        $file_size     = $_FILES['tech_file']['size'];
        $file_type     = $_FILES['tech_file']['type'];

        // Max Size Validate (20MB = 20 * 1024 * 1024 bytes)
        $max_size = 20 * 1024 * 1024; 
        if ($file_size > $max_size) {
            echo "<script>alert('Error: File size exceeds the 20MB limit.'); window.history.back();</script>";
            exit;
        }

        /* 
           TABDEELI: Humne $allowed_extensions wala filter yahan se hata diya hai.
           Ab customer kisi bhi format (.zip, .rar, .ai, .psd, .docx, .pdf, etc.) ki file upload kar sakta hai.
        */

        // File ko read aur encode karna attachment ke liye
        $handle = fopen($file_tmp_name, "r");
        $content = fread($handle, $file_size);
        fclose($handle);
        $encoded_content = chunk_split(base64_encode($content));

        // Attachment ko message data ke sath jorna
        $message .= "--$boundary\r\n";
        $message .= "Content-Type: $file_type; name=\"$file_name\"\r\n";
        $message .= "Content-Disposition: attachment; filename=\"$file_name\"\r\n";
        $message .= "Content-Transfer-Encoding: base64\r\n\r\n";
        $message .= $encoded_content . "\r\n";
    }

    $message .= "--$boundary--";

    // Email Send karne ki command aur alert response
    if (mail($to, $subject, $message, $headers)) {
        echo "<script>alert('Thank you! Your inquiry and tech file have been sent successfully. We will contact you soon.'); window.location.href='index.html';</script>";
    } else {
        echo "<script>alert('Oops! Something went wrong. Please try again or contact us via WhatsApp.'); window.location.href='index.html';</script>";
    }
}
?>