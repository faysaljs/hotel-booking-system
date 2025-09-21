<?php require "../includes/header.php"; ?>
<?php require "../config/db.php"; ?>

<!-- END nav -->


<?php

if (isset($_GET["id"])) {
	$id = $_GET["id"];
	// room querry
	$sqlR = "SELECT * FROM rooms WHERE status = 1 AND id =?";

	$stmtR = $pdo->prepare($sqlR);

	$stmtR->execute([$id]);


	$singleRoom = $stmtR->fetch(PDO::FETCH_OBJ);

	// utilities querry
	$sqlU = "SELECT * FROM utilities WHERE room_id =?";

	$stmtU = $pdo->prepare($sqlU);

	$stmtU->execute([$id]);


	$AllUtilities = $stmtU->fetchAll(PDO::FETCH_OBJ);


	if ($_SERVER["REQUEST_METHOD"] == "POST") {
		if (empty($_POST["email"]) or empty($_POST["full_name"]) or empty($_POST["phone_num"]) or empty($_POST["check_in"]) or empty($_POST["check_out"])) {
		  echo "<script> alert('Please fill in all fields.') </script>";
		} else {
			$check_in = $_POST["check_in"];
			$check_out = $_POST["check_out"];
			$email = $_POST["email"];
			$phone_num = $_POST["phone_num"];
			$full_name = $_POST["full_name"];

			$hotel_name = $singleRoom->hotel_name;
			$room_name = $singleRoom->name; 
			$user_id = $_SESSION["id"];

			if(empty($user_id)){
				echo "<script> alert('You should to creat your account before your booking !') </script>";
				// header("Location:../auth/register.php");
				echo"
				<script>
				  window.location.href='". APPURL ."/auth/register.php'
				</script>";
			}

			if(date("Y/m/d") > $check_in or date("Y/m/d") > $check_out){
				echo "<script> alert('Pick a date that is not in the past, pick starting from tomorrow.') </script>";
			}else{
				if($check_in > $check_out or $check_in == date("Y/m/d")){
		  			echo "<script> alert('Please pick a correct date.') </script>";
				}else{
					$sqlB = "INSERT INTO bookings (fulle_name, phone_number, check_in, check_out, email, hotel_name, room_name, user_id) values (?, ?, ?, ?, ?, ?, ?, ?);";	

					$stmtB = $pdo->prepare($sqlB);

					$stmtB->execute([$full_name, $phone_num , $check_in, $check_out, $email, $hotel_name, $room_name, $user_id]);
					// $booking = $pdo->prepare($sqlB)
				}
			}
		}
	}
}




?>






<div class="hero-wrap js-fullheight" style="background-image: url('<?php echo APPURL;?>/images/<?php echo $singleRoom->image ?>');" data-stellar-background-ratio="0.5">
	<div class="overlay"></div>
	<div class="container">
		<div class="row no-gutters slider-text js-fullheight align-items-center justify-content-start" data-scrollax-parent="true">
			<div class="col-md-7 ftco-animate">
				<h2 class="subheading">Welcome to Vacation Rental</h2>
				<h1 class="mb-4"><?php echo $singleRoom->name ?></h1>
				<!-- <p><a href="#" class="btn btn-primary">Learn more</a> <a href="#" class="btn btn-white">Contact us</a></p> -->
			</div>
		</div>
	</div>
</div>

<section class="ftco-section ftco-book ftco-no-pt ftco-no-pb">
	<div class="container">
		<div class="row justify-content-end">
			<div class="col-lg-4">
				<form action="room-single.php?id=<?php echo $id ?>" class="appointment-form" style="margin-top: -568px;" method="POST">
					<h3 class="mb-3">Book this room</h3>
					<div class="row">
						<div class="col-md-12">
							<div class="form-group">
								<input type="text" class="form-control" placeholder="Email" name="email">
							</div>
						</div>

						<div class="col-md-12">
							<div class="form-group">
								<input type="text" class="form-control" placeholder="Full Name" name="full_name">
							</div>
						</div>

						<div class="col-md-12">
							<div class="form-group">
								<input type="text" class="form-control" placeholder="Phone Number" name="phone_num">
							</div>
						</div>

						<div class="col-md-6">
							<div class="form-group">
								<div class="input-wrap">
									<div class="icon"><span class="ion-md-calendar"></span></div>
									<input type="text" class="form-control appointment_date-check-in" placeholder="Check-In" name="check_in">
								</div>
							</div>
						</div>

						<div class="col-md-6">
							<div class="form-group">
								<div class="icon"><span class="ion-md-calendar"></span></div>
								<input type="text" class="form-control appointment_date-check-out" placeholder="Check-Out" name="check_out">
							</div>
						</div>



						<div class="col-md-12">
							<div class="form-group">
								<input type="submit" value="Book and Pay Now" class="btn btn-primary py-3 px-4">
							</div>
						</div>
					</div>
				</form>
			</div>
		</div>
	</div>
</section>






<section class="ftco-section bg-light">
	<div class="container">
		<div class="row no-gutters">
			<div class="col-md-6 wrap-about">
				<div class="img img-2 mb-4" style="background-image: url(<?php echo APPURL; ?>/images/image_2.jpg);">
				</div>
				<h2>The most recommended vacation rental</h2>
				<p>A small river named Duden flows by their place and supplies it with the necessary regelialia. It is a paradisematic country, in which roasted parts of sentences fly into your mouth. Even the all-powerful Pointing has no control about the blind texts it is an almost unorthographic life One day however a small line of blind text by the name of Lorem Ipsum decided to leave for the far World of Grammar.</p>
			</div>
			<div class="col-md-6 wrap-about ftco-animate">
				<div class="heading-section">
					<div class="pl-md-5">
						<h2 class="mb-2">What we offer</h2>
					</div>
				</div>
				<div class="pl-md-5">
					<p>A small river named Duden flows by their place and supplies it with the necessary regelialia. It is a paradisematic country, in which roasted parts of sentences fly into your mouth.</p>
					<div class="row">
						<?php foreach ($AllUtilities as $utilitie) { ?>
						
						<div class="services-2 col-lg-6 d-flex w-100">
							<div class="icon d-flex justify-content-center align-items-center">
								<span class="<?php echo $utilitie->icon?>"></span>
							</div>
							<div class="media-body pl-3">
								<h3 class="heading"><?php echo $utilitie->name?></h3>
								<p><?php echo $utilitie->description ?></p>
							</div>
						</div>
						<?php } ?>
						
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<section class="ftco-intro" style="background-image: url(<?php echo APPURL; ?>/images/image_2.jpg);" data-stellar-background-ratio="0.5">
	<div class="overlay"></div>
	<div class="container">
		<div class="row justify-content-center">
			<div class="col-md-9 text-center">
				<h2>Ready to get started</h2>
				<p class="mb-4">It’s safe to book online with us! Get your dream stay in clicks or drop us a line with your questions.</p>
				<p class="mb-0"><a href="#" class="btn btn-primary px-4 py-3">Learn More</a> <a href="#" class="btn btn-white px-4 py-3">Contact us</a></p>
			</div>
		</div>
	</div>
</section>

<?php require "../includes/footer.php"; ?>