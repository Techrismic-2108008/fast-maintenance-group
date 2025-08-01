<?php  
if (isset($_POST['submit'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $location = trim($_POST['location']);
    $message = trim($_POST['message']);

    if (empty($name) || empty($email) || empty($phone) || empty($location) || empty($message)) {
        $msg = '<div class="alert alert-warning col-sm-6 ml-3 mt-2" role="alert">Fill All The Fields..</div>';
    } else {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $msg = '<div class="alert alert-danger col-sm-6 ml-3 mt-2" role="alert">Invalid Email Format</div>';
        } else {
            $mailTo = "groupfastmaintenance@gmail.com";
            $subject = "Contact Form Submission";
            $txt = "You have received an email from $name.\n\nPhone: $phone\nLocation: $location\n\nMessage:\n$message";
            $headers = "From: $email";

            if (mail($mailTo, $subject, $txt, $headers)) {
                $msg = '<div class="alert alert-success col-sm-6 mt-2" role="alert">Sent Successfully..</div>';
            } else {
                $msg = '<div class="alert alert-danger col-sm-6 mt-2" role="alert">Failed to Send Email</div>';
            }
        }
    }
}
?>



<div class="col-md-4 mb-4 offset-md-2 bg-dark shadow-lg text-center">      <!-- start 1st column -->
    <form action="" method="POST" class="font-weight-bold">
        <input type="text" class="form-control mt-3" name="name" placeholder="Name" required><br>
        <input type="email" class="form-control" name="email" placeholder="Email" required><br>
        <input type="tel" class="form-control" name="phone" placeholder="Ph Number" onkeypress="isInputNumber(event)" required><br>
        <input type="text" class="form-control" name="location" placeholder="Location" required><br>
        <textarea class="form-control" name="message" placeholder="Type your message here.." style="height:100px;" required></textarea>
        <input type="submit" class="btn btn-success mt-1" value="Send" name="submit"><br>
        <?php if (isset($msg)) { echo $msg; } ?>
    </form>
</div>       <!-- end 1st column -->



<script>
    function isInputNumber(evt) {
        var ch = String.fromCharCode(evt.which);
        if (!(/[0-9]/.test(ch))) {
            evt.preventDefault();
        }
    }
</script>
