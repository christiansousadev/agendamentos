<?php
session_start();
error_reporting(1);

$db_config_path = '../application/config/database.php';

if (!isset($_SESSION["license_code"])) {
    $_SESSION["error"] = "Invalid purchase code!";
    header("Location: index.php");
    exit();
}

if (isset($_POST["btn_admin"])) {

    $_SESSION["db_host"] = $_POST['db_host'];
    $_SESSION["db_name"] = $_POST['db_name'];
    $_SESSION["db_user"] = $_POST['db_user'];
    $_SESSION["db_password"] = $_POST['db_password'];


    /* Database Credentials */
    defined("DB_HOST") ? null : define("DB_HOST", $_SESSION["db_host"]);
    defined("DB_USER") ? null : define("DB_USER", $_SESSION["db_user"]);
    defined("DB_PASS") ? null : define("DB_PASS", $_SESSION["db_password"]);
    defined("DB_NAME") ? null : define("DB_NAME", $_SESSION["db_name"]);

    /* Connect */
    $connection = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    $connection->query("SET CHARACTER SET utf8");
    $connection->query("SET NAMES utf8");

    /* check connection */
    if (mysqli_connect_errno()) {
        $error = 0;
    } else {
        
        mysqli_query($connection, "UPDATE settings SET version = '2.1' WHERE id = 1;");
        mysqli_query($connection, "ALTER TABLE `blog_posts` ADD `lang_id` INT NULL DEFAULT '1' AFTER `id`;");
        mysqli_query($connection, "ALTER TABLE `product_services` ADD `lang_id` INT NULL DEFAULT '1' AFTER `id`;");
        mysqli_query($connection, "ALTER TABLE `pages` ADD `lang_id` INT NULL DEFAULT '1' AFTER `id`;");
        mysqli_query($connection, "ALTER TABLE `faqs` ADD `lang_id` INT NULL DEFAULT '1' AFTER `id`;");
        mysqli_query($connection, "ALTER TABLE `testimonials` ADD `lang_id` INT NULL DEFAULT '1' AFTER `id`;");
        mysqli_query($connection, "ALTER TABLE `blog_category` ADD `lang_id` INT NULL DEFAULT '1' AFTER `id`;");

        mysqli_query($connection, "INSERT INTO `package` (`id`, `name`, `slug`, `price`, `monthly_price`, `lifetime_price`, `bill_type`, `is_special`, `status`) VALUES (NULL, 'Plus', 'Plus', '2000.99', '10.00', '20.00', 'year', '0', '0');");
        mysqli_query($connection, "ALTER TABLE `features` ADD `plus` VARCHAR(155) NULL DEFAULT NULL AFTER `premium`;");


        mysqli_query($connection, "ALTER TABLE `users` ADD `referral_id` VARCHAR(155) NULL DEFAULT NULL AFTER `role`;");
        mysqli_query($connection, "ALTER TABLE `users` ADD `referral_earn` VARCHAR(155) NULL DEFAULT '0' AFTER `referral_id`;");

        mysqli_query($connection, "ALTER TABLE `business` ADD `enable_whatsapp_msg` INT NULL DEFAULT '0' AFTER `enable_onsite`, ADD `ultramsg_instance_id` VARCHAR(155) NULL AFTER `enable_whatsapp_msg`, ADD `ultramsg_token` VARCHAR(155) NULL AFTER `ultramsg_instance_id`;");

       


        // import database table
        $query = '';
          $sqlScript = file('sql/settings_extra.sql');
          foreach ($sqlScript as $line) {
            
            $startWith = substr(trim($line), 0 ,2);
            $endWith = substr(trim($line), -1 ,1);
            
            if (empty($line) || $startWith == '--' || $startWith == '/*' || $startWith == '//') {
              continue;
            }
              
            $query = $query . $line;
            if ($endWith == ';') {
              mysqli_query($connection, $query) or die('<div class="error-response sql-import-response">Problem in executing the SQL query <b>' . $query. '</b></div>');
              $query= '';   
            }
        }


        // import database table
        $query = '';
          $sqlScript = file('sql/referral_payouts.sql');
          foreach ($sqlScript as $line) {
            
            $startWith = substr(trim($line), 0 ,2);
            $endWith = substr(trim($line), -1 ,1);
            
            if (empty($line) || $startWith == '--' || $startWith == '/*' || $startWith == '//') {
              continue;
            }
              
            $query = $query . $line;
            if ($endWith == ';') {
              mysqli_query($connection, $query) or die('<div class="error-response sql-import-response">Problem in executing the SQL query <b>' . $query. '</b></div>');
              $query= '';   
            }
        }

        // import database table
        $query = '';
          $sqlScript = file('sql/referral_settings.sql');
          foreach ($sqlScript as $line) {
            
            $startWith = substr(trim($line), 0 ,2);
            $endWith = substr(trim($line), -1 ,1);
            
            if (empty($line) || $startWith == '--' || $startWith == '/*' || $startWith == '//') {
              continue;
            }
              
            $query = $query . $line;
            if ($endWith == ';') {
              mysqli_query($connection, $query) or die('<div class="error-response sql-import-response">Problem in executing the SQL query <b>' . $query. '</b></div>');
              $query= '';   
            }
        }

        // import database table
        $query = '';
          $sqlScript = file('sql/referrals.sql');
          foreach ($sqlScript as $line) {
            
            $startWith = substr(trim($line), 0 ,2);
            $endWith = substr(trim($line), -1 ,1);
            
            if (empty($line) || $startWith == '--' || $startWith == '/*' || $startWith == '//') {
              continue;
            }
              
            $query = $query . $line;
            if ($endWith == ';') {
              mysqli_query($connection, $query) or die('<div class="error-response sql-import-response">Problem in executing the SQL query <b>' . $query. '</b></div>');
              $query= '';   
            }
        }



        mysqli_query($connection, "INSERT INTO `lang_values` (`type`, `label`, `keyword`, `english`) VALUES
        ('user', 'Withdrawal Amount', 'withdrawal-amount', 'Withdrawal Amount'),
        ('user', 'Request Sent', 'request-sent', 'Request Sent'),
        ('user', 'Total Referrals', 'total-referrals', 'Total Referrals'),
        ('user', 'Total Earnings', 'total-earnings', 'Total Earnings'),
        ('user', 'Total Withdraw', 'total-withdraw', 'Total Withdraw'),
        ('user', 'Minimum Payout Amounts', 'minimum-payout-amounts', 'Minimum Payout Amounts'),
        ('user', 'My Referral URL', 'my-referral-url', 'My Referral URL'),
        ('user', 'Referral policy', 'referral-policy', 'Referral policy'),
        ('user', 'First Successful Payment by Referred Person', 'first-successful-payment-by-referred-person', 'First Successful Payment by Referred Person'),
        ('user', 'Every Successful Payment by Referred Person', 'every-successful-payment-by-referred-person', 'Every Successful Payment by Referred Person'),
        ('user', 'Referral guidelines', 'referral-guidelines', 'Referral guidelines'),
        ('user', 'How It works', 'how-it-works', 'How It works'),
        ('user', 'Send Invitation', 'send-invitation', 'Send Invitation'),
        ('user', 'Send your referral link to your friends and tell them how cool is this', 'send-your-referral-link-to-your-friends-and-tell-them-how-cool-is-this', 'Send your referral link to your friends and tell them how cool is this'),
        ('user', 'Registration', 'registration', 'Registration'),
        ('user', 'Let them register using your referral link', 'let-them-register-using-your-referral-link', 'Let them register using your referral link'),
        ('user', 'Get Commissions', 'get-commissions', 'Get Commissions'),
        ('user', 'Earn commission for their first subscription plan payments!', 'earn-commission-for-their-first-subscription-plan-payments', 'Earn commission for their first subscription plan payments!'),
        ('user', 'Paypal Email', 'paypal-email', 'Paypal Email'),
        ('user', 'Bank Details', 'bank-details', 'Bank Details'),
        ('user', 'Referrals', 'referrals', 'Referrals'),
        ('user', 'Referrar Id', 'referrar-id', 'Referral Id '),
        ('user', 'Order Id', 'order-id', 'Order Id'),
        ('user', 'Commision', 'commision', 'Commission '),
        ('user', 'Commision Amount', 'commision-amount', 'Commission Amount'),
        ('user', 'Select your payment method', 'select-your-payment-method', 'Select your payment method'),
        ('user', 'Paypal', 'paypal', 'Paypal'),
        ('user', 'Bank', 'bank', 'Bank'),
        ('user', 'Method Details', 'method-details', 'Method Details'),
        ('user', 'Enable Referral', 'enable-referral', 'Enable Referral'),
        ('user', 'Choose Referral policy', 'choose-referral-policy', 'Choose Referral policy'),
        ('user', 'Commission only on first purchase', 'commission-only-on-first-purchase', 'Commission only on first purchase'),
        ('user', 'Commission on every purchase', 'commission-on-every-purchase', 'Commission on every purchase'),
        ('user', 'Commision Rate(%)', 'commision-rate', 'Commission Rate'),
        ('user', 'Minimum Payout', 'minimum-payout', 'Minimum Payout'),
        ('user', 'Refferal Guidelines', 'refferal-guidelines', 'Refferal Guidelines'),
        ('user', 'Payout Request', 'payout-request', 'Payout Request'),
        ('user', 'Completed Payout', 'completed-payout', 'Completed Payout'),
        ('user', 'Affiliate', 'affiliate', 'Affiliate'),
        ('user', 'Referral Settings', 'referral-settings', 'Referral Settings');");





            
      /* close connection */
      mysqli_close($connection);

      $redir = ((isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] == "on") ? "https" : "http");
      $redir .= "://" . $_SERVER['HTTP_HOST'];
      $redir .= str_replace(basename($_SERVER['SCRIPT_NAME']), "", $_SERVER['SCRIPT_NAME']);
      $redir = str_replace('updates/v2.1/', '', $redir);
      header("refresh:5;url=" . $redir);
      $success = 1;
    }



}

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Aoxio &bull; Update Installer</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" type="text/css" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="assets/css/libs/font-awesome.min.css">
    <link href="https://fonts.googleapis.com/css?family=Nunito+Sans:400,500,600,700&display=swap" rel="stylesheet">
    <script src="assets/js/jquery-1.12.4.min.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <div class="container">
        <div class="row">
            <div class="col-md-8 col-sm-12 col-md-offset-2">

                <div class="row">
                    <div class="col-sm-12 logo-cnt">
                        <p>
                           <img src="assets/img/logo.png" alt="">
                       </p>
                       <h1>Welcome to the update installer</h1>
                   </div>
               </div>

               <div class="row">
                <div class="col-sm-12">

                    <div class="install-box">

                        <div class="steps">
                            <div class="step-progress">
                                <div class="step-progress-line" data-now-value="100" data-number-of-steps="3" style="width: 100%;"></div>
                            </div>
                            <div class="step" style="width: 50%">
                                <div class="step-icon"><i class="fa fa-arrow-circle-right"></i></div>
                                <p>Start</p>
                            </div>
                            <div class="step active" style="width: 50%">
                                <div class="step-icon"><i class="fa fa-database"></i></div>
                                <p>Database</p>
                            </div>
                        </div>

                        <div class="messages">
                            <?php if (isset($message)) { ?>
                            <div class="alert alert-danger">
                                <strong><?php echo htmlspecialchars($message); ?></strong>
                            </div>
                            <?php } ?>
                            <?php if (isset($success)) { ?>
                            <div class="alert alert-success">
                                <strong>Completing Updates ... <i class="fa fa-spinner fa-spin fa-2x fa-fw"></i> Please wait 5 second </strong>
                            </div>
                            <?php } ?>
                        </div>

                        <div class="step-contents">
                            <div class="tab-1">
                                <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post">
                                    <div class="tab-content">
                                        <div class="tab_1">
                                            <h1 class="step-title">Database</h1>
                                            <div class="form-group">
                                                <label for="email">Host</label>
                                                <input type="text" class="form-control form-input" name="db_host" placeholder="Host"
                                                value="<?php echo isset($_SESSION["db_host"]) ? $_SESSION["db_host"] : 'localhost'; ?>" required>
                                            </div>
                                            <div class="form-group">
                                                <label for="email">Database Name</label>
                                                <input type="text" class="form-control form-input" name="db_name" placeholder="Database Name" value="<?php echo @$_SESSION["db_name"]; ?>" required>
                                            </div>
                                            <div class="form-group">
                                                <label for="email">Username</label>
                                                <input type="text" class="form-control form-input" name="db_user" placeholder="Username" value="<?php echo @$_SESSION["db_user"]; ?>" required>
                                            </div>
                                            <div class="form-group">
                                                <label for="email">Password</label>
                                                <input type="password" class="form-control form-input" name="db_password" placeholder="Password" value="<?php echo @$_SESSION["db_password"]; ?>">
                                            </div>

                                        </div>
                                    </div>

                                    <div class="buttons">
                                        <a href="index.php" class="btn btn-success btn-custom pull-left">Prev</a>
                                        <button type="submit" name="btn_admin" class="btn btn-success btn-custom pull-right">Finish</button>
                                    </div>
                                </form>
                            </div>
                        </div>


                    </div>
                </div>
            </div>


        </div>


    </div>


</div>

<?php

unset($_SESSION["error"]);
unset($_SESSION["success"]);

?>

</body>
</html>

