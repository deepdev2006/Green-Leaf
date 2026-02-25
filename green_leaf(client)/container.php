<?php

include 'conn.php';
if (isset($_POST["submit"])) {
	$value = $_POST['plant_id'];
	$status = "approve";
	$Qty = $_POST['qty'];

	$sql = "INSERT INTO orders(plant_id,status,qty) values($value,'$status',$Qty)";

	//echo $sql;die;
	$result = mysqli_query($conn, $sql);
}

?>
<html>

<head>
	<title></title>
</head>

<style>
/* Product card */
.product{
	width: 320px;
	max-width: 300px;
	height: 450px;
	border: 1px solid #ddd;
	border-radius: 12px;
	background: #fff;
	margin: auto;
	display: flex;
	flex-direction: column;
	align-items: center;
	overflow: hidden;
	margin-left: 50px;
}

/* Image section */
.product .img-prod{
	width: 300px;
	height: 200px;
	display: block;
}

.product .img-prod img{
	width: 100%;
	height: 100%;
	object-fit: cover;
}

/* Text content */
.product h3{
	font-size: 17px;
	margin: 12px 0 5px;
	text-align: center;
}

/* Price */
.product .price{
	font-size: 18px;
	font-weight: bold;
	color: #2e9c41;
	margin-bottom: 12px;
}

/* Quantity input */
.product input[type="text"]{
	width: 200px;
	padding: 9px;
	text-align: center;
	font-size: 15px;
	border: 1px solid #ccc;
	border-radius: 6px;
	margin-bottom: 15px;
}

/* Book button */
.product button{
	width: 200px;
	padding: 10px;
	background-color: #28a745;
	color: #fff;
	border: none;
	border-radius: 8px;
	font-size: 15px;
	cursor: pointer;
}

/* Hover */
.product button:hover{
	background-color: #218838;
}
</style>

</style>

<body>


	<section id="home-section" class="hero">
		<div class="home-slider owl-carousel">
			<div class="slider-item" style="background-image: url(images/plants-store-advertisment-background-with-copy-space_118124-98675.avif);">
				<div class="overlay"></div>
				<div class="container">
					<div class="row slider-text justify-content-center align-items-center" data-scrollax-parent="true">

						<div class="col-md-12 ftco-animate text-center">
							<h1 class="mb-2">Welcome to GreenLeaf Store</h1>
							<h2 class="subheading mb-4">Buy Fresh & Healthy Plants Onlin</h2>
							<p><a href="#" class="btn btn-primary">View Details</a></p>
						</div>

					</div>
				</div>
			</div>

			<div class="slider-item" style="background-image: url(images/ai-generated-beautuful-home-plants-background-with-copy-space-free-photo.jpg);">
				<div class="overlay"></div>
				<div class="container">
					<div class="row slider-text justify-content-center align-items-center" data-scrollax-parent="true">

						<div class="col-sm-12 ftco-animate text-center">
							<h1 class="mb-2">100% Fresh Plants</h1>
							<h2 class="subheading mb-4">Best Deals on Plants</h2>
							<p><a href="#" class="btn btn-primary">View Details</a></p>
						</div>

					</div>
				</div>
			</div>
		</div>
	</section>


	<section class="ftco-section">
		<div class="container">
			<div class="row justify-content-center mb-3 pb-3">
				<div class="col-md-12 heading-section text-center ftco-animate">
					<span class="subheading">Featured Plants</span>
					<h2 class="mb-4">Our Plants</h2>
					<!--<p>Far far away, behind the word mountains, far from the countries Vokalia and Consonantia</p>-->
				</div>
			</div>
		</div>
		<div class="container">
			<div class="row">

				<?php

				$sql = "select * from plant";
				$result = mysqli_query($conn, $sql);

				while ($row = mysqli_fetch_assoc($result)) { ?>

					<form method="POST">
						<div class="col-md-6 col-lg-3 ftco-animate mb-4">
							<div class="product">

								<a class="img-prod">
									<img class="img-fluid"
										src="http://localhost/green_leaf(admin)/uploads/<?php echo $row["img"]; ?>">
								</a>

								<h3><?php echo $row["pname"]; ?></h3>
								<p class="price">₹<?php echo $row["price"]; ?></p>

								<input type="hidden" name="plant_id" value="<?php echo $row['plant_id']; ?>">
								<input type="text" name="qty" placeholder="Enter Qty">

								<button name="submit">Book</button>

							</div>
						</div>
					</form>

				<?php
				} ?>

			</div>
		</div>
	</section>
</body>

</html>