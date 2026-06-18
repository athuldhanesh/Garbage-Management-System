<?php
include 'publicheader.php';
?>

<?php

if(isset($_POST['submit']))
{
	extract($_POST);
	$qr1="insert into login values(null,'$uname','$pass','customers')";
	$id=insert($qr1);
	$qr1="insert into customer values(null,'$id','$route','$fname','$lname','$phone','$email')";
	insert($qr1);
	alert("Registration Successfull");
	return redirect("login.php");
}

?>

<li class="visible"> 
					<div class="svg-wrapper">
						<svg viewBox="0 0 1400 800">
							<title>Animated SVG</title>
							<defs>
								<clipPath id="cd-image-1">
									<circle id="cd-circle-1" cx="110" cy="400" r="1364"/>
								</clipPath>
							</defs> 
							<image height='1000px' width="1400px" clip-path="url(#cd-image-1)" xlink:href="images/3.jpeg"></image>
						</svg>
					</div> <!-- .svg-wrapper --> 
					<div class="cd-radial-slider-content">
						<div class="wrapper">
							<div>
								<form method="post" >
	<br><br>
	<h1 align="center" style="color: #000;"><u><strong>CUSTOMER REGISTER</strong></u></h1>
	<br>
	<table align="center" style="width: 500px;color: #000;font-size: 20px;" class="table">
		<tr>
			<th>Route</th>
			<td><select name="route" class="form-control">
				<option>Select</option>
				<?php 
				$q="select * from routes";
				$res=select($q);
				foreach($res as $row)
				{
				?>
				<option value="<?php echo $row['Route_id']; ?>"><?php echo $row['name']; ?></option>
				<?php
				}
				?>

			</select></td>
		</tr>
		<tr>
			<th>First Name</th>
			<td><input type="text" pattern="[a-zA-Z ]+$" name="fname" class="form-control" required="" ></td>
		</tr>
		
		<tr>
			<th>Last Name</th>
			<td><input type="text" name="lname" pattern="[a-zA-Z ]+$" class="form-control" required="" ></td>
		</tr>
		<tr>
			<th>Phone</th>
			<td><input type="text" name="phone"  pattern="[0-9]{10}" class="form-control" required="" ></td>
		</tr>
		<tr>
			<th>Email</th>
			<td><input type="email" name="email"  class="form-control" required="" ></td>
		</tr>
		<tr>
			<th>Username</th>
			<td><input type="text" name="uname" class="form-control" required="" ></td>
		</tr>
		<tr>
			<th>Password</th>
			<td><input type="password" minlength="8" maxlength="16" name="pass" class="form-control" required="" ></td>
		</tr>
		<!-- <td><a onclick="myFunction();">View Map</a></td> -->
		
		<!-- <td><a onclick="myfun();">View Map</a></td> -->
		<tr>
			<td align="center" colspan="2"><input type="submit" name="submit"  value="submit" class="btn btn-primary pull-right">
		</tr>
	</table>

</form>
							</div>
						</div>
					</div> <!-- .cd-radial-slider-content -->
				</li> 
			


<?php
include 'footer.php';
?>