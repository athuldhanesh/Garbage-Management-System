<?php
include 'adminheader.php';
?>


<?php

if(isset($_POST['submit']))
{
	extract($_POST);
	$qr1="insert into fares values(null,'$amt','$detal')";
	insert($qr1);
	alert("Registration Successfull");
	return redirect("adminmanagefare.php");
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
							<form method="post">
	<h2 align="center" style="padding-left: 20%;"><u><strong>MANAGE FARE</strong></u></h2><br><br>
	<table align="center" style="width :500px;color:#000" class="table">
		<tr>
			<th>Amount</th>
			<td><input type="text" name="amt" required="" class="form-control"></td>
		</tr>		
		<tr>
			<th>Details</th>
			<td><textarea name="detal" required="" class="form-control"></textarea></td>
		</tr>
		<tr><td align="center" colspan="2"><input type="submit" name="submit" value="submit" class="btn btn-primary pull-right"></td></tr>
	</table><br><br>
							</div>
						</div>
					</div> <!-- .cd-radial-slider-content -->
				</li> 

<form>
	<h2 align="center"><u><strong>VIEW FARE</strong></u></h2><br><br>
	<table align="center" class="table"  style="width: 800px">
		
		<tr>
			<th style="padding: 20px">Amount</th>
			<th style="padding: 20px">Description</th>
		</tr>
		<tbody>
		<?php
			$q="select * from fares";
 		$res=select($q);
 		foreach($res as $row)
 		{

 		?>
		<tr>
			<td style="padding: 20px"><?php echo $row['fareamount'] ?></td>
			<td style="padding: 20px"><?php echo $row['subscriptiondetails'] ?></td>
		</tr>
		<?php } ?>
		</tbody>
	</table>
</form>
<?php
include 'footer.php';
?>
