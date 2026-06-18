<<?php
include 'customerheader.php';
?>


<?php

if(isset($_POST['submit']))
{
	extract($_POST);
	$qr1="insert into wastesubscription values(null,'".$_SESSION['customer_id']."','$fare','Paid')";
	$_SESSION['waste']=$qr1;

	// $id=insert($qr1);
	// alert("Subscribed Successfull");
	return redirect("customerpayment.php?amt=$fare");
}

?>

<li class="visible" style="max-height: 500px;"> 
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
								
<form method="post">
	<h2 align="center"><u><strong>SUBSCRIBE</strong></u></h2>
	<table align="center" class="table" style="width:800px">
		<tr>
			<th>Fare</th>
			<td><select name="fare" required=" " class="form-control" >
				<option>Select</option>
				<?php 
 		$q="select * from fares";
 		$res=select($q);
 		foreach($res as $row)
 		{

 		?>
				<option value="<?php echo $row['fare_id']; ?>"><?php echo $row['fareamount']?> <?php echo $row['subscriptiondetails']?></option>
				<?php
 		}
 		?>
			</select></td>
		</tr>
		
		<tr>
			<td align="center" colspan="2"><input type="submit" name="submit" value="submit" class="btn btn-primary pull-right">
		</tr>
	</table>
							</div>
						</div>
					</div> <!-- .cd-radial-slider-content -->
				</li> 
			



<form action="">
	 <!-- <div id="dvMap" style="width: 600px; height: 400px"></div> -->
	<h2 align="center"><u><strong>VIEW SUBSCRIBED</strong></u></h2>
	<table align="center" class="table" style="width: 1200px" cellpadding="20px">
		<tr>
			<th>Fare Amount</th>
			<th>Subscription Details</th>
			<th>Status</th>
			
		</tr>
		<tbody>
			<?php
			$q="SELECT * FROM `wastesubscription` INNER JOIN `fares` ON `fareid`=`fare_id` WHERE `customer_id`='".$_SESSION['customer_id']."'";
			$res=select($q);
			foreach($res as $row)
 		{

 		?>
			<tr>
				<td><?php echo $row['fareamount'] ?></td>
				<td><?php echo $row['subscriptiondetails'] ?></td>
				<td><?php echo $row['subscriptionstatus'] ?></td>
				
			</tr>
			<?php
		} ?>
		</tbody>
	</table>
</form>

<?php
include 'footer.php';
?>