<?php require "../includes/header.php" ?>

<?php
if (isset($_SESSION["username"])) {
  echo"
  <script>
    window.location.href='". APPURL ."/index.php'
  </script>";
}


$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $password = $_POST["password"];

    if (empty($email) or empty($password)) {
        $message = "<div class='alert alert-warning'>One or more input empty!</div>";
    } else {
        try {
            require "../config/db.php";

            $sql = "SELECT * FROM users WHERE email = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user && password_verify($password, $user["password"])) {
                $_SESSION["username"] = $user["username"];
                $_SESSION["id"] = $user["id"];
                // header("Location: " . APPURL . "/index.php");
                // exit; // Important: exit after redirect
                echo "
                <script>
                window.location.href='". APPURL ."/index.php'
                </script>
                ";
            } else {
                $message = "<div class='alert alert-danger'>Email or Password is wrong</div>";
            }
        } catch (PDOException $e) {
            $message = "<div class='alert alert-danger'>Failed to login. Please try again later.</div>";
        }
    }
}
?>
    <div class="hero-wrap js-fullheight" style="background-image: url('<?php echo APPURL; ?>/images/image_2.jpg');" data-stellar-background-ratio="0.5">
        <div class="overlay"></div>
        <div class="container">
            <div class="row no-gutters slider-text js-fullheight align-items-center justify-content-start" data-scrollax-parent="true">
                <div class="col-md-7 ftco-animate">
                    <!-- <h2 class="subheading">Welcome to Vacation Rental</h2>
                    <h1 class="mb-4">Rent an appartment for your vacation</h1>
                    <p><a href="#" class="btn btn-primary">Learn more</a> <a href="#" class="btn btn-white">Contact us</a></p> -->
                </div>
            </div>
        </div>
    </div>

    <section class="ftco-section ftco-book ftco-no-pt ftco-no-pb">
        <div class="container">
            <div class="row justify-content-middle" style="margin-left: 397px;">
                <div class="col-md-6 mt-5">
                    <form action="login.php" method="POST" class="appointment-form" style="margin-top: -568px;">
                        <h3 class="mb-3">Login</h3>
                        
                        <?php if (!empty($message)): ?>
                            <?php echo $message; ?>
                        <?php endif; ?>
                        
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <input type="email" name="email" class="form-control" placeholder="Email" required>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="form-group">
                                    <input type="password" name="password" class="form-control" placeholder="Password" required>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="form-group">
                                    <input type="submit" value="Login" class="btn btn-primary py-3 px-4">
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <?php require "../includes/footer.php"; ?>
</body>
</html>