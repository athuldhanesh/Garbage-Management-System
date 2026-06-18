<?php
include 'adminheader.php';
?>

<?php

if(isset($_POST['Assign']))
{
	extract($_POST);
	echo $qr1="update reportedwastedisposal set vehicle_id='$vehicle_id' where reported_id='$id'";
	update($qr1);
	alert("Updated Successfull");
	return redirect("adminviewreportedwastedeposal.php");
}

?>

<li class="visible" style="max-height: 370px;"> 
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
								<h2>Clean<span>and Green city</span> </h2>
								<!-- <a href="#about" class="hvr-bounce-to-right read scroll">Read More</a> -->
							</div>
						</div>
					</div> <!-- .cd-radial-slider-content -->
				</li> 
				
<form method="post">
	<table class="table" style="width:500px" align="center">
		<th>Choose Vehicle:</th>
		<td>
			<select name="vehicle_id" class="form-control">
				<option value="">Select</option>
				<?php
			$q="select * from vehicle";
 		$res=select($q);
 		foreach($res as $row)
 		{

 		?>
				<option value="<?php echo $row['vechicleid'] ?>"><?php echo $row['driver_name'] ?></option>
				<?php } ?>
			</select>
		</td>
		<tr>
		<td colspan="2"><input type="submit" name="Assign" class="btn btn-primary pull-right"></td>
	</tr>
	</table>
</form>

<?php include 'footer.php';
 ?>